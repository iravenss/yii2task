<?php

declare(strict_types=1);

namespace common\dto\subscription;

final class SubscribeToAuthorInput
{
    public function __construct(
        public readonly int $authorId,
        public readonly string $phone,
    ) {
    }
}
