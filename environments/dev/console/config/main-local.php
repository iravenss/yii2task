<?php

$local = [
    'bootstrap' => ['gii'],
    'modules' => [
        'gii' => 'yii\gii\Module',
    ],
];

if (!YII_ENV_TEST) {
    $local['bootstrap'][] = 'queue';
    $local['components']['mutex'] = [
        'class' => \yii\mutex\MysqlMutex::class,
    ];
    $local['components']['queue'] = [
        'class' => \yii\queue\db\Queue::class,
        'db' => 'db',
        'tableName' => '{{%queue}}',
        'channel' => 'default',
        'mutex' => 'mutex',
        'ttr' => 120,
        'attempts' => 3,
    ];
}

return $local;
