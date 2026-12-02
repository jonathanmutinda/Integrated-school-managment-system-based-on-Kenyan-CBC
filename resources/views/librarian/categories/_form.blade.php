@csrf

<div class="row g-3">

    {{-- Category Name --}}
    <div class="col-md-12">
        <label for="name" class="form-label fw-semibold">
            Category Name <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="name"
               id="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $category->name ?? '') }}"
               placeholder="Enter category name"
               required>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Description --}}
    <div class="col-md-12">
        <label for="description" class="form-label fw-semibold">
            Description
        </label>

        <textarea
    name="description"
    id="description"
    rows="4"
    class="form-control @error('description') is-invalid @enderror"
    style="background-color: #fff !important;
           color: #212529 !important;
           -webkit-text-fill-color: #212529 !important;
           border: 1px solid #ced4da !important;
           box-shadow: none !important;
           opacity: 1 !important;"
    placeholder="Enter a brief description of this category"
>{{ old('description', $category->description ?? '') }}</textarea>

@error('description')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
    </div>

    {{-- Status --}}
    <div class="col-md-12">
        <label for="is_active" class="form-label fw-semibold">
            Status <span class="text-danger">*</span>
        </label>

        <select name="is_active"
                id="is_active"
                class="form-select @error('is_active') is-invalid @enderror"
                required>

            <option value="1"
                @selected(old('is_active', isset($category) ? (int) $category->is_active : 1) == 1)>
                Active
            </option>

            <option value="0"
                @selected(old('is_active', isset($category) ? (int) $category->is_active : 1) == 0)>
                Inactive
            </option>

        </select>

        @error('is_active')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('librarian.categories.index') }}"
       class="btn btn-outline-secondary px-4">
        Cancel
    </a>

    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-lg me-1"></i>
        {{ $submitLabel ?? 'Save Category' }}
    </button>

</div>
