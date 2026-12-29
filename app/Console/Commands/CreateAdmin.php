<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('admin:create {--name=} {--email=} {--password=} {--phone=} {--force-change}')]
#[Description('Buat akun administrator baru')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama lengkap admin', 'Admin Mampang 3 FC');
        $email = $this->option('email') ?: $this->ask('Email admin', 'admin@mampang3fc.sch.id');
        $phone = $this->option('phone');

        if ($phone === null && $this->input->isInteractive()) {
            $phone = $this->ask('No. telepon (opsional, tekan Enter untuk lewati)');
        }

        $password = $this->option('password');

        if (! $password) {
            $password = $this->secret('Password admin (minimal 8 karakter, huruf & angka)');
            $confirm = $this->secret('Konfirmasi password');

            if ($password !== $confirm) {
                $this->error('Konfirmasi password tidak cocok.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'phone' => $phone ?: null,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', Password::min(8)->letters()->numbers()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone ?: null,
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
            'must_change_password' => (bool) $this->option('force-change'),
        ]);

        $this->info('✓ Akun admin berhasil dibuat!');
        $this->info("  Nama  : {$user->name}");
        $this->info("  Email : {$user->email}");
        $this->info('  Role  : admin');

        if ($user->must_change_password) {
            $this->info('  Catatan: Admin wajib mengganti password saat login pertama.');
        }

        return self::SUCCESS;
    }
}
