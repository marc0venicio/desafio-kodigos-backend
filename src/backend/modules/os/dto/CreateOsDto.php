<?php

declare(strict_types=1);

namespace backend\modules\os\dto;

/**
 * @psalm-immutable
 */
final readonly class CreateOsDto
{
    /**
     * @param string[] $checklistItems
     */
    public function __construct(
        public int $userId,
        public string $description,
        public array $checklistItems = [],
    ) {}
}
