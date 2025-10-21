<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AnswerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Question $question)
    {
        $answers = $question->answers()
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('admin.answers.index', compact('question', 'answers'));
    }

    public function create(Question $question)
    {
        $currentUser = Auth::user();
        return view('admin.answers.create', compact('question', 'currentUser'));
    }

    public function store(Request $request, Question $question)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:5',
        ]);

        try {
            $answer = Answer::create([
                'question_id' => $question->id,
                'user_id' => Auth::id(), // Use current authenticated user
                'body' => $validated['body'],
                'is_best' => false,
                'likes_count' => 0,
            ]);

            // Refresh the answers_count
            $question->update(['answers_count' => $question->answers()->count()]);

            return redirect()
                ->route('admin.questions.answers.index', $question)
                ->with('success', 'Answer created successfully!');
        } catch (\Exception $e) {
            Log::error('Answer create failed: ' . $e->getMessage(), [
                'question_id' => $question->id,
                'user_id' => Auth::id()
            ]);

            return back()
                ->withErrors(['general' => 'Failed to create answer. Please try again.'])
                ->withInput();
        }
    }

    public function edit(Question $question, Answer $answer)
    {
        // Validate answer belongs to question
        if ($answer->question_id !== $question->id) {
            abort(404, 'Answer not found for this question.');
        }

        $answerUser = $answer->user; // Fetch the original user for display
        return view('admin.answers.edit', compact('question', 'answer', 'answerUser'));
    }

    public function update(Request $request, Question $question, Answer $answer)
    {
        // Validate answer belongs to question
        if ($answer->question_id !== $question->id) {
            return back()->withErrors(['general' => 'Answer does not belong to this question.']);
        }

        $validated = $request->validate([
            'body' => 'required|string|min:5',
        ]);

        try {
            $answer->update([
                'body' => $validated['body'],
            ]);

            return redirect()
                ->route('admin.questions.answers.index', $question)
                ->with('success', 'Answer updated successfully!');
        } catch (\Exception $e) {
            Log::error('Answer update failed: ' . $e->getMessage(), [
                'question_id' => $question->id,
                'answer_id' => $answer->id
            ]);

            return back()
                ->withErrors(['general' => 'Failed to update answer. Please try again.'])
                ->withInput();
        }
    }

    public function destroy(Question $question, Answer $answer)
    {
        // Validate answer belongs to question
        if ($answer->question_id !== $question->id) {
            return back()->withErrors(['general' => 'Answer does not belong to this question.']);
        }

        // Check if this is the best answer
        $wasBestAnswer = $answer->is_best;

        try {
            // If deleting the best answer, unmark the question as resolved
            if ($wasBestAnswer) {
                $question->update([
                    'best_answer_id' => null,
                    'is_resolved' => false,
                ]);
            }

            $answer->delete();

            // Refresh the answers_count
            $question->update(['answers_count' => $question->answers()->count()]);

            $message = $wasBestAnswer 
                ? 'Best answer deleted and question marked as unresolved!' 
                : 'Answer deleted successfully!';

            return redirect()
                ->route('admin.questions.answers.index', $question)
                ->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Answer delete failed: ' . $e->getMessage(), [
                'question_id' => $question->id,
                'answer_id' => $answer->id
            ]);

            return back()->withErrors(['general' => 'Failed to delete answer. Please try again.']);
        }
    }

    public function markAsBest(Question $question, Answer $answer)
    {
        // Validate answer belongs to question
        if ($answer->question_id !== $question->id) {
            return back()->withErrors(['general' => 'Answer does not belong to this question.']);
        }

        // Check if already the best answer
        if ($question->is_resolved && $question->best_answer_id === $answer->id) {
            return back()->with('info', 'This answer is already marked as the best answer.');
        }

        try {
            // If there was a previous best answer, unmark it
            if ($question->bestAnswer && $question->bestAnswer->id !== $answer->id) {
                $question->bestAnswer->update(['is_best' => false]);
            }

            // Mark new best answer
            $question->update([
                'best_answer_id' => $answer->id,
                'is_resolved' => true,
            ]);
            
            $answer->update(['is_best' => true]);

            return back()->with('success', 'Answer marked as best successfully!');
        } catch (\Exception $e) {
            Log::error('Mark as best failed: ' . $e->getMessage(), [
                'question_id' => $question->id,
                'answer_id' => $answer->id
            ]);

            return back()->withErrors(['general' => 'Failed to mark answer as best. Please try again.']);
        }
    }
}