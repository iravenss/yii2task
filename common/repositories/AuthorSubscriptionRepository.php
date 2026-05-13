<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\AuthorSubscription;
use yii\db\ActiveQuery;

class AuthorSubscriptionRepository
{
    public function existsForAuthorAndPhone(int $authorId, string $phone): bool
    {
        return AuthorSubscription::find()
            ->where(['author_id' => $authorId, 'phone' => $phone])
            ->exists();
    }

    public function save(AuthorSubscription $model): bool
    {
        return $model->save(false);
    }

    /**
     * @return AuthorSubscription[]
     */
    public function findPhonesByAuthorId(int $authorId): array
    {
        return AuthorSubscription::find()
            ->select(['phone'])
            ->where(['author_id' => $authorId])
            ->column();
    }

    public function queryByAuthor(int $authorId): ActiveQuery
    {
        return AuthorSubscription::find()->where(['author_id' => $authorId]);
    }

    /**
     * Уникальные телефоны подписок по списку авторов книги (как при рассылке SMS).
     *
     * @param int[] $authorIds
     */
    public function countDistinctPhonesForAuthorIds(array $authorIds): int
    {
        $ids = array_values(array_unique(array_filter(
            array_map(static fn ($id): int => (int) $id, $authorIds),
            static fn (int $id): bool => $id > 0
        )));
        if ($ids === []) {
            return 0;
        }

        return (int) AuthorSubscription::find()
            ->where(['author_id' => $ids])
            ->select('COUNT(DISTINCT [[phone]])')
            ->scalar();
    }
}
