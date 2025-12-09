<?php

declare(strict_types=1);

namespace backend\modules\os\commands;

use backend\modules\os\dto\CreateOsDto;

final readonly class CreateOsCommand
{
    public function __construct(
        public CreateOsDto $dto,
    ) {}
}
