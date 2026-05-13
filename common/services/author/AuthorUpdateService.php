<?php

declare(strict_types=1);

namespace common\services\author;

use common\dto\author\AuthorUpdateInput;
use common\models\Author;
use common\repositories\AuthorRepository;
use DomainException;

final class AuthorUpdateService
{
    public function __construct(
        private AuthorRepository $authors,
    ) {
    }

    public function execute(int $id, AuthorUpdateInput $input): Author
    {
        $author = $this->authors->findById($id);
        if ($author === null) {
            throw new DomainException('Автор не найден.');
        }
        $author->full_name = $input->fullName;
        if (!$this->authors->save($author)) {
            throw new DomainException(implode(' ', $author->getFirstErrors()) ?: 'Ошибка сохранения автора.');
        }
        return $author;
    }
}
