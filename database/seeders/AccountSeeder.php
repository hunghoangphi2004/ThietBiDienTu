<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Account;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $role = Role::first();

        Account::create([
            'fullname' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('123456'),
            'role_id' => $role->id
        ]);
    }
}
