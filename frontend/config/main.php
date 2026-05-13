<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['info', 'warning', 'error'],
                    'categories' => ['smspilot'],
                    'logFile' => '@runtime/logs/smspilot.log',
                    'logVars' => [],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'normalizer' => [
                'class' => \yii\web\UrlNormalizer::class,
                'normalizeTrailingSlash' => true,
            ],
            'rules' => [
                '' => 'site/index',
                [
                    'pattern' => 'books',
                    'route' => 'book/index',
                    'suffix' => '/',
                ],
                [
                    'pattern' => 'book/<id:\d+>',
                    'route' => 'book/view',
                    'suffix' => '/',
                ],
                [
                    'pattern' => 'authors',
                    'route' => 'author/index',
                    'suffix' => '/',
                ],
                [
                    'pattern' => 'author/<id:\d+>/subscribe',
                    'route' => 'author/subscribe',
                    'verb' => 'POST',
                    'suffix' => '/',
                ],
                [
                    'pattern' => 'author/<id:\d+>',
                    'route' => 'author/view',
                    'suffix' => '/',
                ],
                [
                    'pattern' => 'report',
                    'route' => 'report/index',
                    'suffix' => '/',
                ],
            ],
        ],
    ],
    'params' => $params,
];
