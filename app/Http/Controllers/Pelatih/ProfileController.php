<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function editPassword()
    {
        return view('pelatih.profile.password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Password saat ini salah.',
        ]);

        $request->user()->password = $validated['password'];
        $request->user()->failed_login_attempts = 0;
        $request->user()->locked_until = null;
        $request->user()->must_change_password = false;
        $request->user()->save();

        return redirect()->route('pelatih.dashboard')->with('success', 'Password berhasil diubah.');
    }
}
