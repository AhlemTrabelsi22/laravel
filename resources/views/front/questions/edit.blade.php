<div class="mb-3">
    <label class="form-label fw-bold">Title</label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $question->title ?? '') }}" required>
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label fw-bold">Category</label>
    <select name="category" class="form-select @error('category') is-invalid @enderror">
        <option value="">Select Category</option>
        <option value="Recycling" {{ old('category', $question->category ?? '') == 'Recycling' ? 'selected' : '' }}>Recycling</option>
        <option value="Composting" {{ old('category', $question->category ?? '') == 'Composting' ? 'selected' : '' }}>Composting</option>
    </select>
    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label fw-bold">Tags (comma-separated)</label>
    <input type="text" id="tagsInputEdit" class="form-control @error('tags.0') is-invalid @enderror" value="{{ old('tags.0', is_array($question->tags ?? []) ? implode(', ', $question->tags) : ($question->tags ?? '')) }}" placeholder="e.g., plastic, eco">
    <input type="hidden" name="tags" id="tagsHiddenEdit">
    @error('tags') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label fw-bold">Body</label>
    <textarea name="body" class="form-control @error('body') is-invalid @enderror" rows="6" required>{{ old('body', $question->body ?? '') }}</textarea>
    @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>