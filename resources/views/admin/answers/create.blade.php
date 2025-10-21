{{-- admin/answers/create.blade.php --}}
@extends('admin.layouts.app')

@section('title','New Answer for Question #' . $question->id)
@section('page','questions')

@section('content')
<div class="p-4 md:p-6 mx-auto max-w-4xl">
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="px-6 py-5 border-b border-gray-200">
      <h3 class="text-xl font-semibold text-gray-900">Create Answer</h3>
      <p class="mt-1 text-sm text-gray-600">Provide an answer to help solve this question</p>
    </div>

    {{-- Question Preview --}}
    <div class="px-6 py-5 bg-gray-50 border-b border-gray-200">
      <div class="flex items-center justify-between mb-4">
        <h4 class="text-sm font-semibold text-gray-900">Question Preview</h4>
        <a href="{{ route('admin.questions.edit', $question) }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">
          Edit Question
        </a>
      </div>
      <div class="bg-white rounded-lg p-5 border border-gray-200">
        <div class="flex items-start space-x-3 mb-3">
          <div class="flex-shrink-0">
            <div class="h-8 w-8 rounded-full bg-brand-100 flex items-center justify-center">
              <svg class="h-4 w-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
          <div class="min-w-0 flex-1">
            <h5 class="text-sm font-semibold text-gray-900 truncate">{{ $question->title }}</h5>
            <p class="text-xs text-gray-500 mt-1">{{ optional($question->user)->name ?? 'Unknown User' }} • {{ $question->created_at->format('M d, Y') }}</p>
          </div>
        </div>
        <p class="text-sm text-gray-700 mb-4 leading-relaxed">{{ $question->body }}</p>
        @if($question->tags && count($question->tags) > 0)
        <div class="flex flex-wrap gap-1 mb-3">
          @foreach($question->tags as $tag)
            <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">
              #{{ $tag }}
            </span>
          @endforeach
        </div>
        @endif
        <div class="flex items-center justify-between text-xs text-gray-500">
          <span>Category: <span class="font-medium text-gray-900">{{ $question->category ?? 'General' }}</span></span>
          <div class="flex items-center space-x-4">
            <span>{{ $question->answers_count }} {{ Str::plural('answer', $question->answers_count) }}</span>
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $question->is_resolved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
              {{ $question->is_resolved ? 'Resolved' : 'Open' }}
            </span>
          </div>
        </div>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.questions.answers.store', $question) }}" class="p-6">
      @csrf
      @include('admin.answers._form', ['answer' => null, 'currentUser' => $currentUser])
    </form>
  </div>
</div>
@endsection
