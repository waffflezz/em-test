<?php

namespace App\Domain\Dto;

use App\Domain\Entities\User\User;

readonly class LoginResultDto
{
    public function __construct(
        public User   $user,
        public string $token
    ) {}
}
