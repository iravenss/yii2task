<?php

declare(strict_types=1);

namespace common\services\notification;

use common\components\sms\SmsPilotClient;
use common\models\Book;
use common\repositories\AuthorSubscriptionRepository;
use Throwable;
use Yii;

final class NotifySubscribersOnNewBookService
{
    public function __construct(
        private AuthorSubscriptionRepository $subscriptions,
        private SmsPilotClient $smsClient,
    ) {
    }

    /**
     * @param int[] $authorIds
     */
    public function notify(Book $book, array $authorIds): void
    {
        $text = sprintf('Новая книга: «%s» (%d)', $book->title, $book->publication_year);
        $phones = [];
        foreach ($authorIds as $authorId) {
            foreach ($this->subscriptions->findPhonesByAuthorId((int) $authorId) as $phone) {
                $phones[] = (string) $phone;
            }
        }
        if ($phones === []) {
            return;
        }
        try {
            $this->smsClient->sendSameTextToPhones($phones, $text);
        } catch (Throwable $e) {
            Yii::warning($e->getMessage(), __METHOD__);
        }
    }
}
