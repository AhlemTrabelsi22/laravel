<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Gemini\Laravel\Facades\Gemini;  // Laravel facade for easy access
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AIController extends Controller
{
    /**
     * 1. Question Summarizer
     */
    public function summarize(Question $question)
    {
        try {
            $cacheKey = "gemini_summary_{$question->id}";
            $summary = Cache::remember($cacheKey, now()->addHours(24), function () use ($question) {
                $prompt = "You are a helpful summarizer for eco-friendly Q&A forums. Be concise and engaging. Summarize this question in 100 words or less, keeping key details about waste-to-product topics: " . $question->body;

                $result = Gemini::generativeModel('gemini-2.0-flash')  // Updated to newer free tier model
                    ->generateContent($prompt);

                return $result->text() ?? 'Summary unavailable.';
            });

            return response()->json(['summary' => $summary]);
        } catch (\Exception $e) {
            Log::error('Gemini Summarize Error: ' . $e->getMessage());
            return response()->json(['error' => 'AI service temporarily unavailable.'], 500);
        }
    }

    /**
     * 2. Auto Answer
     */
    public function autoAnswer(Question $question)
    {
        try {
            $cacheKey = "gemini_autoanswer_{$question->id}";
            $answer = Cache::remember($cacheKey, now()->addHours(24), function () use ($question) {
                $prompt = "You are an expert in circular economy, recycling, and sustainable waste management. Give practical, eco-friendly advice. Provide a helpful, concise answer (200 words max) to this question on waste-to-product solutions: " . $question->title . "\n\nBody: " . $question->body;

                $result = Gemini::generativeModel('gemini-2.0-flash')  // Updated to newer free tier model
                    ->generateContent($prompt);

                return $result->text() ?? 'Suggestion unavailable.';
            });

            return response()->json(['answer' => $answer]);
        } catch (\Exception $e) {
            Log::error('Gemini Auto-Answer Error: ' . $e->getMessage());
            return response()->json(['error' => 'AI service temporarily unavailable.'], 500);
        }
    }
}