@extends('backend.layouts.app')

@section('title', 'Edit Category - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.admin.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.admin.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Edit Category
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Update the category name. The URL slug will be regenerated automatically.
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.categories.update', $category) }}"
                    class="card max-w-xl space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-input"
                            placeholder="IT & Software">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <p class="text-sm text-slate-500">
                        Current slug: <span class="font-medium text-slate-700">{{ $category->slug }}</span>
                    </p>

                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary">
                            Update Category
                        </button>

                        <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>

            </section>
        </main>

    </div>

@endsection
