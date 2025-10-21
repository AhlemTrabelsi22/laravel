@extends('admin.layouts.app')

@section('title','Listings')
@section('page','listings')

@section('content')
<div
  x-data="{ showFilters: {{ request()->hasAny(['q','status','type','category_id']) ? 'true' : 'false' }} }"
  class="p-4 md:p-6 mx-auto max-w-(--breakpoint-2xl)"
>

  {{-- Alerts --}}
  @if(session('ok'))
    <div class="mb-4 rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-success-700">
      {{ session('ok') }}
    </div>
  @endif
  @if($errors->any())
    <div class="mb-4 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-error-700">
      {{ $errors->first() }}
    </div>
  @endif

  {{-- Card --}}
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
    {{-- Header --}}
    <div class="flex flex-col gap-3 px-4 pt-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
      <div>
        <h3 class="text-lg font-semibold text-gray-800">Listings</h3>
        <p class="text-sm text-gray-500">
          Showing {{ $listings->firstItem() ?? 0 }}–{{ $listings->lastItem() ?? 0 }} of {{ $listings->total() }} results
        </p>
      </div>

      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="showFilters = !showFilters"
          class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
          <svg class="stroke-current fill-white" width="20" height="20" viewBox="0 0 20 20">
            <path d="M2.29 5.904h15.417M17.708 14.096H2.291M12.083 3.333a2.571 2.571 0 110 5.142 2.571 2.571 0 010-5.142zM7.917 11.525a2.571 2.571 0 100 5.142 2.571 2.571 0 000-5.142z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Filters
        </button>

        <a href="{{ route('admin.listings.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
          <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M10 4.167v11.666M4.167 10h11.666" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
          </svg>
          New Listing
        </a>
      </div>
    </div>

    {{-- Filters (mirrors Categories layout) --}}
    <div x-show="showFilters" x-transition class="border-t border-gray-100 px-4 pb-4 pt-3 sm:px-6">
      <form method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-12 md:items-center">
        {{-- Search (left) --}}
        <div class="md:col-span-8">
          <div class="relative">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
              <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M14.583 14.583l-2.916-2.916m1.25-3.75a5 5 0 11-10 0 5 5 0 0110 0z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <input
              type="text"
              name="q"
              value="{{ request('q') }}"
              placeholder="Search title..."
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

        {{-- Right-aligned controls (status/type/category + actions) --}}
        <div class="md:col-span-4">
          <div class="grid grid-cols-2 gap-2">
            {{-- Status --}}
            <select name="status"
              class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden">
              <option value="">Status</option>
              @foreach(['active','reserved','completed','hidden','canceled'] as $st)
                <option value="{{ $st }}" @selected(request('status')===$st)>{{ ucfirst($st) }}</option>
              @endforeach
            </select>

            {{-- Type --}}
            <select name="type"
              class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden">
              <option value="">Type</option>
              @foreach(['sell','free','repair'] as $t)
                <option value="{{ $t }}" @selected(request('type')===$t)>
                  {{ $t === 'sell' ? 'For Sale' : ($t === 'free' ? 'Free' : 'Needs Repair') }}
                </option>
              @endforeach
            </select>

            {{-- Category (full width) --}}
            <div class="col-span-2">
              <select name="category_id"
                class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden">
                <option value="">Category</option>
                @foreach($categories as $c)
                  <option value="{{ $c->id }}" @selected((string)request('category_id')===(string)$c->id)>{{ $c->name }}</option>
                @endforeach
              </select>
            </div>

            {{-- Actions (full width) --}}
            <div class="col-span-2 flex items-center justify-start md:justify-end gap-2">
              <button class="inline-flex h-11 items-center justify-center rounded-lg bg-gray-900 px-4 text-sm font-medium text-white shadow-theme-xs hover:bg-gray-800 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                Filter
              </button>
              @if(request()->hasAny(['q','status','type','category_id']))
                <a href="{{ route('admin.listings.index') }}"
                   class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-white px-3 text-sm font-medium text-gray-700 shadow-theme-xs ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                  Reset
                </a>
              @endif
            </div>
          </div>
        </div>
      </form>
    </div>

    {{-- Table --}}
    @if($listings->count())
      <div class="overflow-x-auto border-t border-gray-100" style="min-height: 400px;">
        <table class="min-w-full">
          <thead>
            <tr class="border-b border-gray-100 bg-gray-50">
              <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Listing</p></th>
              <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Category</p></th>
              <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Type</p></th>
              <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Status</p></th>
              <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Price</p></th>
              <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">City</p></th>
              <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">User</p></th>
              <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Created</p></th>
              <th class="px-4 py-3 sm:px-6 text-right w-64 sm:w-72"><p class="font-medium text-gray-500 text-theme-xs">Actions</p></th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">
          @foreach($listings as $item)
            @php
              $statusValue = is_object($item->status) ? $item->status->value : $item->status;
              $statusBadge = match($statusValue) {
                'active'    => 'bg-success-50 text-success-600',
                'reserved'  => 'bg-warning-50 text-warning-600',
                'hidden'    => 'bg-gray-100 text-gray-700',
                'canceled'  => 'bg-error-50 text-error-600',
                'completed' => 'bg-indigo-50 text-indigo-600',
                default     => 'bg-gray-100 text-gray-700',
              };
              
              $typeValue = is_object($item->type) ? $item->type->value : $item->type;
              $typeBadge = match($typeValue) {
                'sell'   => 'bg-emerald-50 text-emerald-700',
                'free'   => 'bg-cyan-50 text-cyan-700',
                'repair' => 'bg-amber-50 text-amber-700',
                default  => 'bg-gray-100 text-gray-700',
              };
            @endphp
            <tr class="hover:bg-gray-50/60">
              {{-- Listing (thumb + title) --}}
              <td class="px-4 py-3 sm:px-6 align-middle">
                <div class="flex items-center gap-3">
                  {{-- 48×48 fixed square thumbnail with proper cover --}}
                  <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100 ring-1 ring-gray-200">
                    @if($item->cover_image)
                      <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($item->cover_image) }}"
                        alt="{{ $item->title }}"
                        class="h-full w-full object-cover"
                        loading="lazy"
                        decoding="async"
                      >
                    @else
                      <div class="flex h-full w-full items-center justify-center">
                        <svg class="stroke-current text-gray-400" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                          <path d="M4 5.5A1.5 1.5 0 015.5 4h13A1.5 1.5 0 0120 5.5v13a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 18.5v-13z" stroke="" stroke-width="1.5"/>
                          <path d="M8 14l3-3 5 6H6l2-3z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </div>
                    @endif
                  </div>
                  <div class="min-w-0 flex-1">
                    <p class="font-medium text-gray-800 text-theme-sm truncate" title="{{ $item->title }}">
                      {{ Str::limit($item->title, 40) }}
                    </p>
                    <span class="text-gray-500 text-theme-xs">#{{ $item->id }}</span>
                  </div>
                </div>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm truncate max-w-[120px]" title="{{ optional($item->category)->name ?? '—' }}">
                  {{ optional($item->category)->name ?? '—' }}
                </p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-theme-xs font-medium {{ $typeBadge }}">
                  {{ is_object($item->type) ? $item->type->label() : ucfirst($item->type) }}
                </span>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-theme-xs font-medium {{ $statusBadge }}">
                  {{ is_object($item->status) ? $item->status->label() : ucfirst($item->status) }}
                </span>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm font-medium">
                  {{ $item->price ? number_format($item->price, 3).' TND' : '—' }}
                </p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm truncate max-w-[100px]" title="{{ $item->city }}">
                  {{ $item->city }}
                </p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm truncate max-w-[120px]" title="{{ optional($item->user)->name ?? '—' }}">
                  {{ optional($item->user)->name ?? '—' }}
                </p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-500 text-theme-xs">{{ $item->created_at->format('M d, Y') }}</p>
              </td>

              {{-- Actions (identical pattern to Categories) --}}
              <td class="px-4 py-3 sm:px-6 text-right relative">
                <div x-data="{ open:false }" class="relative inline-flex">
                  <a href="{{ route('admin.listings.comments.index', $item) }}"
                     class="hidden md:inline-flex items-center rounded-lg bg-purple-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-purple-700 mr-1"
                     title="Manage Comments">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    Comments
                  </a>

                  <a href="{{ route('admin.listings.edit', $item) }}"
                     class="hidden md:inline-flex items-center rounded-lg bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-blue-700">
                    Edit
                  </a>

                  <form action="{{ route('admin.listings.toggle', $item) }}" method="POST" class="hidden md:inline ml-1">
                    @csrf @method('PATCH')
                    <button class="rounded-lg bg-slate-700 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-slate-800">
                      Toggle
                    </button>
                  </form>

                  <form action="{{ route('admin.listings.destroy', $item) }}" method="POST" class="hidden md:inline ml-1"
                        onsubmit="return confirm('Delete this listing?')">
                    @csrf @method('DELETE')
                    <button class="rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-rose-700">
                      Delete
                    </button>
                  </form>

                  {{-- Compact menu (mobile & fallback) --}}
                  <button @click="open = !open" class="md:hidden inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50">
                    Actions
                    <svg class="ml-1 stroke-current" width="16" height="16" viewBox="0 0 20 20" fill="none">
                      <path d="M5 7.5l5 5 5-5" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </button>
                  <div x-cloak x-show="open" @click.outside="open=false" x-transition
                       class="absolute right-0 z-50 mt-8 w-40 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg" style="text-align: left;">
                    <a href="{{ route('admin.listings.comments.index', $item) }}" class="block px-3 py-2 text-sm text-purple-700 hover:bg-purple-50" style="text-align: left;">Comments</a>
                    <a href="{{ route('admin.listings.edit', $item) }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Edit</a>
                    <form action="{{ route('admin.listings.toggle', $item) }}" method="POST">
                      @csrf @method('PATCH')
                      <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Toggle</button>
                    </form>
                    <form action="{{ route('admin.listings.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this listing?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-rose-600 hover:bg-gray-50" style="text-align: left;">Delete</button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
      {{-- Empty state --}}
      <div class="px-6 py-20 text-center" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
        <div>
          <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-500">
            <svg class="stroke-current" width="28" height="28" viewBox="0 0 24 24" fill="none">
              <path d="M4 5.5A1.5 1.5 0 015.5 4h13A1.5 1.5 0 0120 5.5v13a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 18.5v-13z" stroke="" stroke-width="1.5"/>
              <path d="M8 14l3-3 5 6H6l2-3z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h4 class="text-base font-semibold text-gray-900">No listings found</h4>
          <p class="mt-2 text-sm text-gray-600 max-w-sm mx-auto">Try adjusting your filters, or create your first listing.</p>
          <div class="mt-6">
            <a href="{{ route('admin.listings.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
              Create Listing
            </a>
            @if(request()->hasAny(['q','status','type','category_id']))
              <a href="{{ route('admin.listings.index') }}"
                 class="ml-2 inline-flex items-center rounded-lg bg-white px-3 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                Reset filters
              </a>
            @endif
          </div>
        </div>
      </div>
    @endif
    </div>

    {{-- Pagination --}}
    @if($listings->hasPages())
      <div class="px-4 py-4 sm:px-6 border-t border-gray-100">
        {{ $listings->withQueryString()->links('vendor.pagination.admin') }}
      </div>
    @endif
  </div>
</div>
@endsection
