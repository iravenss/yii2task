<?php

declare(strict_types=1);

namespace common\services\report;

use common\dto\report\TopAuthorsYearQuery;
use common\repositories\ReportRepository;
use DomainException;

final class TopAuthorsByYearReportService
{
    public function __construct(
        private ReportRepository $reports,
    ) {
    }

    /**
     * @return array<int, array{author_id: int, full_name: string, books_count: int}>
     */
    public function execute(TopAuthorsYearQuery $query): array
    {
        if ($query->year < 1000 || $query->year > 2100) {
            throw new DomainException('Некорректный год.');
        }
        return $this->reports->topAuthorsByPublicationYear($query->year, 10);
    }
}
