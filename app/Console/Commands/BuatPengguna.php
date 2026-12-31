<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('toko:pengguna {email} {--nama=Kasir}')]
#[Description('Buat akun kasir, atau ganti kata sandinya bila email sudah terdaftar')]
class BuatPengguna extends Command
{
    public function handle(): int
    {
        $data = [
            'email' => $this->argument('email'),
            'name' => $this->option('nama'),
            'password' => (string) $this->secret('Kata sandi (minimal 10 karakter)'),
        ];
        $cek = Validator::make($data, [
            'email' => 'required|email|max:255',
            'name' => 'required|string|max:255',
            'password' => ['required', Password::min(10), 'max:72'],
        ]);
        if ($cek->fails()) {
            $this->error(implode("\n", $cek->errors()->all()));

            return self::FAILURE;
        }
        $user = User::updateOrCreate(['email' => $data['email']], $data);
        $user->forceFill(['remember_token' => null])->save();
        $this->info($user->wasRecentlyCreated ? 'Akun dibuat.' : 'Kata sandi diganti.');

        return self::SUCCESS;
    }
}
