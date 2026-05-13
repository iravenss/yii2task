<?php

declare(strict_types=1);

namespace common\services\subscription;

use common\dto\subscription\SubscribeToAuthorInput;
use common\models\AuthorSubscription;
use common\repositories\AuthorRepository;
use common\repositories\AuthorSubscriptionRepository;
use DomainException;

final class SubscribeToAuthorService
{
    public function __construct(
        private AuthorRepository $authors,
        private AuthorSubscriptionRepository $subscriptions,
    ) {
    }

    public function execute(SubscribeToAuthorInput $input): void
    {
        $phone = preg_replace('/\s+/u', '', $input->phone) ?? '';
        if ($this->authors->findById($input->authorId) === null) {
            throw new DomainException('Автор не найден.');
        }
        if ($this->subscriptions->existsForAuthorAndPhone($input->authorId, $phone)) {
            throw new DomainException('Этот номер уже подписан на этого автора.');
        }
        $model = new AuthorSubscription();
        $model->author_id = $input->authorId;
        $model->phone = $phone;
        if (!$model->validate()) {
            throw new DomainException(implode(' ', $model->getFirstErrors()) ?: 'Некорректные данные.');
        }
        if (!$this->subscriptions->save($model)) {
            throw new DomainException('Не удалось сохранить подписку.');
        }
    }
}
