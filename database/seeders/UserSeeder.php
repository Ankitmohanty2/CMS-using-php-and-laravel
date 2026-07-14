<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Rajesh Sharma', 'email' => 'admin@crm.com', 'role' => 'Admin', 'phone' => '+91 9876543210'],
            ['name' => 'Priya Patel', 'email' => 'manager@crm.com', 'role' => 'Manager', 'phone' => '+91 9876543211'],
            ['name' => 'Amit Kumar', 'email' => 'sales@crm.com', 'role' => 'Sales Executive', 'phone' => '+91 9876543212'],
            ['name' => 'Sneha Reddy', 'email' => 'support@crm.com', 'role' => 'Support', 'phone' => '+91 9876543213'],
            ['name' => 'Vikram Singh', 'email' => 'marketing@crm.com', 'role' => 'Marketing', 'phone' => '+91 9876543214'],
            ['name' => 'Anjali Nair', 'email' => 'hr@crm.com', 'role' => 'HR', 'phone' => '+91 9876543215'],
        ];

        foreach ($users as $userData) {
            $user = User::query()->updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'phone' => $userData['phone'],
                    'avatar' => null,
                    'status' => 'active',
                    'address' => 'Andheri East, Mumbai, Maharashtra',
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$userData['role']]);
        }
    }
}
