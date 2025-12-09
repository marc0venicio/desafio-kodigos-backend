<?php

declare(strict_types=1);

namespace backend\modules\os\commands;

use backend\modules\os\dto\UpdateOsDto;

final readonly class UpdateOsCommand
{
    public function __construct(
        public UpdateOsDto $dto,
    ) {}
}
