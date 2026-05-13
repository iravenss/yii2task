<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Book;
use common\models\BookAuthor;
use Throwable;
use Yii;
use yii\db\ActiveQuery;
use yii\db\Transaction;

class BookRepository
{
    public function findById(int $id): ?Book
    {
        return Book::find()->where(['id' => $id])->one();
    }

    public function findByIdWithAuthors(int $id): ?Book
    {
        return Book::find()->with('authors')->where(['id' => $id])->one();
    }

    public function queryCatalog(): ActiveQuery
    {
        return Book::find()->with('authors')->orderBy(['publication_year' => SORT_DESC, 'title' => SORT_ASC]);
    }

    /**
     * @param int[] $authorIds
     */
    public function saveWithAuthors(Book $book, array $authorIds, ?callable $afterCommit = null): bool
    {
        $authorIds = array_values(array_unique(array_filter($authorIds, static fn ($id) => (int) $id > 0)));
        if ($authorIds === []) {
            return false;
        }

        /** @var Transaction $tx */
        $tx = Yii::$app->db->beginTransaction();
        try {
            if (!$book->save()) {
                if ($tx->isActive()) {
                    $tx->rollBack();
                }
                return false;
            }
            BookAuthor::deleteAll(['book_id' => $book->id]);
            foreach ($authorIds as $aid) {
                $link = new BookAuthor(['book_id' => $book->id, 'author_id' => (int) $aid]);
                if (!$link->save()) {
                    if ($tx->isActive()) {
                        $tx->rollBack();
                    }
                    return false;
                }
            }
            $tx->commit();
        } catch (Throwable $e) {
            if ($tx->isActive()) {
                $tx->rollBack();
            }
            Yii::error($e->getMessage(), __METHOD__);
            return false;
        }

        // После commit: сбой здесь не должен маскироваться как «ошибка сохранения» в БД.
        if ($afterCommit !== null) {
            $afterCommit($book, $authorIds);
        }

        return true;
    }

    public function delete(Book $book): int|false
    {
        return $book->delete();
    }
}
