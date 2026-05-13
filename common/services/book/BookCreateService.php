<?php

declare(strict_types=1);

namespace common\services\book;

use common\dto\book\BookCreateInput;
use common\jobs\NotifySubscribersSmsJob;
use common\models\Book;
use common\repositories\AuthorRepository;
use common\repositories\BookRepository;
use DomainException;
use Throwable;
use Yii;
use yii\queue\Queue;

final class BookCreateService
{
    public function __construct(
        private BookRepository $bookRepository,
        private AuthorRepository $authorRepository,
        private Queue $queue,
    ) {
    }

    public function execute(BookCreateInput $input): Book
    {
        $uniqueAuthorIds = array_values(array_unique(array_map('intval', $input->authorIds)));
        if ($uniqueAuthorIds === []) {
            throw new DomainException('Нужно выбрать хотя бы одного автора.');
        }
        $existing = $this->authorRepository->filterExistingIds($uniqueAuthorIds);
        if (count($existing) !== count($uniqueAuthorIds)) {
            throw new DomainException('Указаны несуществующие авторы.');
        }

        $book = new Book();
        $book->title = $input->title;
        $book->publication_year = $input->publicationYear;
        $book->description = $input->description;
        $book->isbn = $input->isbn !== null && $input->isbn !== '' ? $input->isbn : null;
        $book->cover_image = $input->coverImagePath;

        $ok = $this->bookRepository->saveWithAuthors($book, $uniqueAuthorIds, null);

        if (!$ok) {
            $errors = $book->getFirstErrors();
            $msg = $errors !== [] ? implode(' ', $errors) : 'Ошибка сохранения.';
            throw new DomainException($msg);
        }

        try {
            $this->queue->push(new NotifySubscribersSmsJob(['bookId' => (int) $book->id]));
        } catch (Throwable $e) {
            Yii::warning(
                'Не удалось поставить в очередь SMS подписчикам: ' . $e->getMessage()
                . ' (книга id=' . $book->id . ' уже сохранена).',
                'smspilot'
            );
        }

        return $book;
    }
}
