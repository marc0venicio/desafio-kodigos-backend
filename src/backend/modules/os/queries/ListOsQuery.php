<?php

declare(strict_types=1);

namespace backend\modules\os\queries;

final readonly class ListOsQuery
{
    public function __construct(
        public int $userId,
        public ?string $status = null,
        public ?string $search = null,
        public int $page = 1,
        public int $perPage = 15,
    ) {}
}
