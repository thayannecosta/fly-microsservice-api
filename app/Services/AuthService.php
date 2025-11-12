<?php
namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AuthService
{
    public function __construct(protected UserRepositoryInterface $userRepo) {}

    public function register(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        return $this->userRepo->create($data);
    }

    public function login(string $email, string $password): ?string
    {
        $credentials = ['email' => $email, 'password' => $password];
        if (!$token = auth('api')->attempt($credentials)) {
            return null;
        }
        return $token;
    }

    public function logout(): void
    {
        auth('api')->logout();
    }

    public function refresh(): string
    {
        return auth('api')->refresh();
    }

    public function me(): ?User
    {
        return auth('api')->user();
    }
}
