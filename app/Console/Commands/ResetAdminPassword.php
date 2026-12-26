<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:reset-password {email=admin@mampang3fc.sch.id} {--password=}')]
#[Description('Reset password akun admin (darurat jika lupa password)')]
class ResetAdminPassword extends Command
{
    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User dengan email '{$email}' tidak ditemukan.");

            return self::FAILURE;
        }

        if (! $user->isAdmin()) {
            $this->warn("Peringatan: user '{$email}' bukan admin (role: {$user->role}).");
        }

        $password = $this->option('password');

        if (! $password) {
            $password = $this->secret('Masukkan password baru (minimal 8 karakter)');
            if (! $password || strlen($password) < 8) {
                $this->error('Password minimal 8 karakter.');

                return self::FAILURE;
            }

            $confirm = $this->secret('Konfirmasi password baru');
            if ($password !== $confirm) {
                $this->error('Konfirmasi password tidak cocok.');

                return self::FAILURE;
            }
        } elseif (strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        $user->password = $password;
        $user->failed_login_attempts = 0;
        $user->locked_until = null;
        $user->must_change_password = false;
        $user->save();

        $this->info("✓ Password untuk '{$user->email}' berhasil direset.");
        $this->info('  Akun juga telah di-unlock (failed attempts direset).');

        return self::SUCCESS;
    }
}
