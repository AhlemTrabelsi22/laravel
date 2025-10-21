<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::with(['user', 'answers.user', 'bestAnswer'])->withCount('answers')->latest();
        
        // Category filter
        if ($request->category) {
            $query->where('category', $request->category);
        }
        
        // Resolved filter
        if ($request->has('resolved')) {
            $query->where('is_resolved', $request->resolved === 'true');
        }
        
        // My Questions filter
        if ($request->filter === 'my_questions' && Auth::check()) {
            $query->where('user_id', Auth::id());
        }
        
        $questions = $query->paginate(10);

        // Pass open modal ID if redirected from show
        $openQuestionId = $request->input('q');

        return view('front.questions.index', compact('questions', 'openQuestionId'));
    }

    public function create()
    {
        // This method is not used for modal (form is partial), but keep route for potential fallback
        abort(404); // Or return view if needed
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|string', // Expect JSON string from hidden field
        ]);

        // Decode tags from JSON string
        $tagsInput = $request->tags;
        $tags = $tagsInput ? json_decode($tagsInput, true) : [];
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($tags)) {
            return back()->withErrors(['tags' => 'Invalid tags format.'])->withInput();
        }
        if (count($tags) > 10) {
            return back()->withErrors(['tags' => 'Maximum 10 tags allowed.'])->withInput();
        }
        foreach ($tags as $tag) {
            if (strlen($tag) > 50) {
                return back()->withErrors(['tags' => 'Each tag must be 50 characters or less.'])->withInput();
            }
        }

        Auth::user()->questions()->create([
            'title' => $request->title,
            'body' => $request->body,
            'category' => $request->category,
            'tags' => $tags, // Model casts to JSON
            'views_count' => 0,
            'is_resolved' => false,
        ]);

        return redirect()->route('front.questions.index')->with('success', 'Question posted successfully!');
    }

    public function show(Question $question)
    {
        $question->increment('views_count');
        $question->load(['user', 'answers.user', 'bestAnswer']);

        return redirect()->route('front.questions.index', ['q' => $question->id])
            ->with('open_modal', true); // Use session flash for JS trigger if needed
    }

    public function edit(Question $question)
    {
        if ($question->user_id !== Auth::id()) {
            abort(403);
        }
        // Return partial for modal (no full page)
        return view('front.questions.edit-form', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        if ($question->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|string',
        ]);

        $tagsInput = $request->tags;
        $tags = $tagsInput ? json_decode($tagsInput, true) : $question->tags;
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($tags)) {
            return back()->withErrors(['tags' => 'Invalid tags format.'])->withInput();
        }
        if (count($tags) > 10) {
            return back()->withErrors(['tags' => 'Maximum 10 tags allowed.'])->withInput();
        }

        $question->update([
            'title' => $request->title,
            'body' => $request->body,
            'category' => $request->category,
            'tags' => $tags,
        ]);

        return redirect()->route('front.questions.index')->with('success', 'Question updated successfully!');
    }

    public function destroy(Question $question)
    {
        if ($question->user_id !== Auth::id()) {
            abort(403);
        }
        $question->delete();
        return redirect()->route('front.questions.index')->with('success', 'Question deleted successfully!');
    }

    public function resolve(Question $question, Answer $answer)
    {
        if ($question->user_id !== Auth::id() || $question->is_resolved || $answer->question_id !== $question->id) {
            abort(403);
        }

        $question->update([
            'best_answer_id' => $answer->id,
            'is_resolved' => true,
        ]);
        $answer->update(['is_best' => true]);

        return back()->with('success', 'Best answer selected! Thanks for resolving.');
    }
    
    public function incrementView(Question $question)
    {
        $question->increment('views_count');
        return response()->json(['success' => true]);
    }
}