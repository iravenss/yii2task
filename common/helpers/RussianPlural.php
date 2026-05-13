<?php

declare(strict_types=1);

namespace common\helpers;

/**
 * Склонение существительных по числу (рус.).
 */
final class RussianPlural
{
    /**
     * Форма слова «подписчик» для фразы «для N …».
     */
    public static function subscribersWord(int $n): string
    {
        $n = abs($n) % 100;
        $n1 = $n % 10;
        if ($n > 10 && $n < 20) {
            return 'подписчиков';
        }
        if ($n1 > 1 && $n1 < 5) {
            return 'подписчика';
        }
        if ($n1 === 1) {
            return 'подписчик';
        }

        return 'подписчиков';
    }
}
