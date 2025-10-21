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
        $this->command->newLine();
        $this->command->info('👤 Users Seeding');
        $this->command->line('   ───────────────────────────────────────');

        // Create an admin user
        User::firstOrCreate(
            ['email' => 'admin@waste2product.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Optionally create a regular test user
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('   ✓ Admin: admin@waste2product.com (password: password)');
        $this->command->info('   ✓ User: user@example.com (password: password)');
        $this->command->warn('   ⚠ Change passwords after first login!');
    }
}
