<?php

declare(strict_types=1);

namespace common\services\book;

use common\dto\book\BookUpdateInput;
use common\models\Book;
use common\repositories\AuthorRepository;
use common\repositories\BookRepository;
use DomainException;

final class BookUpdateService
{
    public function __construct(
        private BookRepository $bookRepository,
        private AuthorRepository $authorRepository,
    ) {
    }

    public function execute(int $id, BookUpdateInput $input): Book
    {
        $book = $this->bookRepository->findById($id);
        if ($book === null) {
            throw new DomainException('Книга не найдена.');
        }

        $uniqueAuthorIds = array_values(array_unique(array_map('intval', $input->authorIds)));
        if ($uniqueAuthorIds === []) {
            throw new DomainException('Нужно выбрать хотя бы одного автора.');
        }
        $existing = $this->authorRepository->filterExistingIds($uniqueAuthorIds);
        if (count($existing) !== count($uniqueAuthorIds)) {
            throw new DomainException('Указаны несуществующие авторы.');
        }

        $book->title = $input->title;
        $book->publication_year = $input->publicationYear;
        $book->description = $input->description;
        $book->isbn = $input->isbn !== null && $input->isbn !== '' ? $input->isbn : null;

        if ($input->replaceCover && $input->coverImagePath !== null) {
            $book->cover_image = $input->coverImagePath;
        }

        $ok = $this->bookRepository->saveWithAuthors(
            $book,
            $uniqueAuthorIds,
            null
        );

        if (!$ok) {
            $errors = $book->getFirstErrors();
            $msg = $errors !== [] ? implode(' ', $errors) : 'Ошибка сохранения.';
            throw new DomainException($msg);
        }

        return $book;
    }
}
