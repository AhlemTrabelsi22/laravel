<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update existing 'fair' and 'for_parts' values to new values
        DB::table('listings')->where('condition', 'fair')->update(['condition' => 'good']);
        DB::table('listings')->where('condition', 'for_parts')->update(['condition' => 'poor']);
        
        // Now alter the enum column to only include the 3 new values
        // Note: In MySQL, you can't directly modify enum, so we need to use raw SQL
        DB::statement("ALTER TABLE listings MODIFY COLUMN `condition` ENUM('like_new','good','poor') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore the original 5-value enum
        DB::statement("ALTER TABLE listings MODIFY COLUMN `condition` ENUM('like_new','good','fair','poor','for_parts') NULL");
    }
};
