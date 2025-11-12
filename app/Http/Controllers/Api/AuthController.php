<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $service) {}

    public function register(RegisterRequest $request)
    {
        $user = $this->service->register($request->validated());
        return response()->json(['data' => $user], 201);
    }

    public function login(LoginRequest $request)
    {
        $token = $this->service->login($request->email, $request->password);
        if (!$token) {
            return response()->json(['message' => 'Credenciais inválidas'], 401);
        }
        return $this->respondWithToken($token);
    }

    public function logout()
    {
        $this->service->logout();
        return response()->json(['message' => 'Desconectado com sucesso']);
    }

    public function refresh()
    {
        $token = $this->service->refresh();
        return $this->respondWithToken($token);
    }

    public function me()
    {
        return response()->json(['data' => $this->service->me()]);
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ]);
    }
}
