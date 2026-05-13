<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Каталог: авторы, книги, связь M:N, подписки гостей на автора.
 */
class m260513_120000_catalog_books_and_subscriptions extends Migration
{
    public function safeUp(): void
    {
        $opts = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

        $this->createTable('{{%author}}', [
            'id' => $this->primaryKey(),
            'full_name' => $this->string(255)->notNull(),
        ], $opts);

        $this->createIndex('idx_author_full_name', '{{%author}}', 'full_name');

        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(512)->notNull(),
            'publication_year' => $this->smallInteger()->unsigned()->notNull(),
            'description' => $this->text()->null(),
            'isbn' => $this->string(32)->null(),
            'cover_image' => $this->string(1024)->null(),
        ], $opts);

        $this->createIndex('idx_book_publication_year', '{{%book}}', 'publication_year');
        $this->createIndex('uq_book_isbn', '{{%book}}', 'isbn', true);

        $this->createTable('{{%book_author}}', [
            'book_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
        ], $opts);
        $this->addPrimaryKey('pk_book_author', '{{%book_author}}', ['book_id', 'author_id']);
        $this->addForeignKey(
            'fk_book_author_book',
            '{{%book_author}}',
            'book_id',
            '{{%book}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_book_author_author',
            '{{%book_author}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createTable('{{%author_subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(32)->notNull(),
            'created_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $opts);

        $this->createIndex(
            'uq_author_subscription_author_phone',
            '{{%author_subscription}}',
            ['author_id', 'phone'],
            true
        );
        $this->addForeignKey(
            'fk_author_subscription_author',
            '{{%author_subscription}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_author_subscription_author', '{{%author_subscription}}');
        $this->dropTable('{{%author_subscription}}');

        $this->dropForeignKey('fk_book_author_author', '{{%book_author}}');
        $this->dropForeignKey('fk_book_author_book', '{{%book_author}}');
        $this->dropTable('{{%book_author}}');

        $this->dropTable('{{%book}}');
        $this->dropTable('{{%author}}');
    }
}
