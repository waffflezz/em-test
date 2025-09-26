<?php

namespace App\Domain\Dto\Policy;

class TaskIdDto
{
    public function __construct(
        public int $id
    ) {}
}
