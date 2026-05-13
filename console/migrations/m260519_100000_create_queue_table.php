<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Таблица для {@see \yii\queue\db\Queue} (SMS и прочие фоновые задачи).
 */
final class m260519_100000_create_queue_table extends Migration
{
    public function safeUp(): void
    {
        $opts = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
        $this->createTable('{{%queue}}', [
            'id' => $this->primaryKey(),
            'channel' => $this->string()->notNull(),
            'job' => $this->binary()->notNull(),
            'pushed_at' => $this->integer()->notNull(),
            'ttr' => $this->integer()->notNull(),
            'delay' => $this->integer()->notNull(),
            'priority' => $this->integer()->unsigned()->notNull()->defaultValue(1024),
            'reserved_at' => $this->integer(),
            'attempt' => $this->integer(),
            'done_at' => $this->integer(),
        ], $opts);
        $this->createIndex('idx_queue_channel', '{{%queue}}', 'channel');
        $this->createIndex('idx_queue_priority', '{{%queue}}', 'priority');
        $this->createIndex('idx_queue_reserved_at', '{{%queue}}', 'reserved_at');
        if ($this->db->driverName === 'mysql') {
            $this->execute('ALTER TABLE {{%queue}} MODIFY job LONGBLOB NOT NULL');
        }
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%queue}}');
    }
}
