@extends('admin.layouts.app')

@section('title','Edit Category')
@section('page','categories')

@section('content')
<div class="p-4 md:p-6 mx-auto max-w-4xl">
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="px-6 py-5 border-b border-gray-200">
      <h3 class="text-xl font-semibold text-gray-900">Edit Category</h3>
      <p class="mt-1 text-sm text-gray-600">#{{ $category->id }} — {{ $category->slug }}</p>
    </div>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="p-6">
      @csrf @method('PATCH')
      @include('admin.categories._form', ['category' => $category])
    </form>
  </div>
</div>
@endsection
