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

<!-- Basic Information Section -->
<div class="space-y-6">
  <div>
    <h4 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Basic Information</h4>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      {{-- Owner --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Owner <span class="text-red-500">*</span></label>
        <select name="user_id"
                class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                required>
          @foreach(($users ?? []) as $u)
            <option value="{{ $u->id }}" @selected((string)old('user_id', $listing->user_id ?? '') === (string)$u->id)>
              {{ $u->name }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Category --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Category <span class="text-red-500">*</span></label>
        <select name="category_id"
                class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                required>
          @foreach(($categories ?? []) as $c)
            <option value="{{ $c->id }}" @selected((string)old('category_id', $listing->category_id ?? '') === (string)$c->id)>
              {{ $c->name }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Title --}}
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Title <span class="text-red-500">*</span></label>
        <input type="text" 
               name="title" 
               value="{{ old('title', $listing->title ?? '') }}" 
               placeholder="E.g., Vintage Wooden Chair"
               required
               class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors" />
      </div>

      {{-- Description --}}
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Description <span class="text-red-500">*</span></label>
        <textarea name="description" 
                  rows="5" 
                  placeholder="Describe the item in detail..."
                  required
                  class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors resize-none">{{ old('description', $listing->description ?? '') }}</textarea>
      </div>
    </div>
  </div>

  <!-- Listing Details Section -->
  <div>
    <h4 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Listing Details</h4>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      {{-- Type --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Type <span class="text-red-500">*</span></label>
        <select name="type" 
                id="admin-type"
                class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                required>
          @foreach(['sell','free','repair'] as $t)
            @php
              $currentType = old('type', isset($listing->type) ? (is_object($listing->type) ? $listing->type->value : $listing->type) : '');
            @endphp
            <option value="{{ $t }}" @selected($currentType === $t)>
              {{ $t === 'sell' ? 'For Sale' : ($t === 'free' ? 'Free' : 'Needs Repair') }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Condition --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Condition <span id="admin-condition-required" class="text-red-500">*</span>
        </label>
        <select name="condition" 
                id="admin-condition"
                required
                class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors">
          @if(!isset($listing))
            <option value="">Select condition...</option>
          @endif
          @foreach(['like_new','good','poor'] as $c)
            @php
              $currentCondition = old('condition', isset($listing->condition) ? (is_object($listing->condition) ? $listing->condition->value : $listing->condition) : '');
            @endphp
            <option value="{{ $c }}" @selected($currentCondition === $c)>
              {{ ucwords(str_replace('_',' ',$c)) }}
            </option>
          @endforeach
        </select>
        <p class="mt-1.5 text-xs text-gray-500">Required for all types; auto-set to 'Poor' for repair type</p>
      </div>

      {{-- Price --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Price (TND) <span id="admin-price-required" class="text-red-500">*</span>
        </label>
        <input type="number" 
               name="price" 
               id="admin-price" 
               value="{{ old('price', $listing->price ?? '') }}" 
               min="0"
               step="0.001"
               placeholder="15"
               class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors" />
        <p class="mt-1.5 text-xs text-gray-500">Required for "For Sale" type. Enter in TND (e.g., 15 = 15.000 TND)</p>
      </div>
    </div>
  </div>

  <!-- Location & Status Section -->
  <div>
    <h4 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Location & Status</h4>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      {{-- City --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">City <span class="text-red-500">*</span></label>
        <input type="text" 
               name="city" 
               value="{{ old('city', $listing->city ?? '') }}" 
               placeholder="E.g., Tunis"
               required
               class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors" />
      </div>

      {{-- Status --}}
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
        <select name="status"
                class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                required>
          @foreach(['active','reserved','completed','hidden','canceled'] as $s)
            @php
              $currentStatus = old('status', isset($listing->status) ? (is_object($listing->status) ? $listing->status->value : $listing->status) : 'active');
            @endphp
            <option value="{{ $s }}" @selected($currentStatus === $s)>
              {{ ucfirst($s) }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

  <!-- Cover Image Section -->
  <div>
    <h4 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Cover Image</h4>
    
    <div class="mt-2">
      <!-- File Input (Hidden) -->
      <input 
        type="file" 
        name="cover_image" 
        id="cover-upload" 
        accept="image/jpeg,image/png,image/jpg,image/webp"
        class="hidden"
      />
      
      <!-- Upload Area -->
      <div 
        id="upload-area" 
        class="relative border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-brand-400 transition-colors cursor-pointer bg-gray-50"
        onclick="document.getElementById('cover-upload').click()"
      >
        <!-- Preview Image (Hidden by default) -->
        <div id="image-preview-container" class="hidden">
          <div class="relative inline-block">
            <img 
              id="image-preview" 
              src="" 
              alt="Preview" 
              class="max-h-48 rounded-lg shadow-md"
            />
            <button 
              type="button"
              id="remove-image"
              class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition-colors"
              onclick="event.stopPropagation(); removeImage();"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          <p class="mt-2 text-sm text-gray-600">Click to change image</p>
        </div>

        <!-- Upload Placeholder -->
        <div id="upload-placeholder">
          <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <div class="mt-4">
            <span class="text-brand-600 font-medium hover:text-brand-700">Click to upload</span>
            <span class="text-gray-600"> or drag and drop</span>
          </div>
          <p class="mt-1 text-xs text-gray-500">PNG, JPG, WEBP up to 10MB</p>
        </div>
      </div>

      <!-- Existing Image Info -->
      @if(isset($listing) && $listing->cover_image)
        <div class="mt-3 flex items-center gap-2 text-sm text-gray-600">
          <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span>Current image: <span class="font-medium">{{ basename($listing->cover_image) }}</span></span>
        </div>
      @endif
    </div>
  </div>

  <!-- Form Actions -->
  <div class="flex items-center justify-end gap-3 pt-8 mt-8 border-t border-gray-200">
    <a href="{{ route('admin.listings.index') }}" 
       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-gray-300 transition">
      Cancel
    </a>
    <button type="submit" 
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-300">
      {{ isset($listing) ? 'Update Listing' : 'Create Listing' }}
    </button>
  </div>
</div>

<script>
// Image Upload Handler
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('cover-upload');
    const uploadArea = document.getElementById('upload-area');
    const previewContainer = document.getElementById('image-preview-container');
    const previewImage = document.getElementById('image-preview');
    const uploadPlaceholder = document.getElementById('upload-placeholder');

    // Handle file selection
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            handleFile(file);
        }
    });

    // Drag and drop handlers
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.classList.add('border-brand-500', 'bg-brand-50');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.classList.remove('border-brand-500', 'bg-brand-50');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.classList.remove('border-brand-500', 'bg-brand-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            handleFile(files[0]);
        }
    });

    function handleFile(file) {
        // Validate file type
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            alert('Please upload a valid image file (JPG, PNG, or WEBP)');
            return;
        }

        // Validate file size (10MB)
        if (file.size > 10 * 1024 * 1024) {
            alert('File size must be less than 10MB');
            return;
        }

        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            uploadPlaceholder.classList.add('hidden');
            previewContainer.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    // Remove image function
    window.removeImage = function() {
        fileInput.value = '';
        previewImage.src = '';
        uploadPlaceholder.classList.remove('hidden');
        previewContainer.classList.add('hidden');
    };

    // Load existing image if editing
    const existingImage = @json(isset($listing) && $listing->cover_image ? \Illuminate\Support\Facades\Storage::url($listing->cover_image) : null);
    if (existingImage) {
        previewImage.src = existingImage;
        uploadPlaceholder.classList.add('hidden');
        previewContainer.classList.remove('hidden');
    }
});

// Handle type change - manage condition and price requirements
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('admin-type');
    const conditionSelect = document.getElementById('admin-condition');
    const priceInput = document.getElementById('admin-price');
    const priceRequired = document.getElementById('admin-price-required');

    function updateFieldRequirements() {
        const typeValue = typeSelect.value;
        
        if (typeValue === 'sell') {
            // For sale: condition required, price required
            conditionSelect.removeAttribute('disabled');
            conditionSelect.setAttribute('required', 'required');
            if (priceInput) {
                priceInput.removeAttribute('disabled');
                priceInput.setAttribute('required', 'required');
                if (priceRequired) priceRequired.style.display = 'inline';
            }
        } else if (typeValue === 'free') {
            // For free: condition required, no price
            conditionSelect.removeAttribute('disabled');
            conditionSelect.setAttribute('required', 'required');
            if (priceInput) {
                priceInput.setAttribute('disabled', 'disabled');
                priceInput.removeAttribute('required');
                priceInput.value = '';
                if (priceRequired) priceRequired.style.display = 'none';
            }
        } else if (typeValue === 'repair') {
            // For repair: condition auto-set to 'poor' and disabled, no price
            conditionSelect.setAttribute('disabled', 'disabled');
            conditionSelect.removeAttribute('required');
            conditionSelect.value = 'poor';
            if (priceInput) {
                priceInput.setAttribute('disabled', 'disabled');
                priceInput.removeAttribute('required');
                priceInput.value = '';
                if (priceRequired) priceRequired.style.display = 'none';
            }
        }
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', updateFieldRequirements);
        // Trigger on page load
        updateFieldRequirements();
    }

    // Before form submission, enable all disabled fields so they submit
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Re-enable disabled fields before submission
            const disabledFields = this.querySelectorAll('[disabled]');
            disabledFields.forEach(field => {
                field.removeAttribute('disabled');
            });
        });
    }
});
</script>
