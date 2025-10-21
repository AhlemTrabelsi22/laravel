<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title', 80);
            $table->string('slug')->unique();
            $table->text('description');
            $table->enum('type', ['sell','free','repair'])->index();
            $table->enum('condition', ['like_new','good','fair','poor','for_parts'])->nullable()->index();
            $table->decimal('price', 10, 3)->nullable(); // TND with 3 decimal places; null for free/repair types
            $table->enum('status', ['active','reserved','completed','hidden','canceled'])
                ->default('active')->index();
            $table->string('city', 60)->index();
            $table->string('cover_image')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for common filter combinations
            $table->index(['type','status','city']);
            $table->index(['category_id','status','type']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('listings');
    }
};
