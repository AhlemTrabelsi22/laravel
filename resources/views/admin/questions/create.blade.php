{{-- admin/questions/create.blade.php --}}
@extends('admin.layouts.app')

@section('title','New Question')
@section('page','questions')

@section('content')
<div class="p-4 md:p-6 mx-auto max-w-4xl">
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="px-6 py-5 border-b border-gray-200">
      <h3 class="text-xl font-semibold text-gray-900">Create Question</h3>
      <p class="mt-1 text-sm text-gray-600">Ask a new question in the forum</p>
    </div>

    <form method="POST" action="{{ route('admin.questions.store') }}" class="p-6">
      @csrf
      @include('admin.questions._form', ['question' => null, 'currentUser' => $currentUser, 'categories' => $categories])
    </form>
  </div>
</div>
@endsection
