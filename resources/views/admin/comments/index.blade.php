@extends('admin.layouts.app')

@section('title', 'Comments for Listing #' . $listing->id)
@section('page', 'listings')

@section('content')
<div class="p-4 md:p-6">
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
    
    {{-- Header --}}
    <div class="flex flex-col gap-3 px-4 pt-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 border-b border-gray-100 pb-4">
      <div>
        <div class="flex items-center gap-2 mb-2">
          <a href="{{ route('admin.listings.index') }}" class="text-gray-500 hover:text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
          </a>
          <h3 class="text-lg font-semibold text-gray-800">Comments</h3>
        </div>
        <p class="text-sm text-gray-600">
          For: <span class="font-medium">{{ $listing->title }}</span>
        </p>
        <p class="text-sm text-gray-500">
          Showing {{ $comments->firstItem() ?? 0 }}–{{ $comments->lastItem() ?? 0 }} of {{ $comments->total() }} comments
        </p>
      </div>

      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="showFilters = !showFilters"
          class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50">
          <svg class="stroke-current fill-white" width="20" height="20" viewBox="0 0 20 20">
            <path d="M2.29 5.904h15.417M17.708 14.096H2.291M12.083 3.333a2.571 2.571 0 110 5.142 2.571 2.571 0 010-5.142zM7.917 11.525a2.571 2.571 0 100 5.142 2.571 2.571 0 000-5.142z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Filters
        </button>

        <a href="{{ route('admin.listings.comments.create', $listing) }}"
           class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600">
          <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M10 4.167v11.666M4.167 10h11.666" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
          </svg>
          New Comment
        </a>
      </div>
    </div>

    {{-- Filters --}}
    <div x-show="showFilters" x-transition class="border-t border-gray-100 px-4 pb-4 pt-3 sm:px-6">
      <form method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-12 md:items-center">
        {{-- Search --}}
        <div class="md:col-span-8">
          <div class="relative">
            <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search comments..."
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pr-20 pl-10 text-sm text-gray-800 placeholder:text-gray-400 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden" />
            @if(request('q'))
              <button type="button"
                      onclick="this.previousElementSibling.value=''; this.form.submit();"
                      class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-xs text-gray-600 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Clear
              </button>
            @endif
          </div>
        </div>

        {{-- User Filter --}}
        <div class="md:col-span-4">
          <select name="user_id"
                  onchange="this.form.submit()"
                  class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden">
            <option value="">All Users</option>
            @foreach($users as $u)
              <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
            @endforeach
          </select>
        </div>
      </form>
    </div>

    {{-- Table --}}
    @if($comments->isNotEmpty())
      <div class="overflow-x-auto" style="min-height: 400px;">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-gray-100 bg-gray-50 text-xs font-medium uppercase text-gray-600">
            <tr>
              <th class="px-4 py-3 sm:px-6">ID</th>
              <th class="px-4 py-3 sm:px-6">User</th>
              <th class="px-4 py-3 sm:px-6">Comment</th>
              <th class="px-4 py-3 sm:px-6">Date</th>
              <th class="px-4 py-3 sm:px-6 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($comments as $comment)
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 sm:px-6 text-gray-700 font-mono text-xs">#{{ $comment->id }}</td>
                <td class="px-4 py-3 sm:px-6">
                  <div class="flex items-center gap-2">
                    <div class="h-8 w-8 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-medium text-xs">
                      {{ substr($comment->user->name, 0, 2) }}
                    </div>
                    <span class="font-medium text-gray-800">{{ $comment->user->name }}</span>
                  </div>
                </td>
                <td class="px-4 py-3 sm:px-6 max-w-md">
                  <p class="text-gray-700 line-clamp-2">{{ $comment->body }}</p>
                </td>
                <td class="px-4 py-3 sm:px-6 text-gray-600 text-xs">
                  {{ $comment->created_at->format('M d, Y') }}
                  <br>
                  <span class="text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                </td>
                <td class="px-4 py-3 sm:px-6 text-right relative">
                  <div x-data="{ open:false }" class="relative inline-flex">
                    <a href="{{ route('admin.listings.comments.edit', [$listing, $comment]) }}"
                       class="hidden md:inline-flex items-center rounded-lg bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-blue-700">
                      Edit
                    </a>

                    <form action="{{ route('admin.listings.comments.destroy', [$listing, $comment]) }}" method="POST" class="hidden md:inline ml-1"
                          onsubmit="return confirm('Delete this comment?')">
                      @csrf @method('DELETE')
                      <button class="rounded-lg bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-red-700">
                        Delete
                      </button>
                    </form>

                    {{-- Mobile Menu --}}
                    <button @click="open=!open" class="md:hidden rounded-lg p-2 hover:bg-gray-100">
                      <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                      </svg>
                    </button>

                    <div x-show="open" @click.away="open=false" x-transition
                         class="absolute right-0 z-50 mt-2 w-36 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg" style="text-align: left;">
                      <a href="{{ route('admin.listings.comments.edit', [$listing, $comment]) }}"
                         class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">
                        Edit
                      </a>
                      <form action="{{ route('admin.listings.comments.destroy', [$listing, $comment]) }}" method="POST"
                            onsubmit="return confirm('Delete this comment?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-rose-600 hover:bg-gray-50" style="text-align: left;">
                          Delete
                        </button>
                      </form>
                    </div>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      @if($comments->hasPages())
        <div class="px-4 py-4 sm:px-6 border-t border-gray-100">
          {{ $comments->withQueryString()->links('vendor.pagination.admin') }}
        </div>
      @endif
    @else
      {{-- Empty State --}}
      <div class="px-6 py-20 text-center" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
        <div>
          <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-500">
            <svg class="stroke-current" width="28" height="28" viewBox="0 0 24 24" fill="none">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
          </div>
          <h4 class="text-base font-semibold text-gray-900">No comments found</h4>
          <p class="mt-2 text-sm text-gray-600 max-w-sm mx-auto">This listing doesn't have any comments yet.</p>
          <div class="mt-6">
            <a href="{{ route('admin.listings.comments.create', $listing) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
              Add First Comment
            </a>
          </div>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection
