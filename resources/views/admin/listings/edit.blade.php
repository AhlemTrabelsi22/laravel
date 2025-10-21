@extends('admin.layouts.app')

@section('title','Edit Listing')
@section('page','listings')

@section('content')
<div class="p-4 md:p-6 mx-auto max-w-4xl">
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="px-6 py-5 border-b border-gray-200">
      <h3 class="text-xl font-semibold text-gray-900">Edit Listing</h3>
      <p class="mt-1 text-sm text-gray-600">#{{ $listing->id }} — {{ $listing->slug ?? $listing->title }}</p>
    </div>

    <form method="POST" action="{{ route('admin.listings.update', $listing) }}" enctype="multipart/form-data" class="p-6">
      @csrf @method('PATCH')
      @include('admin.listings._form', ['listing' => $listing])
    </form>
  </div>
</div>
@endsection
