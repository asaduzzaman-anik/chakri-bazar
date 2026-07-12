@extends('backend.layouts.app')

@section('title', 'Add Category - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.admin.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.admin.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Add Category
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Create a new job category for employers to use when posting jobs.
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.categories.store') }}" class="card max-w-xl space-y-6">
                    @csrf

                    <div>
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-input"
                            placeholder="IT & Software">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary">
                            Create Category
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
