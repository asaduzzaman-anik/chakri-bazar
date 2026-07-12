@php
    $isEditFormError = $errors->has('name') && old('_category_form') === 'edit';
@endphp

<div id="category-edit-modal" class="app-modal fixed inset-0 z-50 hidden" aria-hidden="true"
    data-open-on-load="{{ $isEditFormError ? 'true' : 'false' }}"
    @if ($isEditFormError)
        data-update-url="{{ route('admin.categories.update', old('edit_category_id')) }}"
        data-category-name="{{ old('name') }}"
        data-category-slug="{{ old('edit_category_slug') }}"
        data-category-id="{{ old('edit_category_id') }}"
    @endif>
    <div class="app-modal-backdrop absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div class="app-modal-panel w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl"
            role="dialog" aria-modal="true" aria-labelledby="category-edit-modal-title">

            <div class="mb-5">
                <h3 id="category-edit-modal-title" class="text-lg font-semibold text-slate-900">
                    Edit Category
                </h3>

                <p class="mt-1 text-sm text-slate-600">
                    Update the category name. The URL slug will be regenerated automatically.
                </p>
            </div>

            <form id="category-edit-form" method="POST" action="{{ $isEditFormError ? route('admin.categories.update', old('edit_category_id')) : '#' }}"
                class="space-y-5">
                @csrf
                @method('PUT')
                <input type="hidden" name="_category_form" value="edit">
                <input type="hidden" name="edit_category_id" id="edit-category-id"
                    value="{{ old('edit_category_id') }}">
                <input type="hidden" name="edit_category_slug" id="edit-category-slug-field"
                    value="{{ old('edit_category_slug') }}">

                <div>
                    <label for="category-edit-name" class="form-label">Category Name</label>
                    <input id="category-edit-name" type="text" name="name"
                        value="{{ $isEditFormError ? old('name') : '' }}" class="form-input"
                        placeholder="IT & Software">

                    @if ($isEditFormError)
                        @error('name')
                            <p id="category-edit-name-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    @else
                        <p id="category-edit-name-error" class="mt-1 hidden text-sm text-red-600"></p>
                    @endif
                </div>

                <p class="text-sm text-slate-500">
                    Current slug:
                    <span id="category-edit-slug" class="font-medium text-slate-700">
                        {{ $isEditFormError ? old('edit_category_slug') : '' }}
                    </span>
                </p>

                <div class="flex gap-3">
                    <button type="button" class="category-modal-cancel btn-secondary w-full">
                        Cancel
                    </button>

                    <button type="submit" class="btn-primary w-full">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
