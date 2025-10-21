{{-- admin/answers/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title','Edit Answer')
@section('page','questions')

@section('content')
<div class="p-4 md:p-6 mx-auto max-w-4xl">
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="px-6 py-5 border-b border-gray-200">
      <h3 class="text-xl font-semibold text-gray-900">Edit Answer</h3>
      <p class="mt-1 text-sm text-gray-600">For Question: {{ $question->title }}</p>
    </div>

    <form method="POST" action="{{ route('admin.questions.answers.update', [$question, $answer]) }}" class="p-6">
      @csrf @method('PATCH')
      @include('admin.answers._form', ['answer' => $answer, 'answerUser' => $answerUser])
    </form>
  </div>
</div>
@endsection
