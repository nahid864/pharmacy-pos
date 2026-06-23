<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'first_name' => 'Admin',
                'last_name'  => 'User',
                'email'      => 'admin@pharmacare.com',
                'password'   => Hash::make('admin1234'),
                'role'       => 'admin',
                'status'     => 'active',
            ],
            [
                'first_name' => 'Manager',
                'last_name'  => 'User',
                'email'      => 'manager@pharmacare.com',
                'password'   => Hash::make('manager1234'),
                'role'       => 'manager',
                'status'     => 'active',
            ],
            [
                'first_name' => 'Cashier',
                'last_name'  => 'User',
                'email'      => 'cashier@pharmacare.com',
                'password'   => Hash::make('cashier1234'),
                'role'       => 'cashier',
                'status'     => 'active',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
