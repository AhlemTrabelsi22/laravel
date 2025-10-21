{{-- admin/questions/index.blade.php --}}
@extends('admin.layouts.app')

@section('title','Questions')
@section('page','questions')

@section('content')
<div
  x-data="{ showFilters: {{ request()->hasAny(['q','category','resolved']) ? 'true' : 'false' }} }"
  class="p-4 md:p-6 mx-auto max-w-(--breakpoint-2xl)"
>

  {{-- Alerts --}}
  @if(session('success'))
    <div class="mb-4 rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-success-700">
      {{ session('success') }}
    </div>
  @endif
  @if(session('info'))
    <div class="mb-4 rounded-lg border border-info-200 bg-info-50 px-4 py-3 text-info-700">
      {{ session('info') }}
    </div>
  @endif
  @if($errors->any())
    <div class="mb-4 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-error-700">
      {{ $errors->first() }}
    </div>
  @endif

  {{-- Statistics Cards - Using metrics array from controller --}}
  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5 md:gap-6 mb-6">
    @foreach($metrics as $metric)
    <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6">
      <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100">
        @if($metric['icon'] === 'heroicon-m-question-mark-circle')
        <svg class="fill-gray-800" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM12 7C12.5523 7 13 7.44772 13 8V11.5858L15.7071 14.2929C16.0976 14.6834 16.0976 15.3166 15.7071 15.7071C15.3166 16.0976 14.6834 16.0976 14.2929 15.7071L11.2929 12.7071C11.1054 12.5196 11 12.2652 11 12V8C11 7.44772 11.4477 7 12 7Z" fill=""/>
        </svg>
        @elseif($metric['icon'] === 'heroicon-m-calendar')
        <svg class="fill-gray-800" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M7 2C7.55228 2 8 2.44772 8 3V4H16V3C16 2.44772 16.4477 2 17 2C17.5523 2 18 2.44772 18 3V4H19C20.6569 4 22 5.34315 22 7V19C22 20.6569 20.6569 22 19 22H5C3.34315 22 2 20.6569 2 19V7C2 5.34315 3.34315 4 5 4H6V3C6 2.44772 6.44772 2 7 2ZM6 6H5C4.44772 6 4 6.44772 4 7V9H20V7C20 6.44772 19.5523 6 19 6H18V7C18 7.55228 17.5523 8 17 8C16.4477 8 16 7.55228 16 7V6H8V7C8 7.55228 7.55228 8 7 8C6.44772 8 6 7.55228 6 7V6ZM20 11H4V19C4 19.5523 4.44772 20 5 20H19C19.5523 20 20 19.5523 20 19V11Z" fill=""/>
        </svg>
        @elseif($metric['icon'] === 'heroicon-m-check-circle')
        <svg class="fill-gray-800" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2ZM16.7071 9.70711C17.0976 9.31658 17.0976 8.68342 16.7071 8.29289C16.3166 7.90237 15.6834 7.90237 15.2929 8.29289L10.5 13.0858L8.70711 11.2929C8.31658 10.9024 7.68342 10.9024 7.29289 11.2929C6.90237 11.6834 6.90237 12.3166 7.29289 12.7071L9.79289 15.2071C10.1834 15.5976 10.8166 15.5976 11.2071 15.2071L16.7071 9.70711Z" fill=""/>
        </svg>
        @elseif($metric['icon'] === 'heroicon-m-chat-bubble-left-right')
        <svg class="fill-gray-800" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.47715 2 2 6.47715 2 12C2 13.8214 2.48697 15.5291 3.33782 17L2.29289 19.2929C1.90237 19.6834 1.90237 20.3166 2.29289 20.7071C2.68342 21.0976 3.31658 21.0976 3.70711 20.7071L6 19.6622C7.47087 20.513 9.17859 21 11 21H12C17.5228 21 22 16.5228 22 11C22 5.47715 17.5228 1 12 1C6.47715 1 2 5.47715 2 11C2 6.47715 6.47715 2 12 2ZM8 10C7.44772 10 7 10.4477 7 11C7 11.5523 7.44772 12 8 12C8.55228 12 9 11.5523 9 11C9 10.4477 8.55228 10 8 10ZM11 11C11 10.4477 11.4477 10 12 10C12.5523 10 13 10.4477 13 11C13 11.5523 12.5523 12 12 12C11.4477 12 11 11.5523 11 11ZM16 10C15.4477 10 15 10.4477 15 11C15 11.5523 15.4477 12 16 12C16.5523 12 17 11.5523 17 11C17 10.4477 16.5523 10 16 10Z" fill=""/>
        </svg>
        @elseif($metric['icon'] === 'heroicon-m-eye')
        <svg class="fill-gray-800" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" fill=""/>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M1.32294 11.0684C1.20781 11.3539 1.20781 11.6761 1.32294 11.9616C3.41917 17.5742 7.36479 20.5 12 20.5C16.6352 20.5 20.5808 17.5742 22.6771 11.9616C22.7922 11.6761 22.7922 11.3539 22.6771 11.0684C20.5808 5.45584 16.6352 2.5 12 2.5C7.36479 2.5 3.41917 5.45584 1.32294 11.0684ZM17 12C17 14.7614 14.7614 17 12 17C9.23858 17 7 14.7614 7 12C7 9.23858 9.23858 7 12 7C14.7614 7 17 9.23858 17 12Z" fill=""/>
        </svg>
        @endif
      </div>
      <div class="mt-5 flex items-end justify-between">
        <div>
          <span class="text-sm text-gray-500">{{ $metric['title'] }}</span>
          <h4 class="mt-2 text-title-sm font-bold text-gray-800">{{ $metric['value'] }}</h4>
        </div>
      </div>
    </div>
    @endforeach
  </div>

  {{-- Charts Grid --}}
  <div class="grid grid-cols-12 gap-4 md:gap-6 mb-6">
    {{-- Chart 01: Line Chart - Questions Over Time (Last 7 Days) --}}
    <div class="col-span-12 xl:col-span-7">
      <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Questions Over Time (Last 7 Days)</h3>
        <div style="position: relative; height: 300px;">
          <canvas id="questionsLineChart"></canvas>
        </div>
      </div>
    </div>

    {{-- Chart 02: Pie Chart - Questions by Category --}}
    <div class="col-span-12 xl:col-span-5">
      <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Questions by Category</h3>
        <div style="position: relative; height: 300px;">
          <canvas id="categoryPieChart"></canvas>
        </div>
      </div>
    </div>

    {{-- Chart 03: Bar Chart - Resolved vs Unresolved --}}
    <div class="col-span-12 lg:col-span-6">
      <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Resolved Status</h3>
        <div style="position: relative; height: 300px;">
          <canvas id="resolvedBarChart"></canvas>
        </div>
      </div>
    </div>

    {{-- Chart 04: Bar Chart - Top 5 Viewed Questions --}}
    <div class="col-span-12 lg:col-span-6">
      <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 5 Viewed Questions</h3>
        <div style="position: relative; height: 300px;">
          <canvas id="topViewedBarChart"></canvas>
        </div>
      </div>
    </div>

    {{-- Total Likes Card --}}
    <div class="col-span-12 md:col-span-4">
      <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 h-full flex flex-col justify-center">
        <div class="text-center">
          <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-red-100">
            <svg class="h-8 w-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
              <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-500 mb-1">Total Likes</p>
          <p class="text-4xl font-bold text-gray-900">{{ number_format($totalLikes) }}</p>
          <p class="text-xs text-gray-500 mt-2">Across all answers</p>
        </div>
      </div>
    </div>

    {{-- Top Viewed Questions List --}}
    <div class="col-span-12 md:col-span-8">
      <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Most Viewed Questions</h3>
        <div class="space-y-3">
          @forelse($topViewedQuestions as $topQuestion)
          <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 hover:bg-gray-100 transition">
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900 truncate">
                {{ Str::limit($topQuestion->title, 60) }}
              </p>
              <p class="text-xs text-gray-500 mt-1">
                by {{ optional($topQuestion->user)->name ?? 'Unknown' }}
              </p>
            </div>
            <div class="ml-4 flex items-center gap-1 text-sm font-semibold text-gray-700">
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              {{ number_format($topQuestion->views_count) }}
            </div>
          </div>
          @empty
          <p class="text-sm text-gray-500 text-center py-4">No views recorded yet</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  {{-- Questions Table Card --}}
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
    {{-- Header --}}
    <div class="flex flex-col gap-3 px-4 pt-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
      <div>
        <h3 class="text-lg font-semibold text-gray-800">Questions</h3>
        <p class="text-sm text-gray-500">
          Showing {{ $questions->firstItem() ?? 0 }}–{{ $questions->lastItem() ?? 0 }} of {{ $questions->total() }} results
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

        <a href="{{ route('admin.questions.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
          <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M10 4.167v11.666M4.167 10h11.666" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
          </svg>
          New Question
        </a>
      </div>
    </div>

    {{-- Filters --}}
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

        {{-- Right-aligned controls --}}
        <div class="md:col-span-4">
          <div class="grid grid-cols-2 gap-2">
            {{-- Category --}}
            <select name="category"
              class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden">
              <option value="">Category</option>
              @foreach(['Recycling', 'Composting', 'Energy'] as $c)
                <option value="{{ $c }}" @selected(request('category')===$c)>{{ $c }}</option>
              @endforeach
            </select>

            {{-- Resolved --}}
            <select name="resolved"
              class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden">
              <option value="">Resolved</option>
              <option value="true" @selected(request('resolved')==='true')>Yes</option>
              <option value="false" @selected(request('resolved')==='false')>No</option>
            </select>

            {{-- Actions (full width) --}}
            <div class="col-span-2 flex items-center justify-start md:justify-end gap-2">
              <button class="inline-flex h-11 items-center justify-center rounded-lg bg-gray-900 px-4 text-sm font-medium text-white shadow-theme-xs hover:bg-gray-800 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                Filter
              </button>
              @if(request()->hasAny(['q','category','resolved']))
                <a href="{{ route('admin.questions.index') }}"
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
    <div class="overflow-x-auto border-t border-gray-100" style="min-height: 400px;">
      @if($questions->count())
      <table class="min-w-full">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50">
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Question</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">User</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Category</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Views</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Answers</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Likes</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Resolved</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Created</p></th>
            <th class="px-4 py-3 sm:px-6 text-right w-64 sm:w-72"><p class="font-medium text-gray-500 text-theme-xs">Actions</p></th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
          @foreach($questions as $item)
            @php
              $badgeClass = $item->is_resolved ? 'bg-success-50 text-success-600' : 'bg-warning-50 text-warning-600';
            @endphp
            <tr class="hover:bg-gray-50/60">
              {{-- Question (title + id) --}}
              <td class="px-4 py-3 sm:px-6 align-middle">
                <div>
                  <p class="font-medium text-gray-800 text-theme-sm">
                    {{ Str::limit($item->title, 60) }}
                  </p>
                  <span class="text-gray-500 text-theme-xs">#{{ $item->id }}</span>
                </div>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm">
                  {{ optional($item->user)->name ?? '—' }}
                </p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                @if($item->category)
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-theme-xs font-medium bg-gray-100 text-gray-700">
                    {{ $item->category }}
                  </span>
                @else
                  <span class="text-gray-400">—</span>
                @endif
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <div class="flex items-center gap-1 text-gray-600 text-theme-sm">
                  <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                  {{ number_format($item->views_count) }}
                </div>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm">{{ $item->answers_count }}</p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm">{{ $item->answers_sum_likes_count ?? 0 }}</p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-theme-xs font-medium {{ $badgeClass }}">
                  {{ $item->is_resolved ? 'Yes' : 'No' }}
                </span>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm">{{ $item->created_at->format('M d, Y') }}</p>
              </td>

              {{-- Actions --}}
              <td class="px-4 py-3 sm:px-6 text-right relative">
                <div x-data="{ open:false }" class="relative inline-flex">
                  <a href="{{ route('admin.questions.edit', $item) }}"
                     class="hidden md:inline-flex items-center rounded-lg bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-blue-700">
                    Edit
                  </a>

                  <a href="{{ route('admin.questions.answers.index', $item) }}"
                     class="hidden md:inline ml-1 rounded-lg bg-indigo-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-indigo-700">
                    Answers
                  </a>

                  @if($item->is_resolved)
                  <form action="{{ route('admin.questions.unresolve', $item) }}" method="POST" class="hidden md:inline ml-1">
                    @csrf
                    <button class="rounded-lg bg-warning-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-warning-700">
                      Unresolve
                    </button>
                  </form>
                  @endif

                  <form action="{{ route('admin.questions.destroy', $item) }}" method="POST" class="hidden md:inline ml-1"
                        onsubmit="return confirm('Delete this question?')">
                    @csrf @method('DELETE')
                    <button class="rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-rose-700">
                      Delete
                    </button>
                  </form>

                  {{-- Compact menu (mobile) --}}
                  <button @click="open = !open" class="md:hidden inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50">
                    Actions
                    <svg class="ml-1 stroke-current" width="16" height="16" viewBox="0 0 20 20" fill="none">
                      <path d="M5 7.5l5 5 5-5" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </button>
                  <div x-cloak x-show="open" @click.outside="open=false" x-transition
                       class="absolute right-0 z-50 mt-8 w-40 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg" style="text-align: left;">
                    <a href="{{ route('admin.questions.edit', $item) }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Edit</a>
                    <a href="{{ route('admin.questions.answers.index', $item) }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Answers</a>
                    @if($item->is_resolved)
                    <form action="{{ route('admin.questions.unresolve', $item) }}" method="POST">
                      @csrf
                      <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-warning-600 hover:bg-gray-50" style="text-align: left;">Unresolve</button>
                    </form>
                    @endif
                    <form action="{{ route('admin.questions.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this question?')">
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
      @else
        {{-- Empty state --}}
        <div class="px-6 py-20 text-center" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
          <div>
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-500">
              <svg class="stroke-current" width="28" height="28" viewBox="0 0 24 24" fill="none">
                <path d="M21 21l-4.35-4.35M19 11a8 8 0 11-16 0 8 8 0 0116 0z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <h4 class="text-base font-semibold text-gray-900">No questions found</h4>
            <p class="mt-2 text-sm text-gray-600 max-w-sm mx-auto">Try adjusting your filters, or create your first question.</p>
            <div class="mt-6">
              <a href="{{ route('admin.questions.create') }}"
                 class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                Create Question
              </a>
              @if(request()->hasAny(['q','category','resolved']))
                <a href="{{ route('admin.questions.index') }}"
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
    @if($questions->hasPages())
      <div class="px-4 py-4 sm:px-6 border-t border-gray-100">
        {{ $questions->withQueryString()->links('vendor.pagination.admin') }}
      </div>
    @endif
  </div>

</div>

{{-- Chart.js CDN and Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
      console.error('Chart.js failed to load');
      return;
    }

    // Chart 1: Line Chart - Questions Over Time
    const lineCtx = document.getElementById('questionsLineChart');
    if (lineCtx) {
      new Chart(lineCtx.getContext('2d'), {
        type: 'line',
        data: {
          labels: @json($chartLabels ?? []),
          datasets: [{
            label: 'New Questions',
            data: @json($chartData ?? []),
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointHoverRadius: 6,
            pointBackgroundColor: 'rgb(59, 130, 246)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: true,
              position: 'top',
              labels: {
                usePointStyle: true,
                padding: 15
              }
            },
            tooltip: {
              mode: 'index',
              intersect: false,
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              padding: 12,
              cornerRadius: 8
            }
          },
          scales: {
            y: { 
              beginAtZero: true,
              ticks: {
                stepSize: 1,
                precision: 0
              },
              grid: {
                color: 'rgba(0, 0, 0, 0.05)'
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          }
        }
      });
    }

    // Chart 2: Pie Chart - Questions by Category
    const pieCtx = document.getElementById('categoryPieChart');
    if (pieCtx) {
      new Chart(pieCtx.getContext('2d'), {
        type: 'pie',
        data: {
          labels: @json($categoryLabels ?? []),
          datasets: [{
            data: @json($categoryValues ?? []),
            backgroundColor: [
              'rgba(34, 197, 94, 0.8)',
              'rgba(59, 130, 246, 0.8)',
              'rgba(249, 115, 22, 0.8)'
            ],
            borderColor: [
              'rgb(34, 197, 94)',
              'rgb(59, 130, 246)',
              'rgb(249, 115, 22)'
            ],
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                padding: 20,
                font: {
                  size: 12
                },
                usePointStyle: true
              }
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              padding: 12,
              cornerRadius: 8,
              callbacks: {
                label: function(context) {
                  const label = context.label || '';
                  const value = context.parsed || 0;
                  const dataset = context.dataset.data;
                  const total = dataset.reduce((a, b) => a + b, 0);
                  const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                  return `${label}: ${value} (${percentage}%)`;
                }
              }
            }
          }
        }
      });
    }

    // Chart 3: Bar Chart - Resolved vs Unresolved
    const barCtx = document.getElementById('resolvedBarChart');
    if (barCtx) {
      new Chart(barCtx.getContext('2d'), {
        type: 'bar',
        data: {
          labels: @json($resolvedLabels ?? []),
          datasets: [{
            label: 'Questions',
            data: @json($resolvedValues ?? []),
            backgroundColor: [
              'rgba(34, 197, 94, 0.8)',
              'rgba(249, 115, 22, 0.8)'
            ],
            borderColor: [
              'rgb(34, 197, 94)',
              'rgb(249, 115, 22)'
            ],
            borderWidth: 2,
            borderRadius: 8
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              padding: 12,
              cornerRadius: 8,
              callbacks: {
                label: function(context) {
                  return `${context.label}: ${context.parsed.y} questions`;
                }
              }
            }
          },
          scales: {
            y: { 
              beginAtZero: true,
              ticks: {
                stepSize: 1,
                precision: 0
              },
              grid: {
                color: 'rgba(0, 0, 0, 0.05)'
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          }
        }
      });
    }

    // Chart 4: Bar Chart - Top 5 Viewed Questions
    const topViewedCtx = document.getElementById('topViewedBarChart');
    if (topViewedCtx) {
      new Chart(topViewedCtx.getContext('2d'), {
        type: 'bar',
        data: {
          labels: @json($topViewedLabels ?? []),
          datasets: [{
            label: 'Views',
            data: @json($topViewedValues ?? []),
            backgroundColor: 'rgba(139, 92, 246, 0.8)',
            borderColor: 'rgb(139, 92, 246)',
            borderWidth: 2,
            borderRadius: 8
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          indexAxis: 'y',
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              padding: 12,
              cornerRadius: 8,
              callbacks: {
                label: function(context) {
                  return `${context.parsed.x} views`;
                }
              }
            }
          },
          scales: {
            x: { 
              beginAtZero: true,
              ticks: {
                stepSize: 1,
                precision: 0
              },
              grid: {
                color: 'rgba(0, 0, 0, 0.05)'
              }
            },
            y: {
              grid: {
                display: false
              }
            }
          }
        }
      });
    }
  });
</script>
@endsection