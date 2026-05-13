<?php

declare(strict_types=1);

use common\components\sms\SmsPilotClient;
use common\repositories\AuthorRepository;
use common\repositories\AuthorSubscriptionRepository;
use common\repositories\BookRepository;
use common\repositories\ReportRepository;
use common\services\author\AuthorCreateService;
use common\services\author\AuthorDeleteService;
use common\services\author\AuthorUpdateService;
use common\services\book\BookCreateService;
use common\services\book\BookDeleteService;
use common\services\book\BookUpdateService;
use common\services\notification\NotifySubscribersOnNewBookService;
use common\services\report\TopAuthorsByYearReportService;
use common\services\subscription\SubscribeToAuthorService;

return [
    'container' => [
        'definitions' => [
            SmsPilotClient::class => static function (): SmsPilotClient {
                $c = new SmsPilotClient();
                $k = (string) (\Yii::$app->params['smspilot.apiKey'] ?? SmsPilotClient::DEFAULT_TEST_API_KEY);
                if ($k === 'эмулятор') {
                    $k = SmsPilotClient::DEFAULT_TEST_API_KEY;
                }
                $c->apiKey = $k !== '' ? $k : SmsPilotClient::DEFAULT_TEST_API_KEY;
                $c->apiUrl = (string) (\Yii::$app->params['smspilot.apiUrl'] ?? 'https://smspilot.ru/api2.php');
                $c->testMode = (bool) (\Yii::$app->params['smspilot.testMode'] ?? false);
                return $c;
            },
            AuthorRepository::class => AuthorRepository::class,
            AuthorSubscriptionRepository::class => AuthorSubscriptionRepository::class,
            BookRepository::class => BookRepository::class,
            ReportRepository::class => ReportRepository::class,
            NotifySubscribersOnNewBookService::class => NotifySubscribersOnNewBookService::class,
            BookCreateService::class => static function (): BookCreateService {
                return new BookCreateService(
                    Yii::$container->get(BookRepository::class),
                    Yii::$container->get(AuthorRepository::class),
                    Yii::$app->get('queue'),
                );
            },
            BookUpdateService::class => BookUpdateService::class,
            BookDeleteService::class => BookDeleteService::class,
            AuthorCreateService::class => AuthorCreateService::class,
            AuthorUpdateService::class => AuthorUpdateService::class,
            AuthorDeleteService::class => AuthorDeleteService::class,
            SubscribeToAuthorService::class => SubscribeToAuthorService::class,
            TopAuthorsByYearReportService::class => TopAuthorsByYearReportService::class,
        ],
    ],
];
