<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Answer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class QuestionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = Question::with(['user', 'bestAnswer', 'answers.user'])
            ->withCount('answers')
            ->withSum('answers', 'likes_count')
            ->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('resolved')) {
            $query->where('is_resolved', $request->resolved === 'true');
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        $questions = $query->paginate(10)->withQueryString();

        // Basic Statistics
        $totalQuestionsToday = Question::whereDate('created_at', Carbon::today())->count();
        $totalQuestionsLastWeek = Question::where('created_at', '>=', Carbon::now()->subWeek())->count();
        $totalResolvedQuestions = Question::where('is_resolved', true)->count();
        $totalQuestionsAnswered = Question::where('answers_count', '>', 0)->count();

        // Enhancement: Total Views and Top Viewed Questions
        $totalViews = Question::sum('views_count');
        $topViewedQuestions = Question::with('user')
            ->select('id', 'title', 'views_count', 'user_id')
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        // Chart Data: Questions per day (last 7 days)
        $startDate = Carbon::now()->subDays(6);
        $dailyData = Question::select(DB::raw('DATE(created_at) as date'), DB::raw('count(id) as count'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get(['date', 'count'])
            ->pluck('count', 'date');

        $chartLabels = [];
        $chartData = [];
        $currentDate = $startDate->copy();
        while ($currentDate->lte(Carbon::now())) {
            $dateStr = $currentDate->format('M d');
            $chartLabels[] = $dateStr;
            $chartData[] = $dailyData->get($currentDate->format('Y-m-d'), 0);
            $currentDate->addDay();
        }

        // Chart Data: Questions by category (pie)
        $categoryData = Question::select('category', DB::raw('count(*) as count'))
            ->whereNotNull('category')
            ->groupBy('category')
            ->get()
            ->keyBy('category');
        
        $categoryLabels = ['Recycling', 'Composting', 'Energy'];
        $categoryValues = [];
        foreach ($categoryLabels as $cat) {
            $categoryValues[] = $categoryData->get($cat, (object)['count' => 0])->count;
        }

        // Enhancement: Chart Data for Top 5 Viewed Questions (bar)
        $topViewedLabels = $topViewedQuestions->pluck('title')->map(fn($title) => Str::limit($title, 20))->toArray();
        $topViewedValues = $topViewedQuestions->pluck('views_count')->toArray();

        // Chart Data: Resolved vs Unresolved (bar)
        $resolvedCount = Question::where('is_resolved', true)->count();
        $unresolvedCount = Question::where('is_resolved', false)->count();
        $resolvedLabels = ['Resolved', 'Unresolved'];
        $resolvedValues = [$resolvedCount, $unresolvedCount];

        // Total likes across all answers
        $totalLikes = Answer::sum('likes_count');

        // Metrics for dashboard cards (enhanced with Total Views)
        $metrics = [
            [
                'title' => 'Questions Today',
                'value' => $totalQuestionsToday,
                'icon' => 'heroicon-m-question-mark-circle',
                'change' => null,
            ],
            [
                'title' => 'Questions Last Week',
                'value' => $totalQuestionsLastWeek,
                'icon' => 'heroicon-m-calendar',
                'change' => null,
            ],
            [
                'title' => 'Resolved Questions',
                'value' => $totalResolvedQuestions,
                'icon' => 'heroicon-m-check-circle',
                'change' => null,
            ],
            [
                'title' => 'Answered Questions',
                'value' => $totalQuestionsAnswered,
                'icon' => 'heroicon-m-chat-bubble-left-right',
                'change' => null,
            ],
            [
                'title' => 'Total Views',
                'value' => number_format($totalViews),
                'icon' => 'heroicon-m-eye',
                'change' => null,
            ],
        ];

        return view('admin.questions.index', compact(
            'questions',
            'totalQuestionsToday',
            'totalQuestionsLastWeek',
            'totalResolvedQuestions',
            'totalQuestionsAnswered',
            'totalViews',
            'topViewedQuestions',
            'chartLabels',
            'chartData',
            'categoryLabels',
            'categoryValues',
            'resolvedLabels',
            'resolvedValues',
            'totalLikes',
            'topViewedLabels',
            'topViewedValues',
            'metrics'
        ));
    }

    public function create()
    {
        $categories = ['Recycling', 'Composting', 'Energy'];
        $currentUser = Auth::user();
        return view('admin.questions.create', compact('currentUser', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
            'category' => 'nullable|string|max:100|in:Recycling,Composting,Energy',
            'tags' => 'nullable|string',
        ]);

        // Process tags
        $tags = [];
        if ($request->filled('tags')) {
            $tags = array_filter(array_map('trim', explode(',', $request->tags)));
            if (count($tags) > 10) {
                return back()->withErrors(['tags' => 'Maximum 10 tags allowed.'])->withInput();
            }
        }

        try {
            Question::create([
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'body' => $validated['body'],
                'category' => $validated['category'] ?? null,
                'tags' => $tags,
                'views_count' => 0,
                'is_resolved' => false,
            ]);

            return redirect()
                ->route('admin.questions.index')
                ->with('success', 'Question created successfully!');
        } catch (\Exception $e) {
            Log::error('Question create failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'title' => $validated['title']
            ]);
            
            return back()
                ->withErrors(['general' => 'Failed to create question. Please try again.'])
                ->withInput();
        }
    }

    public function edit(Question $question)
    {
        $categories = ['Recycling', 'Composting', 'Energy'];
        $questionUser = $question->user;
        return view('admin.questions.edit', compact('question', 'questionUser', 'categories'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
            'category' => 'nullable|string|max:100|in:Recycling,Composting,Energy',
            'tags' => 'nullable|string',
        ]);

        // Process tags
        $tags = $question->tags ?? [];
        if ($request->filled('tags')) {
            $tags = array_filter(array_map('trim', explode(',', $request->tags)));
            if (count($tags) > 10) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'Maximum 10 tags allowed.'], 422);
                }
                return back()->withErrors(['tags' => 'Maximum 10 tags allowed.'])->withInput();
            }
        }

        try {
            $question->update([
                'title' => $validated['title'],
                'body' => $validated['body'],
                'category' => $validated['category'] ?? null,
                'tags' => $tags,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Question updated successfully!'
                ]);
            }

            return redirect()
                ->route('admin.questions.index')
                ->with('success', 'Question updated successfully!');
        } catch (\Exception $e) {
            Log::error('Question update failed: ' . $e->getMessage(), [
                'question_id' => $question->id
            ]);

            if ($request->expectsJson()) {
                return response()->json(['error' => 'Failed to update question.'], 500);
            }

            return back()
                ->withErrors(['general' => 'Failed to update question. Please try again.'])
                ->withInput();
        }
    }

    public function destroy(Question $question)
    {
        try {
            $question->delete();

            return redirect()
                ->route('admin.questions.index')
                ->with('success', 'Question deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Question delete failed: ' . $e->getMessage(), [
                'question_id' => $question->id
            ]);

            return back()->withErrors(['general' => 'Failed to delete question. Please try again.']);
        }
    }

    public function resolve(Question $question, Answer $answer)
    {
        // Validate answer belongs to question
        if ($answer->question_id !== $question->id) {
            return back()->withErrors(['general' => 'Answer does not belong to this question.']);
        }

        // Check if already resolved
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

            return redirect()
                ->route('admin.questions.answers.index', $question)
                ->with('success', 'Best answer selected successfully!');
        } catch (\Exception $e) {
            Log::error('Resolve question failed: ' . $e->getMessage(), [
                'question_id' => $question->id,
                'answer_id' => $answer->id
            ]);

            return back()->withErrors(['general' => 'Failed to mark answer as best. Please try again.']);
        }
    }

    public function unresolve(Question $question)
    {
        // Check if question is resolved
        if (!$question->is_resolved) {
            return back()->with('info', 'Question is not resolved.');
        }

        try {
            // Unmark the best answer
            if ($question->bestAnswer) {
                $question->bestAnswer->update(['is_best' => false]);
            }

            // Update question
            $question->update([
                'best_answer_id' => null,
                'is_resolved' => false,
            ]);

            return redirect()
                ->route('admin.questions.index')
                ->with('success', 'Question marked as unresolved!');
        } catch (\Exception $e) {
            Log::error('Unresolve question failed: ' . $e->getMessage(), [
                'question_id' => $question->id
            ]);

            return back()->withErrors(['general' => 'Failed to unresolve question. Please try again.']);
        }
    }
}