<?php

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'yii2advanced';
$dbUser = getenv('DB_USER') ?: 'yii2';
$dbPassEnv = getenv('DB_PASSWORD');
$dbPassword = ($dbPassEnv !== false && $dbPassEnv !== '') ? $dbPassEnv : 'yii2';
$dbPortEnv = getenv('DB_PORT');
$dbPort = ($dbPortEnv !== false && $dbPortEnv !== '') ? $dbPortEnv : null;

$dsn = 'mysql:host=' . $dbHost;
if ($dbPort !== null) {
    $dsn .= ';port=' . $dbPort;
}
$dsn .= ';dbname=' . $dbName;

return [
    'components' => [
        'db' => [
            'class' => \yii\db\Connection::class,
            'dsn' => $dsn,
            'username' => $dbUser,
            'password' => $dbPassword,
            'charset' => 'utf8mb4',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@common/mail',
            'useFileTransport' => true,
        ],
    ],
];
