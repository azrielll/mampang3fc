<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if ($user && $user->isLocked()) {
            $this->logLoginAttempt($user->id, $credentials['email'], $request, 'blocked', 'Account is locked');
            
            $minutesLeft = now()->diffInMinutes($user->locked_until);
            
            return back()->withErrors([
                'email' => "Akun Anda terkunci karena terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$minutesLeft} menit.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $this->logLoginAttempt($user->id, $credentials['email'], $request, 'failed', 'Account is inactive');

                return back()->withErrors([
                    'email' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            
            $user->resetFailedAttempts();
            $user->updateLastLogin($request->ip());
            
            $this->logLoginAttempt($user->id, $credentials['email'], $request, 'success');

            if ($user->must_change_password) {
                $target = $user->isAdmin() ? 'admin.password.edit' : 'pelatih.password.edit';

                return redirect()->route($target)->with(
                    'warning',
                    'Anda masih menggunakan password default. Silakan ganti password terlebih dahulu.'
                );
            }

            if ($user->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->isPelatih()) {
                return redirect()->intended('/pelatih/dashboard');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $this->logLoginAttempt($user->id, $credentials['email'], $request, 'failed', 'Invalid role');

            return back()->withErrors([
                'email' => 'Role akun tidak valid.',
            ])->onlyInput('email');
        }

        if ($user) {
            $user->incrementFailedAttempts();
            $this->logLoginAttempt($user->id, $credentials['email'], $request, 'failed', 'Invalid credentials');
        } else {
            $this->logLoginAttempt(null, $credentials['email'], $request, 'failed', 'User not found');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    protected function logLoginAttempt(?int $userId, string $email, Request $request, string $status, ?string $reason = null): void
    {
        LoginLog::create([
            'user_id' => $userId,
            'email' => $email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => $status,
            'failed_reason' => $reason,
        ]);
    }
}