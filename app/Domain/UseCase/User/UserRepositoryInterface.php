<?php

namespace App\Domain\UseCase\User;

use App\Domain\Entities\User\User;

interface UserRepositoryInterface
{
    public function create(User $user): User;
    public function findById(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function findByToken(string $token): ?User;
    public function update(User $user): void;
    public function createToken(int $userid): string;
    public function deleteToken(int $userId): void;
}
