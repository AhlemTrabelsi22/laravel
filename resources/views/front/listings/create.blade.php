@extends('front.layouts.template')

@section('title', 'Create New Listing')
@section('meta_description', 'Create a new listing to sell, give away, or post items that need repair.')

@push('styles')
<style>
    .form-section {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }
    
    .form-section h3 {
        font-size: 20px;
        font-weight: 600;
        color: #081828;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f5f5f5;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        font-weight: 500;
        color: #081828;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-group label .required {
        color: #dc3545;
        margin-left: 3px;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e1e1e1;
        border-radius: 5px;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #2ed06e;
        box-shadow: 0 0 0 3px rgba(46, 208, 110, 0.1);
    }
    
    .form-control.error {
        border-color: #dc3545;
    }
    
    textarea.form-control {
        min-height: 150px;
        resize: vertical;
    }
    
    .error-message {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }
    
    .help-text {
        color: #6c757d;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }
    
    .optional-indicator {
        color: #6c757d;
        font-weight: normal;
        font-size: 13px;
        margin-left: 5px;
    }
    
    .radio-group,
    .checkbox-group {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .radio-option,
    .checkbox-option {
        position: relative;
    }
    
    .radio-option input[type="radio"],
    .checkbox-option input[type="checkbox"] {
        position: absolute;
        opacity: 0;
    }
    
    .radio-option label,
    .checkbox-option label {
        display: inline-block;
        padding: 10px 20px;
        border: 2px solid #e1e1e1;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        font-size: 14px;
    }
    
    .radio-option input[type="radio"]:checked + label,
    .checkbox-option input[type="checkbox"]:checked + label {
        background: #2ed06e;
        border-color: #2ed06e;
        color: #fff;
    }
    
    .radio-option label:hover,
    .checkbox-option label:hover {
        border-color: #2ed06e;
    }
    
    .file-upload-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    
    .file-upload-input {
        width: 100%;
        padding: 40px 20px;
        border: 2px dashed #e1e1e1;
        border-radius: 5px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    
    .file-upload-input:hover {
        border-color: #2ed06e;
        background: #f0fdf4;
    }
    
    .file-upload-input input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }
    
    .file-upload-icon {
        font-size: 40px;
        color: #2ed06e;
        margin-bottom: 10px;
    }
    
    .file-upload-text {
        color: #6c757d;
        font-size: 14px;
    }
    
    .image-preview {
        margin-top: 15px;
        max-width: 300px;
    }
    
    .image-preview img {
        width: 100%;
        border-radius: 5px;
        border: 2px solid #e1e1e1;
    }
    
    .btn-submit {
        background: #2ed06e;
        color: #fff;
        padding: 15px 40px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-submit:hover {
        background: #26b85e;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(46, 208, 110, 0.3);
    }
    
    .btn-cancel {
        background: #fff;
        color: #6c757d;
        padding: 15px 40px;
        border: 2px solid #e1e1e1;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-cancel:hover {
        border-color: #6c757d;
        color: #495057;
    }
    
    .form-actions {
        display: flex;
        gap: 15px;
        padding-top: 20px;
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    
    .alert-danger {
        background: #f8d7da;
        border: 1px solid #f5c2c7;
        color: #842029;
    }
    
    .alert-danger ul {
        margin: 10px 0 0 20px;
    }
    
    .alert-danger li {
        margin: 5px 0;
    }
    
    @media (max-width: 768px) {
        .form-section {
            padding: 20px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-submit,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 offset-lg-2 col-md-12 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Create New Listing</h1>
                        <ul class="breadcrumb-nav">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('listings.index') }}">Listings</a></li>
                            <li>Create</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Create Listing Section -->
    <section class="dashboard section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-12">
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('listings.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Basic Information -->
                        <div class="form-section">
                            <h3><i class="lni lni-pencil"></i> Basic Information</h3>
                            
                            <div class="form-group">
                                <label for="title">
                                    Title <span class="required">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="title" 
                                    id="title" 
                                    class="form-control @error('title') error @enderror"
                                    value="{{ old('title') }}"
                                    placeholder="E.g., Vintage Wooden Chair in Great Condition"
                                    required
                                    minlength="5"
                                    maxlength="80"
                                >
                                @error('title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                                                <span class="help-text">5-80 characters. Be clear and descriptive.</span>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">
                                    Description <span class="required">*</span>
                                </label>
                                <textarea 
                                    name="description" 
                                    id="description" 
                                    class="form-control @error('description') error @enderror"
                                    placeholder="Describe your item in detail. Include its features, current condition, and any relevant information..."
                                    required
                                    minlength="20"
                                    maxlength="2000"
                                >{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                <span class="help-text">20-2000 characters. Provide details about the item.</span>
                            </div>

                            <div class="form-group">
                                <label for="category_id">
                                    Category <span class="required">*</span>
                                </label>
                                <select 
                                    name="category_id" 
                                    id="category_id" 
                                    class="form-control @error('category_id') error @enderror"
                                    required
                                >
                                    <option value="">Select a category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Listing Type -->
                        <div class="form-section">
                            <h3><i class="lni lni-tag"></i> Listing Type</h3>
                            
                            <div class="form-group">
                                <label>Type <span class="required">*</span></label>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input 
                                            type="radio" 
                                            name="type" 
                                            id="type_sell" 
                                            value="sell" 
                                            {{ old('type') == 'sell' ? 'checked' : '' }}
                                            required
                                        >
                                        <label for="type_sell">
                                            <i class="lni lni-coin"></i> For Sale
                                        </label>
                                    </div>
                                    <div class="radio-option">
                                        <input 
                                            type="radio" 
                                            name="type" 
                                            id="type_free" 
                                            value="free" 
                                            {{ old('type') == 'free' ? 'checked' : '' }}
                                        >
                                        <label for="type_free">
                                            <i class="lni lni-gift"></i> Free
                                        </label>
                                    </div>
                                    <div class="radio-option">
                                        <input 
                                            type="radio" 
                                            name="type" 
                                            id="type_repair" 
                                            value="repair" 
                                            {{ old('type') == 'repair' ? 'checked' : '' }}
                                        >
                                        <label for="type_repair">
                                            <i class="lni lni-hammer"></i> Needs Repair
                                        </label>
                                    </div>
                                </div>
                                @error('type')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Conditional Fields (Price & Condition) -->
                        <div class="form-section" id="price-section" style="display: none;">
                            <h3><i class="lni lni-revenue"></i> Price Details</h3>
                            
                            <div class="form-group">
                                <label for="price">
                                    Price (TND) <span class="required" id="price-required">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    name="price" 
                                    id="price" 
                                    class="form-control @error('price') error @enderror"
                                    value="{{ old('price') }}"
                                    placeholder="E.g., 15 for 15.000 TND"
                                    min="0"
                                    step="0.001"
                                >
                                @error('price')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                <span class="help-text">Enter the price in Tunisian Dinars (e.g., 15 = 15.000 TND).</span>
                            </div>
                        </div>

                        <!-- Condition Section (Shown for Sale and Free, Hidden for Repair) -->
                        <div class="form-section" id="condition-section" style="display: none;">
                            <h3><i class="lni lni-package"></i> Condition</h3>
                            
                            <div class="form-group">
                                <label for="condition">
                                    Condition <span class="required">*</span>
                                </label>
                                <select 
                                    name="condition" 
                                    id="condition" 
                                    class="form-control @error('condition') error @enderror"
                                    required
                                >
                                    <option value="">Select condition</option>
                                    <option value="like_new" {{ old('condition') == 'like_new' ? 'selected' : '' }}>Like New</option>
                                    <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>Good</option>
                                    <option value="poor" {{ old('condition') == 'poor' ? 'selected' : '' }}>Poor</option>
                                </select>
                                @error('condition')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                <span class="help-text" id="condition-help">Describe the current state of the item.</span>
                            </div>
                        </div>

                        <!-- Location & Image -->
                        <div class="form-section">
                            <h3><i class="lni lni-map-marker"></i> Location & Image</h3>
                            
                            <div class="form-group">
                                <label for="city">
                                    City <span class="required">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="city" 
                                    id="city" 
                                    class="form-control @error('city') error @enderror"
                                    value="{{ old('city') }}"
                                    placeholder="E.g., Tunis"
                                    required
                                    minlength="2"
                                    maxlength="60"
                                >
                                @error('city')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="cover_image">
                                    Cover Image
                                </label>
                                <div class="file-upload-wrapper">
                                    <div class="file-upload-input">
                                        <input 
                                            type="file" 
                                            name="cover_image" 
                                            id="cover_image" 
                                            accept="image/*"
                                            onchange="previewImage(event)"
                                        >
                                        <div class="file-upload-icon">
                                            <i class="lni lni-cloud-upload"></i>
                                        </div>
                                        <div class="file-upload-text">
                                            <strong>Click to upload</strong> or drag and drop<br>
                                            <small>PNG, JPG, GIF up to 10MB</small>
                                        </div>
                                    </div>
                                </div>
                                @error('cover_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                <div id="image-preview" class="image-preview" style="display: none;">
                                    <img id="preview-img" src="" alt="Preview">
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <i class="lni lni-checkmark-circle"></i>
                                Create Listing
                            </button>
                            <a href="{{ route('listings.index') }}" class="btn-cancel">
                                <i class="lni lni-close"></i>
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- End Create Listing Section -->

    <script>
        // Show/hide conditional fields based on listing type
        document.addEventListener('DOMContentLoaded', function() {
            const typeInputs = document.querySelectorAll('input[name="type"]');
            const priceSection = document.getElementById('price-section');
            const conditionSection = document.getElementById('condition-section');
            const priceInput = document.getElementById('price');
            const conditionInput = document.getElementById('condition');
            const priceRequired = document.getElementById('price-required');
            const conditionHelp = document.getElementById('condition-help');

            function toggleConditionalFields() {
                const selectedType = document.querySelector('input[name="type"]:checked');
                
                if (!selectedType) {
                    // No type selected - hide everything
                    priceSection.style.display = 'none';
                    conditionSection.style.display = 'none';
                    return;
                }
                
                const typeValue = selectedType.value;
                
                if (typeValue === 'sell') {
                    // For Sale: Show price (required) and condition (required)
                    priceSection.style.display = 'block';
                    conditionSection.style.display = 'block';
                    priceInput.required = true;
                    conditionInput.required = true;
                    priceRequired.style.display = 'inline';
                    conditionHelp.textContent = 'Describe the current state of the item.';
                    
                } else if (typeValue === 'free') {
                    // Free: Hide price, show condition (required)
                    priceSection.style.display = 'none';
                    conditionSection.style.display = 'block';
                    priceInput.required = false;
                    priceInput.value = '';
                    conditionInput.required = true;
                    conditionHelp.textContent = 'Help others understand the item\'s condition.';
                    
                } else if (typeValue === 'repair') {
                    // Needs Repair: Hide price and condition, auto-set to "poor"
                    priceSection.style.display = 'none';
                    conditionSection.style.display = 'none';
                    priceInput.required = false;
                    priceInput.value = '';
                    conditionInput.required = false;
                    conditionInput.value = 'poor'; // Auto-set to poor for repair items
                }
            }

            typeInputs.forEach(input => {
                input.addEventListener('change', toggleConditionalFields);
            });

            // Initial check on page load
            toggleConditionalFields();
        });

        // Image preview
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }

        // Before form submission, enable all disabled fields so they submit
        document.querySelector('form').addEventListener('submit', function(e) {
            // Re-enable disabled fields before submission
            const disabledFields = this.querySelectorAll('[disabled]');
            disabledFields.forEach(field => {
                field.removeAttribute('disabled');
            });
        });
    </script>
@endsection
