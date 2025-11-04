<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\ApiResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthenticatedTokenController extends Controller
{
    /**
     * Handle an incoming authentication request and generate a token.
     */
    public function store(LoginRequest $request): JsonResponse
    {
        try {
            // Log the login attempt securely (without logging password)
            Log::info('Login attempt', [
                'email' => $request->input('email'),
                'ip' => $request->ip()
            ]);

            // Authenticate user
            $request->authenticate();

            // Create token
            $token = $request->user()->createToken('auth_token')->plainTextToken;

            // Log successful authentication details
            Log::info('Authentication successful', [
                'username' => $request->user()->username,
                'email' => $request->user()->email
            ]);

            // Return token response
            return (new ApiResource(true, 'Authentication successful', [
                'id' => $request->user()->id,
                'username' => $request->user()->username,
                'email' => $request->user()->email,
                'token' => $token
            ]))->response();
        } catch (\Exception $e) {
            // Log authentication errors
            Log::error('Authentication failed', [
                'email' => $request->input('email'),
                'ip' => $request->ip(),
                'error' => $e->getMessage()
            ]);

            return (new ApiResource(false, 'Authentication failed', null))->response()->setStatusCode(401);
        }
    }

    /**
     * Revoke the authentication token.
     */
    public function destroy(Request $request): JsonResponse
    {
        try {
            // Revoke current token
            $request->user()->currentAccessToken()->delete();

            return (new ApiResource(true, 'Successfully logged out', null))->response();
        } catch (\Exception $e) {
            Log::error('Logout failed', [
                'error' => $e->getMessage()
            ]);

            return (new ApiResource(false, 'Logout failed', null))->response()->setStatusCode(500);
        }
    }
}
