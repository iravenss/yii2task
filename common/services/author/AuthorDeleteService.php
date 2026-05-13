<?php

declare(strict_types=1);

namespace common\services\author;

use common\repositories\AuthorRepository;
use DomainException;

final class AuthorDeleteService
{
    public function __construct(
        private AuthorRepository $authors,
    ) {
    }

    public function execute(int $id): void
    {
        $author = $this->authors->findById($id);
        if ($author === null) {
            throw new DomainException('Автор не найден.');
        }
        $this->authors->delete($author);
    }
}
