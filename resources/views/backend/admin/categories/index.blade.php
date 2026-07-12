@extends('backend.layouts.app')

@section('title', 'Job Categories - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.admin.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.admin.partials.topbar')

            <section class="p-6">

                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">
                            Job Categories
                        </h1>

                        <p class="mt-1 text-sm text-slate-600">
                            Manage job categories available when employers post jobs.
                        </p>
                    </div>

                    <button type="button" class="btn-primary" data-category-modal-open>
                        Add Category
                    </button>
                </div>

                <form method="GET" action="{{ route('admin.categories.index') }}" class="card mb-6">
                    <div class="grid gap-4 md:grid-cols-3">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-input md:col-span-2" placeholder="Search by category name">

                        <div class="flex gap-3">
                            <button type="submit" class="btn-primary w-full">
                                Search
                            </button>

                            <a href="{{ route('admin.categories.index') }}" class="btn-secondary w-full">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl bg-red-100 px-4 py-3 text-sm font-medium text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="card">
                    <div class="mb-5 flex items-center justify-between">
                        <p class="text-sm text-slate-600">
                            Showing <strong>{{ $categories->total() }}</strong> categories
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full table-fixed text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="w-[30%] px-4 py-3">Name</th>
                                    <th class="w-[30%] px-4 py-3">Slug</th>
                                    <th class="w-[15%] px-4 py-3">Jobs</th>
                                    <th class="w-[15%] px-4 py-3">Created</th>
                                    <th class="w-[10%] px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($categories as $category)
                                    <tr class="border-b border-slate-100">
                                        <td class="px-4 py-4 font-semibold text-slate-900">
                                            {{ $category->name }}
                                        </td>

                                        <td class="truncate px-4 py-4 text-slate-600">
                                            {{ $category->slug }}
                                        </td>

                                        <td class="px-4 py-4 text-slate-600">
                                            {{ $category->job_lists_count }}
                                        </td>

                                        <td class="px-4 py-4 text-slate-600">
                                            {{ $category->created_at->format('d M Y') }}
                                        </td>

                                        <td class="px-4 py-4 text-right">
                                            <div class="flex items-center justify-end gap-3">
                                                <button type="button" class="font-semibold text-blue-600"
                                                    data-category-edit-trigger
                                                    data-update-url="{{ route('admin.categories.update', $category) }}"
                                                    data-category-id="{{ $category->id }}"
                                                    data-category-name="{{ $category->name }}"
                                                    data-category-slug="{{ $category->slug }}">
                                                    Edit
                                                </button>

                                                <form method="POST"
                                                    action="{{ route('admin.categories.destroy', $category) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button" class="font-semibold text-red-600"
                                                        data-delete-trigger
                                                        data-delete-title="Delete Category"
                                                        data-delete-message="Are you sure you want to delete {{ $category->name }}? This action cannot be undone.">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-500">
                                            No categories found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $categories->links() }}
                    </div>
                </div>

            </section>
        </main>

    </div>

    @include('backend.admin.categories.partials.create-modal')
    @include('backend.admin.categories.partials.edit-modal')

@endsection
