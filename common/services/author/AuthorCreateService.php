<?php

declare(strict_types=1);

namespace common\services\author;

use common\dto\author\AuthorCreateInput;
use common\models\Author;
use common\repositories\AuthorRepository;
use DomainException;

final class AuthorCreateService
{
    public function __construct(
        private AuthorRepository $authors,
    ) {
    }

    public function execute(AuthorCreateInput $input): Author
    {
        $author = new Author();
        $author->full_name = $input->fullName;
        if (!$this->authors->save($author)) {
            throw new DomainException(implode(' ', $author->getFirstErrors()) ?: 'Ошибка сохранения автора.');
        }
        return $author;
    }
}
