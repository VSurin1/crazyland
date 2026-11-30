<?php

namespace App\Http\Controllers\Account;

use App\Domains\Account\Services\AccountService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Account\LoginRequest;
use App\Http\Requests\Account\PasswordResetLinkRequest;
use App\Http\Requests\Account\RegisterRequest;
use App\Http\Requests\Account\ResetPasswordRequest;
use App\Http\Resources\Account\AccountResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function __construct(private AccountService $accounts) {}

    public function show(Request $request): JsonResponse
    {
        $user = $request->user('customer');

        return response()->json([
            'data' => $user ? new AccountResource($user) : null,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        abort_if($request->user('customer'), 409);

        $user = $this->accounts->register($request->validated());
        Auth::guard('customer')->login($user);

        return (new AccountResource($user))->response()->setStatusCode(201);
    }

    public function login(LoginRequest $request): AccountResource
    {
        abort_if($request->user('customer'), 409);

        $credentials = $request->validated();
        $guard = Auth::guard('customer');

        if (! $guard->attempt([
            'id' => $this->accounts->findUserIdByPhone($credentials['phone']),
            'password' => $credentials['password'],
        ])) {
            throw ValidationException::withMessages(['phone' => __('account.login.invalid')]);
        }

        return new AccountResource($guard->user());
    }

    public function logout(Request $request): Response
    {
        Auth::guard('customer')->logout();
        $request->session()->regenerate(true);

        return response()->noContent();
    }

    public function sendPasswordResetLink(PasswordResetLinkRequest $request): Response
    {
        $this->accounts->sendPasswordResetLink($request->validated('email'));

        return response()->noContent();
    }

    public function resetPassword(ResetPasswordRequest $request): Response
    {
        $this->accounts->resetPassword($request->validated());

        return response()->noContent();
    }
}
