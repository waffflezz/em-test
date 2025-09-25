<?php

namespace App\Domain\UseCase\Auth;

use App\Domain\Dto\LoginResultDto;
use App\Domain\Entities\User\User;
use App\Domain\Exceptions\Auth\InvalidCredentialsException;
use App\Domain\Exceptions\User\UserNotFoundException;
use App\Domain\Services\Utils\Hasher\HasherInterface;
use App\Domain\UseCase\User\UserRepositoryInterface;

class RegisterUseCase implements RegisterUseCaseInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly HasherInterface         $hasher,
    ) {}

    public function register(string $name, string $email, string $password): User
    {
        $hashPassword = $this->hasher->hash($password);
        $user = new User(null, $name, $email, null, $hashPassword);
        return $this->userRepository->create($user);
    }

    /**
     * @throws InvalidCredentialsException
     * @throws UserNotFoundException
     */
    public function login(string $email, string $password): LoginResultDTO
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            throw new UserNotFoundException("Invalid email", 401);
        }

        if (!$this->hasher->check($password, $user->getPassword())) {
            throw new InvalidCredentialsException("Invalid credentials", 401);
        }

        $token = $this->userRepository->createToken($user->getId());

        return new LoginResultDTO($user, $token);
    }

    public function logout(int $userId): void
    {
        $user = $this->userRepository->findById($userId);
        $this->userRepository->deleteToken($user->getId());
    }
}
