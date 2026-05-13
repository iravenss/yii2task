<?php

declare(strict_types=1);

namespace common\dto\report;

final class TopAuthorsYearQuery
{
    public function __construct(
        public readonly int $year,
    ) {
    }
}
