<?php

declare(strict_types=1);

namespace backend\modules\os\dto;

/**
 * @psalm-immutable
 */
final readonly class OsViewDto
{
    /**
     * @param array<int,array{id:int,label:string,is_done:bool}> $checklist
     * @param array<int,array{id:int,path:string}>                $photos
     */
    public function __construct(
        public int $id,
        public int $userId,
        public string $description,
        public string $status,
        public string $createdAt,
        public array $checklist,
        public array $photos,
    ) {}
}
