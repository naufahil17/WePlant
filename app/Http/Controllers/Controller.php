<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    /**
     * Check if the authenticated user has the required role
     * 
     * @param string|array $roles
     * @return bool
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function ensureUserHasRole($roles)
    {
        if (!Auth::check()) {
            abort(403, 'Anda harus login terlebih dahulu.');
        }

        $user = Auth::user();
        $allowedRoles = is_array($roles) ? $roles : [$roles];
        
        if (!in_array($user->role, $allowedRoles)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return true;
    }
}
