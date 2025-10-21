<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Database\Seeder;

class ForumSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->newLine();
        $this->command->info('🗨️  Forum Seeding');
        $this->command->line('   ───────────────────────────────────────');

        // Get or create regular users for forum participation
        $users = User::where('role', 'user')->get();
        
        if ($users->isEmpty()) {
            $users = User::factory(5)->create(['role' => 'user']);
        }

        // Ensure we have at least 5 users for variety
        if ($users->count() < 5) {
            $additionalUsers = 5 - $users->count();
            $newUsers = User::factory($additionalUsers)->create(['role' => 'user']);
            $users = $users->merge($newUsers);
        }

        // Create questions silently
        $questions = collect();

        // Create 10 general questions
        for ($i = 0; $i < 10; $i++) {
            $questions->push(Question::factory()->create([
                'user_id' => $users->random()->id,
            ]));
        }

        // Create 5 recycling-related questions
        for ($i = 0; $i < 5; $i++) {
            $questions->push(Question::factory()->recycling()->create([
                'user_id' => $users->random()->id,
            ]));
        }

        // Create 5 upcycling-related questions
        for ($i = 0; $i < 5; $i++) {
            $questions->push(Question::factory()->upcycling()->create([
                'user_id' => $users->random()->id,
            ]));
        }

        // Create 5 popular questions
        for ($i = 0; $i < 5; $i++) {
            $questions->push(Question::factory()->popular()->create([
                'user_id' => $users->random()->id,
            ]));
        }

        // Now create answers for each question
        $totalAnswers = 0;

        foreach ($questions as $index => $question) {
            // Randomly decide how many answers (0-5 per question)
            $answersCount = rand(0, 5);
            
            if ($answersCount > 0) {
                $answers = collect();
                
                for ($i = 0; $i < $answersCount; $i++) {
                    // Ensure the answerer is different from the question author
                    $availableUsers = $users->filter(fn($user) => $user->id !== $question->user_id);
                    
                    if ($availableUsers->isEmpty()) {
                        $availableUsers = $users;
                    }

                    $answer = Answer::factory()->create([
                        'question_id' => $question->id,
                        'user_id' => $availableUsers->random()->id,
                    ]);
                    
                    $answers->push($answer);
                    $totalAnswers++;
                }

                // Update answers_count
                $question->update(['answers_count' => $answersCount]);

                // 40% chance to mark one answer as best and mark question as resolved
                if ($answersCount >= 2 && rand(1, 100) <= 40) {
                    $bestAnswer = $answers->random();
                    $bestAnswer->update(['is_best' => true]);
                    
                    $question->update([
                        'best_answer_id' => $bestAnswer->id,
                        'is_resolved' => true,
                    ]);
                }
            }
        }

        // Statistics
        $resolvedCount = Question::where('is_resolved', true)->count();
        $questionsWithAnswers = Question::where('answers_count', '>', 0)->count();

        $this->command->info("   ✓ Questions: {$questions->count()} ({$resolvedCount} resolved)");
        $this->command->info("   ✓ Answers: {$totalAnswers}");
        $this->command->info("   ✓ Engagement: {$questionsWithAnswers} questions with answers");

    }
}
