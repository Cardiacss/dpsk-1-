<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login'); 
        }

        $user = Auth::user();

        $allowed = false;
        
        foreach ($roles as $role) {
            
            if ($user->jabatan === $role) {
                $allowed = true;
                break;
            }
            
        }

        if (!$allowed) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }

    private function roleToLevel(string $role): ?int
    {
        return match($role) {
            'Administrator' => -1,
            'Operator1' => 1,
            'Operator Mitra' => 1,
            'Kepala Jabatan' => 0,
            default => null
        };
    }
}