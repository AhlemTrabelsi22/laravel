<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * USERS TABLE MUST ALREADY EXIST
         * (from Laravel's default user migration)
         */

        // Create Questions table first
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // author
            $table->string('title');
            $table->text('body');
            $table->string('category')->nullable();
            $table->json('tags')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('answers_count')->default(0);
            $table->boolean('is_resolved')->default(false);
            $table->unsignedBigInteger('best_answer_id')->nullable(); // added after answers
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'created_at']);
        });

        // Create Answers table
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // who answered
            $table->text('body');
            $table->boolean('is_best')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        // Add foreign key for best_answer_id AFTER answers exist
        Schema::table('questions', function (Blueprint $table) {
            $table->foreign('best_answer_id')
                  ->references('id')
                  ->on('answers')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        // Drop foreign key first to avoid dependency issues
        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['best_answer_id']);
        });

        Schema::dropIfExists('answers');
        Schema::dropIfExists('questions');
    }
};
