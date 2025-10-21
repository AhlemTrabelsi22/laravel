{{-- admin/questions/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title','Edit Question')
@section('page','questions')

@section('content')
<div class="p-4 md:p-6 mx-auto max-w-4xl">
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="px-6 py-5 border-b border-gray-200">
      <h3 class="text-xl font-semibold text-gray-900">Edit Question</h3>
      <p class="mt-1 text-sm text-gray-600">#{{ $question->id }} — {{ $question->title }}</p>
    </div>

    <form method="POST" action="{{ route('admin.questions.update', $question) }}" class="p-6">
      @csrf @method('PATCH')
      @include('admin.questions._form', ['question' => $question, 'questionUser' => $questionUser, 'categories' => $categories])
    </form>
  </div>
</div>
@endsection
