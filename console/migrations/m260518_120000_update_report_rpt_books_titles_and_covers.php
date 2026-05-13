<?php

declare(strict_types=1);

use yii\db\Migration;
use yii\helpers\FileHelper;

/**
 * Для БД, где уже применена m260517 со старыми заголовками: обновить названия, описания и обложки
 * по тем же данным, что и в {@see __DIR__ . '/data/report_rpt_demo_books.php'}.
 */
class m260518_120000_update_report_rpt_books_titles_and_covers extends Migration
{
    private const ISBN_PREFIX = '978-5-RPT-';

    public function safeUp(): void
    {
        $coversDir = \Yii::getAlias('@frontend/web/uploads/covers');
        FileHelper::createDirectory($coversDir);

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
            $isbn = sprintf('%s%04d-%02d', self::ISBN_PREFIX, $year, $slot);
            $coverPath = $this->writeReportCover($coversDir, $masterPath, $year, $slot, $seq, (int) $row['picsum']);
            $this->update(
                '{{%book}}',
                [
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'cover_image' => $coverPath,
                ],
                ['isbn' => $isbn]
            );
        }
    }

    public function safeDown(): void
    {
        $coversDir = \Yii::getAlias('@frontend/web/uploads/covers');
        if (is_dir($coversDir)) {
            foreach (glob($coversDir . '/demo_rpt_*.jpg') ?: [] as $file) {
                @unlink($file);
            }
            @unlink($coversDir . DIRECTORY_SEPARATOR . '_report_rpt_master.jpg');
        }
        $this->update(
            '{{%book}}',
            ['cover_image' => null],
            ['like', 'isbn', self::ISBN_PREFIX . '%', false]
        );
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
