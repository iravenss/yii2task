<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Author;
use yii\db\ActiveQuery;

class AuthorRepository
{
    public function findById(int $id): ?Author
    {
        return Author::findOne($id);
    }

    public function queryAll(): ActiveQuery
    {
        return Author::find()->orderBy(['full_name' => SORT_ASC]);
    }

    public function save(Author $author): bool
    {
        return $author->save(false);
    }

    public function delete(Author $author): int
    {
        return $author->delete();
    }

    /**
     * @param int[] $ids
     * @return int[]
     */
    public function filterExistingIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $ids = array_map('intval', $ids);
        return Author::find()
            ->select('id')
            ->where(['id' => $ids])
            ->column();
    }
}
