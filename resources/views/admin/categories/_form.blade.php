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
      {{-- Name --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
        <input type="text" 
               name="name" 
               value="{{ old('name', $category->name ?? '') }}" 
               placeholder="E.g., Electronics"
               required
               class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors" />
      </div>

      {{-- Parent --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Parent Category</label>
        <select name="parent_id"
                class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors">
          <option value="">— None (Top Level) —</option>
          @foreach(($parents ?? []) as $p)
            <option value="{{ $p->id }}" @selected((string)old('parent_id', $category->parent_id ?? '') === (string)$p->id)>
              {{ $p->name }}
            </option>
          @endforeach
        </select>
        <p class="mt-1.5 text-xs text-gray-500">Optional: Make this a subcategory</p>
      </div>
    </div>
  </div>

  <div>
    <h4 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Status</h4>
    
    {{-- Active Toggle --}}
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-3">Category Status</label>
      <label class="inline-flex items-center gap-3 text-sm font-medium text-gray-700">
        @php $checked = old('is_active', $category->is_active ?? 1) ? true : false; @endphp
        <input type="hidden" name="is_active" value="0">
        <button type="button"
                x-data="{ on: {{ $checked ? 'true' : 'false' }} }"
                @click="on=!on; $el.nextElementSibling.value = on ? 1 : 0"
                class="relative inline-flex h-6 w-11 rounded-full transition"
                :class="on ? 'bg-brand-500' : 'bg-gray-200'">
          <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white shadow-theme-sm transition"
                :class="on ? 'translate-x-full' : 'translate-x-0'"></span>
        </button>
        <input type="hidden" name="is_active" value="{{ $checked ? 1 : 0 }}">
        <span x-data x-text="{{ $checked ? "'Active'" : "'Inactive'" }}" class="select-none"></span>
      </label>
      <p class="mt-1.5 text-xs text-gray-500">Inactive categories won't be visible to users</p>
    </div>
  </div>

  <!-- Form Actions -->
  <div class="flex items-center justify-end gap-3 pt-8 mt-8 border-t border-gray-200">
    <a href="{{ route('admin.categories.index') }}" 
       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-gray-300 transition">
      Cancel
    </a>
    <button type="submit" 
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-300">
      {{ isset($category) && $category->exists ? 'Update Category' : 'Create Category' }}
    </button>
  </div>
</div>
