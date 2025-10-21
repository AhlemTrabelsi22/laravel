<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use App\Mail\NewAnswerNotification;
use App\Mail\AnswerLikeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AnswerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('not.admin');
    }

    /**
     * Store a new answer in the modal.
     */
    public function store(Request $request, Question $question)
    {
        $request->validate(['body' => 'required|string|min:5']);

        $answer = $question->answers()->create([
            'user_id' => Auth::id(),
            'body' => $request->body,
            'is_best' => false,
            'likes_count' => 0,
        ]);

        // Load relationships to ensure user data is available
        $question->load('user');
        $answer->load('user');

        // Sync answers count on question
        $question->increment('answers_count');

        // Send email notification to question owner (if not the same user and email exists)
        if ($question->user_id !== Auth::id() && $question->user->email) {
            try {
                Mail::to($question->user->email)->send(new NewAnswerNotification($question, $answer));
                Log::info('New answer notification sent to: ' . $question->user->email);
            } catch (\Exception $e) {
                Log::error('Failed to send new answer notification: ' . $e->getMessage());
            }
        } else {
            Log::info('New answer notification skipped: same user or no email for question ID ' . $question->id);
        }

        return redirect()->route('front.questions.index', ['q' => $question->id])
            ->with('success', 'Answer posted successfully!');
    }

    /**
     * Show edit form (partial for modal).
     */
    public function edit(Answer $answer)
    {
        if ($answer->user_id !== Auth::id()) {
            abort(403);
        }
        return view('front.answers.edit-form', compact('answer'));
    }

    /**
     * Update the answer.
     */
    public function update(Request $request, Answer $answer)
    {
        if ($answer->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate(['body' => 'required|string|min:5']);
        $answer->update(['body' => $request->body]);

        return redirect()->route('front.questions.index', ['q' => $answer->question_id])
            ->with('success', 'Answer updated successfully!');
    }

    /**
     * Delete the answer (soft delete).
     */
    public function destroy(Answer $answer)
    {
        if ($answer->user_id !== Auth::id()) {
            abort(403);
        }

        $questionId = $answer->question_id;
        $answer->delete(); // Soft delete
        Question::where('id', $questionId)->decrement('answers_count'); // Sync count

        return redirect()->route('front.questions.index', ['q' => $questionId])
            ->with('success', 'Answer deleted successfully!');
    }

    /**
     * Like the answer (simple increment based on your model).
     * Note: No user-specific toggle (assumes anonymous likes). Add pivot later for uniqueness.
     */
    public function like(Answer $answer)
    {
        $answer->increment('likes_count');

        // Load relationships to ensure user data is available
        $answer->load('user');

        // Send email notification to answer owner (if email exists)
        if ($answer->user->email) {
            try {
                Mail::to($answer->user->email)->send(new AnswerLikeNotification($answer));
                Log::info('Answer like notification sent to: ' . $answer->user->email);
            } catch (\Exception $e) {
                Log::error('Failed to send answer like notification: ' . $e->getMessage());
            }
        } else {
            Log::info('Answer like notification skipped: no email for answer ID ' . $answer->id);
        }

        return back()->with('success', 'Liked!');
    }
}