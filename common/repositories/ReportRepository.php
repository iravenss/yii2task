<?php

declare(strict_types=1);

namespace common\repositories;

use yii\db\Query;

class ReportRepository
{
    /**
     * Топ авторов по числу книг за указанный год (макс. 10).
     *
     * @return array<int, array{author_id: int, full_name: string, books_count: int}>
     */
    public function topAuthorsByPublicationYear(int $year, int $limit = 10): array
    {
        $rows = (new Query())
            ->select([
                'a.id AS author_id',
                'a.full_name AS full_name',
                'COUNT(b.id) AS books_count',
            ])
            ->from(['ba' => '{{%book_author}}'])
            ->innerJoin(['b' => '{{%book}}'], 'ba.book_id = b.id')
            ->innerJoin(['a' => '{{%author}}'], 'ba.author_id = a.id')
            ->where(['b.publication_year' => $year])
            ->groupBy(['a.id', 'a.full_name'])
            ->orderBy(['books_count' => SORT_DESC, 'a.full_name' => SORT_ASC])
            ->limit($limit)
            ->all();

        return array_map(static function (array $r): array {
            return [
                'author_id' => (int) $r['author_id'],
                'full_name' => (string) $r['full_name'],
                'books_count' => (int) $r['books_count'],
            ];
        }, $rows);
    }
}
