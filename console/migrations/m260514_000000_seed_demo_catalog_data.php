<?php

declare(strict_types=1);

use yii\db\Migration;
use yii\helpers\FileHelper;

/**
 * Демо-наполнение каталога (авторы с ФИО, книги, обложка с picsum.photos, подписки).
 * Идентификация для safeDown: ISBN вида 978-5-SEED-… и фиксированный список ФИО авторов.
 */
class m260514_000000_seed_demo_catalog_data extends Migration
{
    /** @var string[] */
    private const SEED_AUTHOR_NAMES = [
        'Толстой Алексей Николаевич',
        'Чхартишвили Григорий Шалвович',
        'Пелевин Виктор Олегович',
        'Рубина Дина Ильинична',
        'Водолазкин Евгений Германович',
        'Прилепин Захар Юрьевич',
        'Улицкая Людмила Евгеньевна',
        'Лукьяненко Сергей Васильевич',
    ];

    public function safeUp(): void
    {
        $coversDir = \Yii::getAlias('@frontend/web/uploads/covers');
        FileHelper::createDirectory($coversDir);

        $authorIds = [];
        foreach (self::SEED_AUTHOR_NAMES as $name) {
            $this->insert('{{%author}}', ['full_name' => $name]);
            $authorIds[] = (int) $this->db->getLastInsertID();
        }

        $books = [
            ['t' => 'Хождение по мукам', 'y' => 2020, 'd' => 'Исторический роман, первая часть трилогии.', 'isbn' => '978-5-SEED-00001', 'picsum' => 29, 'a' => [0, 1]],
            ['t' => 'Пётр Первый', 'y' => 2020, 'd' => 'Биографический роман.', 'isbn' => '978-5-SEED-00002', 'picsum' => 33, 'a' => [0]],
            ['t' => 'Азазель', 'y' => 2019, 'd' => 'Приключения Эраста Фандорина.', 'isbn' => '978-5-SEED-00003', 'picsum' => 42, 'a' => [1]],
            ['t' => 'Турецкий гамбит', 'y' => 2019, 'd' => 'Вторая книга о Фандорине.', 'isbn' => '978-5-SEED-00004', 'picsum' => 48, 'a' => [1]],
            ['t' => 'Левиафан', 'y' => 2021, 'd' => 'Детектив в стиле викторианской эпохи.', 'isbn' => '978-5-SEED-00005', 'picsum' => 64, 'a' => [1]],
            ['t' => 'Generation «П»', 'y' => 2021, 'd' => 'Роман о поколении 1990-х.', 'isbn' => '978-5-SEED-00006', 'picsum' => 76, 'a' => [2]],
            ['t' => 'Чапаев и Пустота', 'y' => 2022, 'd' => 'Философская проза.', 'isbn' => '978-5-SEED-00007', 'picsum' => 82, 'a' => [2]],
            ['t' => 'На Верхней Масловке', 'y' => 2022, 'd' => 'Повести и рассказы.', 'isbn' => '978-5-SEED-00008', 'picsum' => 95, 'a' => [3]],
            ['t' => 'Астория, Астория', 'y' => 2023, 'd' => 'Роман о жизни эмигрантов.', 'isbn' => '978-5-SEED-00009', 'picsum' => 101, 'a' => [3]],
            ['t' => 'Лавр', 'y' => 2023, 'd' => 'Роман о средневековье.', 'isbn' => '978-5-SEED-00010', 'picsum' => 111, 'a' => [4]],
            ['t' => 'Брисса', 'y' => 2024, 'd' => 'История любви и города.', 'isbn' => '978-5-SEED-00011', 'picsum' => 124, 'a' => [4]],
            ['t' => 'Обитель', 'y' => 2024, 'd' => 'Роман о Соловецком лагере.', 'isbn' => '978-5-SEED-00012', 'picsum' => 137, 'a' => [5]],
            ['t' => 'Казус Кукоцкого', 'y' => 2020, 'd' => 'Роман о судьбе врача.', 'isbn' => '978-5-SEED-00013', 'picsum' => 145, 'a' => [6]],
            ['t' => 'Ночной дозор', 'y' => 2025, 'd' => 'Городское фэнтези.', 'isbn' => '978-5-SEED-00014', 'picsum' => 154, 'a' => [7]],
            ['t' => 'Дневной дозор', 'y' => 2025, 'd' => 'Продолжение «Ночного дозора».', 'isbn' => '978-5-SEED-00015', 'picsum' => 167, 'a' => [7]],
        ];

        $masterPath = $coversDir . DIRECTORY_SEPARATOR . '_demo_master.jpg';
        $masterBytes = $this->fetchPicsumImage(29);
        if ($masterBytes !== null) {
            file_put_contents($masterPath, $masterBytes);
        }

        foreach ($books as $i => $row) {
            $coverPath = $this->copyDemoCover($coversDir, $masterPath, (int) $row['picsum'], $i);
            $this->insert('{{%book}}', [
                'title' => $row['t'],
                'publication_year' => $row['y'],
                'description' => $row['d'],
                'isbn' => $row['isbn'],
                'cover_image' => $coverPath,
            ]);
            $bookId = (int) $this->db->getLastInsertID();
            foreach ($row['a'] as $aidx) {
                $this->insert('{{%book_author}}', [
                    'book_id' => $bookId,
                    'author_id' => $authorIds[$aidx],
                ]);
            }
        }

        $this->batchInsert('{{%author_subscription}}', ['author_id', 'phone'], [
            [$authorIds[1], '+79001112233'],
            [$authorIds[1], '+79002223344'],
            [$authorIds[7], '+79003334455'],
        ]);
    }

    public function safeDown(): void
    {
        $this->delete('{{%book}}', ['like', 'isbn', '978-5-SEED-%', false]);
        $this->delete('{{%author}}', ['in', 'full_name', self::SEED_AUTHOR_NAMES]);
        $coversDir = \Yii::getAlias('@frontend/web/uploads/covers');
        if (is_dir($coversDir)) {
            foreach (glob($coversDir . '/demo_picsum_*.jpg') ?: [] as $file) {
                @unlink($file);
            }
            @unlink($coversDir . '/_demo_master.jpg');
        }
    }

    private function fetchPicsumImage(int $picsumId): ?string
    {
        $url = sprintf('https://picsum.photos/id/%d/240/360.jpg', $picsumId);
        $ctx = stream_context_create([
            'http' => [
                'timeout' => 15,
                'follow_location' => 1,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);
        $binary = @file_get_contents($url, false, $ctx);

        return ($binary !== false && $binary !== '') ? $binary : null;
    }

    private function copyDemoCover(string $coversDir, string $masterPath, int $picsumId, int $seq): ?string
    {
        $filename = 'demo_picsum_' . $picsumId . '_' . $seq . '.jpg';
        $fullPath = $coversDir . DIRECTORY_SEPARATOR . $filename;
        if (is_file($masterPath) && @copy($masterPath, $fullPath)) {
            return '/uploads/covers/' . $filename;
        }

        return null;
    }
}
