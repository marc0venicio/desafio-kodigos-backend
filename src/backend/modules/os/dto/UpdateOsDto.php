<?php

declare(strict_types=1);

namespace backend\modules\os\dto;

final readonly class UpdateOsDto
{
    /**
     * @param array<int,array{id?:int,label:string,is_done?:bool}> $checklist
     */
    public function __construct(
        public int $osId,
        public ?string $description,
        public ?string $status,
        public array $checklist = [],
    ) {}
}
