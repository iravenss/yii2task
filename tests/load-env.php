<?php

declare(strict_types=1);

/**
 * Подхват переменных из корневого .env при CLI (composer tests / codecept).
 * Shell не передаёт DB_* в дочерний PHP — без этого main-local/test-local видят пустой порт/пароль.
 *
 * Не перезаписывает уже установленные в окружении переменные.
 */
$projectRoot = dirname(__DIR__);
$envFile = $projectRoot . DIRECTORY_SEPARATOR . '.env';
if (!is_readable($envFile)) {
    return;
}

foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#')) {
        continue;
    }
    if (!str_contains($line, '=')) {
        continue;
    }
    [$name, $value] = explode('=', $line, 2);
    $name = trim($name);
    $value = trim($value);
    if ($name === '') {
        continue;
    }
    // Снимаем обрамляющие кавычки
    if (
        (str_starts_with($value, '"') && str_ends_with($value, '"'))
        || (str_starts_with($value, "'") && str_ends_with($value, "'"))
    ) {
        $value = substr($value, 1, -1);
    }
    if (getenv($name) !== false) {
        continue;
    }
    putenv($name . '=' . $value);
    $_ENV[$name] = $value;
    $_SERVER[$name] = $value;
}
