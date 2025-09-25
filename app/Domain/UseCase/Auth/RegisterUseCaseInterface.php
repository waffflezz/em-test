<?php

namespace App\Domain\UseCase\Auth;

use App\Domain\Dto\LoginResultDto;
use App\Domain\Entities\User\User;
use App\Domain\Exceptions\Auth\InvalidCredentialsException;
use App\Domain\Exceptions\User\UserNotFoundException;

interface RegisterUseCaseInterface
{
    public function register(string $name, string $email, string $password): User;

    /**
     * @param string $email
     * @param string $password
     * @return LoginResultDto
     * @throws InvalidCredentialsException
     * @throws UserNotFoundException
     */
    public function login(string $email, string $password): LoginResultDto;
    public function logout(int $userId): void;
}
