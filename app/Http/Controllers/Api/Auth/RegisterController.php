<?php

namespace App\Http\Controllers\Api\Auth;

use App\Domain\Exceptions\Auth\InvalidCredentialsException;
use App\Domain\Exceptions\User\UserNotFoundException;
use App\Domain\UseCase\Auth\RegisterUseCaseInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\LoginUserResource;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __construct(
        private readonly RegisterUseCaseInterface $registerUseCase,
    ) {}

    public function register(RegisterRequest $request): UserResource
    {
        $request->validated();

        $user = $this->registerUseCase->register(
            $request->name,
            $request->email,
            $request->password
        );

        return new UserResource($user);
    }

    /**
     * @throws InvalidCredentialsException
     * @throws UserNotFoundException
     */
    public function login(LoginRequest $request): LoginUserResource
    {
        $request->validated();

        $loginResult = $this->registerUseCase->login(
            $request->email,
            $request->password,
        );

        return new LoginUserResource($loginResult);
    }

    public function logout(): JsonResponse
    {
        $this->registerUseCase->logout(Auth::id());

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
