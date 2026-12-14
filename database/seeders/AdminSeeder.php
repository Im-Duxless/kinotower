<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = Str::lower((string) config('admin.email'));

        if (Admin::where('email', $email)->exists()) {
            return;
        }

        $credentials = Validator::make([
            'email' => $email,
            'password' => config('admin.password'),
        ], [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'max:72'],
        ], [
            'email.*' => 'Укажите корректный ADMIN_EMAIL в файле .env.',
            'password.*' => 'Укажите ADMIN_PASSWORD длиной от 12 до 72 символов в файле .env.',
        ])->validate();

        Admin::firstOrCreate(['email' => $credentials['email']], [
            'name' => 'Администратор',
            'password' => $credentials['password'],
        ]);
    }
}
