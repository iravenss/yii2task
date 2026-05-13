<?php

declare(strict_types=1);

namespace common\services\book;

use common\repositories\BookRepository;
use DomainException;

final class BookDeleteService
{
    public function __construct(
        private BookRepository $bookRepository,
    ) {
    }

    public function execute(int $id): void
    {
        $book = $this->bookRepository->findById($id);
        if ($book === null) {
            throw new DomainException('Книга не найдена.');
        }
        if ($this->bookRepository->delete($book) === false) {
            throw new DomainException('Не удалось удалить книгу.');
        }
    }
}
