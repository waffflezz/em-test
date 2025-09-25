<?php

namespace App\Infrastructure\Repository;

use App\Domain\Entities\User\User;
use App\Domain\Exceptions\Auth\InvalidTokenException;
use App\Domain\Exceptions\User\UserNotFoundException;
use App\Domain\UseCase\User\UserRepositoryInterface;
use App\Models\UserModel;
use Laravel\Sanctum\PersonalAccessToken;

class UserRepository implements UserRepositoryInterface
{
    public function create(User $user): User
    {
        return UserModel::create([
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
        ])->toDomain();
    }

    public function findById(int $id): ?User
    {
        $user = UserModel::find($id);
        return $user ? $user->toDomain() : null;
    }

    public function findByEmail(string $email): ?User
    {
        $user = UserModel::where('email', $email)->first();
        return $user?->toDomain();
    }

    /**
     * @throws UserNotFoundException
     */
    public function update(User $user): void
    {
        /** @var UserModel $updateUser */
        $updateUser = UserModel::find($user->getId());

        if (!$updateUser) {
            throw new UserNotFoundException("User with id {$user->getId()} was not found", 404);
        }

        $updateUser->fill([
            'name' => $user->getName(),
            'email' => $user->getEmail(),
        ]);
        $updateUser->save();
    }

    /**
     * @throws UserNotFoundException
     */
    public function createToken(int $userid): string
    {
        $user = UserModel::find($userid);
        if (!$user) {
            throw new UserNotFoundException("User with id {$userid} was not found", 404);
        }

        return $user->createToken('auth_token')->plainTextToken;
    }

    /**
     * @throws UserNotFoundException
     */
    public function deleteToken(int $userId): void
    {
        $user = UserModel::find($userId);
        if (!$user) {
            throw new UserNotFoundException("User with id $userId was not found", 404);
        }

        $user->tokens()->delete();
    }

    /**
     * @throws InvalidTokenException
     * @throws UserNotFoundException
     */
    public function findByToken(string $token): ?User
    {
        $tokenModel = PersonalAccessToken::findToken($token);
        if (!$tokenModel) {
            throw new InvalidTokenException('Invalid or expired token', 404);
        }

        $user = $tokenModel->tokenable;

        if (!$user) {
            throw new UserNotFoundException("User not found", 404);
        }

        return $user->toDomain();
    }
}
