<?php

declare(strict_types=1);

namespace common\dto\book;

final class BookUpdateInput
{
    /**
     * @param int[] $authorIds
     */
    public function __construct(
        public readonly string $title,
        public readonly int $publicationYear,
        public readonly ?string $description,
        public readonly ?string $isbn,
        public readonly array $authorIds,
        public readonly ?string $coverImagePath,
        public readonly bool $replaceCover,
    ) {
    }
}
