<?php

namespace App\Http\Controllers\Api; // <-- Namespace kita

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class PasswordResetLinkController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        // Kirim link reset password
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json(['status' => 'Kami telah mengirimkan tautan reset kata sandi Anda melalui email!']);
        }

        throw ValidationException::withMessages([
            'email' => [trans($status)],
        ]);
    }
}
