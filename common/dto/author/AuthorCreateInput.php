<?php

declare(strict_types=1);

namespace common\dto\author;

final class AuthorCreateInput
{
    public function __construct(
        public readonly string $fullName,
    ) {
    }
}
