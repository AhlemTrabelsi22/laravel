{{-- admin/answers/_form.blade.php --}}
{{-- Shared fields for create/edit answers --}}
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
    <h4 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Answer Details</h4>
    
    <div class="space-y-6">
      {{-- User - Read-only display --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Answer Author</label>
        @if(isset($currentUser))
          {{-- Create mode: Current user --}}
          <div class="h-11 flex items-center px-4 text-sm text-gray-800 bg-gray-50 rounded-lg border border-gray-300">
            {{ $currentUser->name }} <span class="ml-1 text-gray-500">(You)</span>
          </div>
        @else
          {{-- Edit mode: Original user --}}
          <div class="h-11 flex items-center px-4 text-sm text-gray-800 bg-gray-50 rounded-lg border border-gray-300">
            {{ $answerUser->name ?? 'Unknown' }}
          </div>
        @endif
      </div>

      {{-- Body --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Answer <span class="text-red-500">*</span></label>
        <textarea name="body" 
                  rows="8" 
                  placeholder="Write a detailed answer to help solve this question..."
                  required
                  class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors resize-none">{{ old('body', $answer?->body ?? '') }}</textarea>
        <p class="mt-1.5 text-xs text-gray-500">Provide a clear and helpful answer</p>
      </div>
    </div>
  </div>

  <!-- Form Actions -->
  <div class="flex items-center justify-end gap-3 pt-8 mt-8 border-t border-gray-200">
    <a href="{{ route('admin.questions.answers.index', $question ?? 0) }}" 
       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-gray-300 transition">
      Cancel
    </a>
    <button type="submit" 
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-300">
      {{ isset($answer) && $answer?->exists ? 'Update Answer' : 'Post Answer' }}
    </button>
  </div>
</div>
