<?php

declare(strict_types=1);

namespace common\components\sms;

use JsonException;
use Yii;
use yii\base\Component;

/**
 * Клиент SMSPILOT API-2 (POST JSON на {@see https://smspilot.ru/api2.php}).
 * Тестовый режим: ключ из документации (64 символа X/Y/Z) или {@see $testMode} с test=1.
 */
class SmsPilotClient extends Component
{
    private const LOG_CATEGORY = 'smspilot';

    /** Официальный тестовый apikey из документации API-2 (без реальной доставки). */
    public const DEFAULT_TEST_API_KEY = 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ';

    public string $apiUrl = 'https://smspilot.ru/api2.php';

    public string $apiKey = '';

    /** Добавляет в запрос test=1 (без передачи операторам). */
    public bool $testMode = false;

    public function send(string $phone, string $text): void
    {
        $this->sendSameTextToPhones([$phone], $text);
    }

    /**
     * Одна пакетная отправка API-2: одинаковый текст на несколько номеров (дедуп по нормализованному номеру).
     *
     * @param list<string> $phones
     */
    public function sendSameTextToPhones(array $phones, string $text): void
    {
        $normalized = [];
        foreach ($phones as $phone) {
            $n = $this->normalizePhone((string) $phone);
            if ($n === '') {
                Yii::warning('SMSPilot API2: пропуск пустого/некорректного номера: ' . $phone, self::LOG_CATEGORY);
                continue;
            }
            $normalized[$n] = true;
        }
        $toList = array_keys($normalized);
        if ($toList === []) {
            Yii::info('SMSPilot API2: нет получателей после нормализации номеров.', self::LOG_CATEGORY);

            return;
        }

        $send = [];
        foreach ($toList as $to) {
            $send[] = ['to' => $to, 'text' => $text];
        }

        $body = [
            'apikey' => $this->apiKey,
            'send' => $send,
        ];
        if ($this->testMode) {
            $body['test'] = 1;
        }

        try {
            $json = json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        } catch (JsonException $e) {
            Yii::warning('SMSPilot API2: не удалось собрать JSON: ' . $e->getMessage(), self::LOG_CATEGORY);

            return;
        }

        $ctx = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json; charset=utf-8\r\nAccept: application/json\r\n",
                'content' => $json,
                'timeout' => 15,
                'ignore_errors' => true,
            ],
        ]);

        $raw = @file_get_contents($this->apiUrl, false, $ctx);
        $statusLine = $http_response_header[0] ?? 'HTTP/0.0 (no response)';

        if ($raw === false) {
            Yii::warning('SMSPilot API2: сеть или пустой ответ. ' . $statusLine, self::LOG_CATEGORY);

            return;
        }

        Yii::info('SMSPilot API2 HTTP: ' . $statusLine . ' | raw=' . $this->truncateForLog($raw), self::LOG_CATEGORY);

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            Yii::warning('SMSPilot API2: ответ не JSON: ' . $this->truncateForLog($raw), self::LOG_CATEGORY);

            return;
        }

        if (!is_array($decoded)) {
            Yii::warning('SMSPilot API2: неожиданный тип ответа.', self::LOG_CATEGORY);

            return;
        }

        if (isset($decoded['error']) && is_array($decoded['error'])) {
            $err = $decoded['error'];
            $code = $err['code'] ?? '?';
            $desc = $err['description'] ?? '';
            $descRu = $err['description_ru'] ?? '';
            Yii::warning(
                "SMSPilot API2: ошибка пакета code={$code} description={$desc} description_ru={$descRu}",
                self::LOG_CATEGORY
            );

            return;
        }

        if (isset($decoded['send']) && is_array($decoded['send'])) {
            $packetId = $decoded['server_packet_id'] ?? null;
            $balance = $decoded['balance'] ?? null;
            $cost = $decoded['cost'] ?? null;
            Yii::info(
                'SMSPilot API2: пакет принят. server_packet_id='
                . json_encode($packetId, JSON_UNESCAPED_UNICODE)
                . ' balance=' . json_encode($balance, JSON_UNESCAPED_UNICODE)
                . ' cost=' . json_encode($cost, JSON_UNESCAPED_UNICODE),
                self::LOG_CATEGORY
            );
            foreach ($decoded['send'] as $idx => $row) {
                if (!is_array($row)) {
                    continue;
                }
                $line = sprintf(
                    'SMSPilot API2: сообщение #%s to=%s server_id=%s status=%s error=%s price=%s operator=%s',
                    (string) $idx,
                    (string) ($row['to'] ?? ''),
                    (string) ($row['server_id'] ?? ''),
                    (string) ($row['status'] ?? ''),
                    (string) ($row['error'] ?? ''),
                    (string) ($row['price'] ?? ''),
                    (string) ($row['operator'] ?? '')
                );
                $extra = [];
                foreach (['error_en', 'error_ru', 'country', 'parts', 'from'] as $k) {
                    if (isset($row[$k])) {
                        $extra[$k] = $row[$k];
                    }
                }
                if ($extra !== []) {
                    $line .= ' | ' . json_encode($extra, JSON_UNESCAPED_UNICODE);
                }
                $status = (int) ($row['status'] ?? 0);
                $error = (int) ($row['error'] ?? 0);
                if ($status === -2 || $error !== 0) {
                    Yii::warning($line, self::LOG_CATEGORY);
                } else {
                    Yii::info($line, self::LOG_CATEGORY);
                }
            }

            return;
        }

        Yii::warning('SMSPilot API2: неизвестный формат ответа: ' . $this->truncateForLog($raw), self::LOG_CATEGORY);
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/u', '', $phone) ?? '';
        if ($digits === '') {
            return '';
        }
        if (strlen($digits) === 10 && $digits[0] === '9') {
            return '7' . $digits;
        }
        if (strlen($digits) === 11 && $digits[0] === '8') {
            return '7' . substr($digits, 1);
        }

        return $digits;
    }

    private function truncateForLog(string $s, int $max = 8000): string
    {
        if (strlen($s) <= $max) {
            return $s;
        }

        return substr($s, 0, $max) . '…(truncated)';
    }
}
