<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\PasswordUpdateResponse as PasswordUpdateResponseContract;

class PasswordUpdateResponse implements PasswordUpdateResponseContract
{
    public function toResponse($request)
    {
        // Logout user
        Auth::guard('web')->logout();

        // Hapus session lama dan buat token CSRF baru
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson()) {
            return new JsonResponse('', 200);
        }

        return redirect()->route('login')->with(
            'status',
            'Password updated successfully. Please log in again with your new password.'
        );
    }
}