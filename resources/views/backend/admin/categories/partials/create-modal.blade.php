@php
    $isCreateFormError = $errors->has('name') && old('_category_form', 'create') === 'create';
@endphp

<div id="category-modal" class="app-modal fixed inset-0 z-50 hidden" aria-hidden="true"
    data-open-on-load="{{ $isCreateFormError ? 'true' : 'false' }}">
    <div class="app-modal-backdrop absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div class="app-modal-panel w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl"
            role="dialog" aria-modal="true" aria-labelledby="category-modal-title">

            <div class="mb-5">
                <h3 id="category-modal-title" class="text-lg font-semibold text-slate-900">
                    Add Category
                </h3>

                <p class="mt-1 text-sm text-slate-600">
                    Create a new job category for employers to use when posting jobs.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="_category_form" value="create">

                <div>
                    <label for="category-name" class="form-label">Category Name</label>
                    <input id="category-name" type="text" name="name" value="{{ old('name') }}" class="form-input"
                        placeholder="IT & Software">

                    @if ($isCreateFormError)
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="flex gap-3">
                    <button type="button" class="category-modal-cancel btn-secondary w-full">
                        Cancel
                    </button>

                    <button type="submit" class="btn-primary w-full">
                        Create Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
