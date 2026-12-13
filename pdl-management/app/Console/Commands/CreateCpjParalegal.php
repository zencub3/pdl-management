<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateCpjParalegal extends Command
{
    protected $signature = 'cpj:create-paralegal';

    protected $description =
        'Initialize the first authorized Paralegal account';

    public function handle(): int
    {
        if (
            User::where('role', 'paralegal')
                ->where('status', 'approved')
                ->exists()
        ) {
            $this->error(
                'An approved Paralegal already exists.'
            );

            return self::FAILURE;
        }

        $name = $this->ask('Full name');
        $email = $this->ask('Email address');
        $password = $this->secret('Password');
        $confirmation = $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:12|max:72|confirmed',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User();

        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'paralegal',
            'status' => 'approved',
            'approved_at' => now(),
        ])->save();

        $this->info(
            'Paralegal account created successfully.'
        );

        return self::SUCCESS;
    }
}
