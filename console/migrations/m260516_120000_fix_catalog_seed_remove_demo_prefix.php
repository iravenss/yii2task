<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Переименование демо-авторов/книг (убрать префикс «ДЕМО|»), нормализация ISBN для сидов.
 * Создано через: php yii migrate/create fix_catalog_seed_names_and_report_defaults, затем переименовано
 * (дата после m260514_*, чтобы порядок применения был корректным).
 */
class m260516_120000_fix_catalog_seed_remove_demo_prefix extends Migration
{
    public function safeUp(): void
    {
        $authorMap = [
            'ДЕМО|Алексей Толстой' => 'Толстой Алексей Николаевич',
            'ДЕМО|Борис Акунин' => 'Чхартишвили Григорий Шалвович',
            'ДЕМО|Виктор Пелевин' => 'Пелевин Виктор Олегович',
            'ДЕМО|Дина Рубина' => 'Рубина Дина Ильинична',
            'ДЕМО|Евгений Водолазкин' => 'Водолазкин Евгений Германович',
            'ДЕМО|Захар Прилепин' => 'Прилепин Захар Юрьевич',
            'ДЕМО|Людмила Улицкая' => 'Улицкая Людмила Евгеньевна',
            'ДЕМО|Сергей Лукьяненко' => 'Лукьяненко Сергей Васильевич',
        ];
        foreach ($authorMap as $from => $to) {
            $this->update('{{%author}}', ['full_name' => $to], ['full_name' => $from]);
        }

        $prefix = 'ДЕМО|';
        $this->execute(
            'UPDATE {{%book}} SET title = SUBSTRING(title, CHAR_LENGTH(:prefix) + 1) WHERE title LIKE :like',
            [':prefix' => $prefix, ':like' => $prefix . '%']
        );

        $this->execute(
            "UPDATE {{%book}} SET isbn = REPLACE(isbn, '978-5-DEMO', '978-5-SEED') WHERE isbn LIKE '978-5-DEMO%'"
        );
    }

    public function safeDown(): void
    {
        echo "m260516_120000_fix_catalog_seed_remove_demo_prefix: откат не предусмотрен.\n";
    }
}
