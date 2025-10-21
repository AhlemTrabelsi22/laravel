@extends('admin.layouts.app')

@section('title', 'Edit Comment')
@section('page', 'listings')

@section('content')
<div class="p-4 md:p-6 mx-auto max-w-4xl">
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="px-6 py-5 border-b border-gray-200">
      <div class="flex items-center gap-2 mb-2">
        <a href="{{ route('admin.listings.comments.index', $listing) }}" class="text-gray-500 hover:text-gray-700">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
          </svg>
        </a>
        <h3 class="text-xl font-semibold text-gray-900">Edit Comment</h3>
      </div>
      <p class="mt-1 text-sm text-gray-600">#{{ $comment->id }} on: <span class="font-medium">{{ $listing->title }}</span></p>
    </div>

    <form method="POST" action="{{ route('admin.listings.comments.update', [$listing, $comment]) }}" class="p-6">
      @csrf @method('PATCH')
      @include('admin.comments._form')
    </form>
  </div>
</div>
@endsection
