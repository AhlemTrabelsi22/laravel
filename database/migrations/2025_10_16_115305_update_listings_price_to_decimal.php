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
        // First, update existing price values from millimes to TND (divide by 1000)
        DB::statement('UPDATE listings SET price = price / 1000 WHERE price IS NOT NULL');
        
        // Then change the column type from integer to decimal
        Schema::table('listings', function (Blueprint $table) {
            $table->decimal('price', 10, 3)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Convert back from TND to millimes (multiply by 1000)
        DB::statement('UPDATE listings SET price = price * 1000 WHERE price IS NOT NULL');
        
        // Change back to integer
        Schema::table('listings', function (Blueprint $table) {
            $table->unsignedInteger('price')->nullable()->change();
        });
    }
};
