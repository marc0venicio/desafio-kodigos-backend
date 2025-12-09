<?php

declare(strict_types=1);

namespace backend\modules\os\commands;

final readonly class ToggleChecklistItemCommand
{
    public function __construct(
        public int $osId,
        public int $itemId,
        public bool $done,
    ) {}
}
