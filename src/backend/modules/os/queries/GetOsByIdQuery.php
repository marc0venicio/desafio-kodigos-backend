<?php

declare(strict_types=1);

namespace backend\modules\os\queries;

final readonly class GetOsByIdQuery
{
    public function __construct(
        public int $id,
    ) {}
}
