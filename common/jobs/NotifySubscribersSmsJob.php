<?php

declare(strict_types=1);

namespace common\jobs;

use common\repositories\BookRepository;
use common\services\notification\NotifySubscribersOnNewBookService;
use Throwable;
use Yii;
use yii\base\BaseObject;
use yii\queue\JobInterface;

/**
 * Асинхронная отправка SMS подписчикам авторов книги (после сохранения книги в БД).
 */
final class NotifySubscribersSmsJob extends BaseObject implements JobInterface
{
    private const LOG_CATEGORY = 'notify-subscribers';

    public int $bookId = 0;

    public function execute($queue): void
    {
        if ($this->bookId <= 0) {
            Yii::info('NotifySubscribersSmsJob: пропуск, bookId не задан.', self::LOG_CATEGORY);

            return;
        }
        Yii::info('NotifySubscribersSmsJob: старт, bookId=' . $this->bookId, self::LOG_CATEGORY);
        try {
            $repo = Yii::$container->get(BookRepository::class);
            $book = $repo->findByIdWithAuthors($this->bookId);
            if ($book === null) {
                Yii::info('NotifySubscribersSmsJob: книга не найдена, bookId=' . $this->bookId, self::LOG_CATEGORY);

                return;
            }
            $authorIds = array_map(
                static fn ($a): int => (int) $a->id,
                $book->authors
            );
            if ($authorIds === []) {
                Yii::info('NotifySubscribersSmsJob: нет авторов, bookId=' . $this->bookId, self::LOG_CATEGORY);

                return;
            }
            Yii::$container->get(NotifySubscribersOnNewBookService::class)->notify($book, $authorIds);
            Yii::info(
                'NotifySubscribersSmsJob: завершено, bookId=' . $this->bookId
                . ', авторов: ' . count($authorIds),
                self::LOG_CATEGORY
            );
        } catch (Throwable $e) {
            Yii::error('NotifySubscribersSmsJob: ' . $e->getMessage(), __METHOD__);
            throw $e;
        }
    }
}
