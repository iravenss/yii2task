<?php

declare(strict_types=1);

namespace frontend\tests\_support;

use common\components\sms\SmsPilotClient;

/**
 * Запоминает пакеты SMS без HTTP — для functional-тестов уведомлений подписчиков.
 */
final class RecordingSmsPilotClient extends SmsPilotClient
{
    /** @var list<array{phones: list<string>, text: string}> */
    public static array $sentBatches = [];

    public static function reset(): void
    {
        self::$sentBatches = [];
    }

    public function sendSameTextToPhones(array $phones, string $text): void
    {
        self::$sentBatches[] = [
            'phones' => array_values(array_map('strval', $phones)),
            'text' => $text,
        ];
    }
}
