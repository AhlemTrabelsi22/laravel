<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->newLine();
        $this->command->line('═══════════════════════════════════════════════════════');
        $this->command->info('         🌱 DATABASE SEEDING STARTED');
        $this->command->line('═══════════════════════════════════════════════════════');

        // Call seeders in order
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            ListingSeeder::class,
            ForumSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->line('═══════════════════════════════════════════════════════');
        $this->command->info('         ✓ DATABASE SEEDING COMPLETED SUCCESSFULLY');
        $this->command->line('═══════════════════════════════════════════════════════');
        $this->command->newLine();
    }
}
