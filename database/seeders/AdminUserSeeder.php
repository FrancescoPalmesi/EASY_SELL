<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin user already exists
        if (User::where('email', 'admin@admin.com')->exists()) {
            $this->command->info('Admin user already exists. Skipping...');
            return;
        }

        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('1234'),
            'role' => 'admin',
            'can_access_products' => true,
            'can_access_suppliers' => true,
            'can_access_companies' => true,
            'can_access_clients' => true,
            'can_access_stock' => true,
            'can_access_sales' => true,
            'can_access_reports' => true,
            'can_manage_users' => true,
            'is_active' => true,
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@admin.com');
        $this->command->info('Password: 1234');
    }
}
