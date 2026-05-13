<?php

declare(strict_types=1);

use yii\db\Migration;
use yii\helpers\FileHelper;

/**
 * Доп. авторы и книги за 2024–2026: в каждом из этих лет уникальных авторов с книгами > 10,
 * чтобы отчёт «топ-10 за год» обрезался по лимиту.
 *
 * Названия и обложки: {@see __DIR__ . '/data/report_rpt_demo_books.php'}.
 * Откат: ISBN 978-5-RPT-%, фиксированный список ФИО, файлы demo_rpt_*.jpg и _report_rpt_master.jpg.
 */
class m260517_120000_add_report_demo_authors_2024_2026 extends Migration
{
    /** @var string[] */
    private const REPORT_AUTHOR_NAMES = [
        'Аксёнов Пётр Дмитриевич',
        'Белова Мария Игоревна',
        'Воронцов Антон Ефимович',
        'Громова Ольга Владимировна',
        'Дьяконов Артём Павлович',
        'Ермолова Елена Николаевна',
        'Жуков Денис Константинович',
        'Зимина Ксения Андреевна',
        'Ильин Роман Олегович',
        'Копылова Анна Михайловна',
        'Лебедев Максим Сергеевич',
        'Михайлова Ирина Денисовна',
    ];

    private const ISBN_PREFIX = '978-5-RPT-';

    public function safeUp(): void
    {
        $coversDir = \Yii::getAlias('@frontend/web/uploads/covers');
        FileHelper::createDirectory($coversDir);

        $authorIds = [];
        foreach (self::REPORT_AUTHOR_NAMES as $name) {
            $this->insert('{{%author}}', ['full_name' => $name]);
            $authorIds[] = (int) $this->db->getLastInsertID();
        }

        /** @var list<array{y: int, slot: int, title: string, description: string, picsum: int}> $bookRows */
        $bookRows = require __DIR__ . '/data/report_rpt_demo_books.php';

        $masterPath = $coversDir . DIRECTORY_SEPARATOR . '_report_rpt_master.jpg';
        $seedMaster = $coversDir . DIRECTORY_SEPARATOR . '_demo_master.jpg';
        if (is_file($seedMaster)) {
            @copy($seedMaster, $masterPath);
        }
        if (!is_file($masterPath)) {
            $bytes = $this->fetchPicsumImage(203);
            if ($bytes !== null) {
                file_put_contents($masterPath, $bytes);
            }
        }

        foreach ($bookRows as $seq => $row) {
            $slot = (int) $row['slot'];
            $year = (int) $row['y'];
            $authorId = $authorIds[$slot - 1];
            $isbn = sprintf('%s%04d-%02d', self::ISBN_PREFIX, $year, $slot);
            $coverPath = $this->writeReportCover($coversDir, $masterPath, $year, $slot, $seq, (int) $row['picsum']);
            $this->insert('{{%book}}', [
                'title' => $row['title'],
                'publication_year' => $year,
                'description' => $row['description'],
                'isbn' => $isbn,
                'cover_image' => $coverPath,
            ]);
            $bookId = (int) $this->db->getLastInsertID();
            $this->insert('{{%book_author}}', [
                'book_id' => $bookId,
                'author_id' => $authorId,
            ]);
        }
    }

    public function safeDown(): void
    {
        $this->delete('{{%book}}', ['like', 'isbn', self::ISBN_PREFIX . '%', false]);
        $this->delete('{{%author}}', ['in', 'full_name', self::REPORT_AUTHOR_NAMES]);
        $coversDir = \Yii::getAlias('@frontend/web/uploads/covers');
        if (is_dir($coversDir)) {
            foreach (glob($coversDir . '/demo_rpt_*.jpg') ?: [] as $file) {
                @unlink($file);
            }
            @unlink($coversDir . DIRECTORY_SEPARATOR . '_report_rpt_master.jpg');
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

    private function writeReportCover(
        string $coversDir,
        string $masterPath,
        int $year,
        int $slot,
        int $seq,
        int $picsumId
    ): ?string {
        $filename = sprintf('demo_rpt_%d_%02d_%d.jpg', $year, $slot, $seq);
        $fullPath = $coversDir . DIRECTORY_SEPARATOR . $filename;
        $bytes = $this->fetchPicsumImage($picsumId);
        if ($bytes !== null && @file_put_contents($fullPath, $bytes) !== false) {
            return '/uploads/covers/' . $filename;
        }
        if (is_file($masterPath) && @copy($masterPath, $fullPath)) {
            return '/uploads/covers/' . $filename;
        }

        return null;
    }
}
