<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password) {
            $allowed = $request->routeIs('admin.password.*', 'pelatih.password.*', 'logout');

            if (! $allowed) {
                $target = $user->isAdmin()
                    ? route('admin.password.edit')
                    : route('pelatih.password.edit');

                return redirect()->to($target)->with(
                    'warning',
                    'Anda masih menggunakan password default. Silakan ganti password terlebih dahulu.'
                );
            }
        }

        return $next($request);
    }
}
