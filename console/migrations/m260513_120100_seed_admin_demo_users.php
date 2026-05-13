<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Учётные записи backend: admin / admin12345, demo / demo12345.
 */
class m260513_120100_seed_admin_demo_users extends Migration
{
    public function safeUp(): void
    {
        $security = \Yii::$app->security;
        $now = time();

        $rows = [
            [
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => 'admin12345',
            ],
            [
                'username' => 'demo',
                'email' => 'demo@example.com',
                'password' => 'demo12345',
            ],
        ];

        foreach ($rows as $row) {
            $exists = (new \yii\db\Query())
                ->from('{{%user}}')
                ->where(['username' => $row['username']])
                ->exists();
            if ($exists) {
                continue;
            }
            $this->insert('{{%user}}', [
                'username' => $row['username'],
                'auth_key' => $security->generateRandomString(),
                'password_hash' => $security->generatePasswordHash($row['password']),
                'email' => $row['email'],
                'status' => 10,
                'created_at' => $now,
                'updated_at' => $now,
                'verification_token' => null,
            ]);
        }
    }

    public function safeDown(): void
    {
        $this->delete('{{%user}}', ['username' => ['admin', 'demo']]);
    }
}
