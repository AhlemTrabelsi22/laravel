{{-- admin/questions/_form.blade.php --}}
{{-- Shared fields for create/edit --}}
@if ($errors->any())
  <div class="mb-6 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700">
    <div class="font-medium mb-1">There were some errors with your submission:</div>
    <ul class="list-disc list-inside space-y-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="space-y-6">
  <div>
    <h4 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Basic Information</h4>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      {{-- Owner (User) - Read-only display --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Question Author</label>
        @if(isset($currentUser))
          {{-- Create mode: Current user --}}
          <input type="hidden" name="user_id" value="{{ $currentUser->id }}">
          <div class="h-11 flex items-center px-4 text-sm text-gray-800 bg-gray-50 rounded-lg border border-gray-300">
            {{ $currentUser->name }} <span class="ml-1 text-gray-500">(You)</span>
          </div>
        @else
          {{-- Edit mode: Original user --}}
          <div class="h-11 flex items-center px-4 text-sm text-gray-800 bg-gray-50 rounded-lg border border-gray-300">
            {{ $questionUser->name ?? 'Unknown' }}
          </div>
        @endif
      </div>

      {{-- Category --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
        <select name="category"
                class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors">
          <option value="">No Category</option>
          @foreach($categories as $c)
            <option value="{{ $c }}" @selected(old('category', $question?->category ?? '') === $c)>{{ $c }}</option>
          @endforeach
        </select>
      </div>

      {{-- Title --}}
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Title <span class="text-red-500">*</span></label>
        <input type="text" 
               name="title" 
               value="{{ old('title', $question?->title ?? '') }}" 
               placeholder="E.g., How do I start composting at home?"
               required
               class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors" />
      </div>

      {{-- Body --}}
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Question Details <span class="text-red-500">*</span></label>
        <textarea name="body" 
                  rows="6" 
                  placeholder="Describe your question in detail..."
                  required
                  class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors resize-none">{{ old('body', $question?->body ?? '') }}</textarea>
      </div>

      {{-- Tags --}}
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
        <input type="text" 
               name="tags" 
               value="{{ old('tags', $question?->tags ? implode(',', $question?->tags) : '') }}"
               placeholder="E.g., recycling, tips, beginner"
               class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors" />
        <p class="mt-1.5 text-xs text-gray-500">Comma-separated, maximum 10 tags</p>
      </div>
    </div>
  </div>

  <!-- Form Actions -->
  <div class="flex items-center justify-end gap-3 pt-8 mt-8 border-t border-gray-200">
    <a href="{{ route('admin.questions.index') }}" 
       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-gray-300 transition">
      Cancel
    </a>
    <button type="submit" 
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-300">
      {{ isset($question) && $question?->exists ? 'Update Question' : 'Create Question' }}
    </button>
  </div>
</div>
