@extends('backend.layouts.app')

@section('title', 'User Management - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.admin.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.admin.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        User Management
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Manage applicants, employers, and admin users.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.users.index') }}" class="card mb-6">
                    <div class="grid gap-4 md:grid-cols-4">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-input md:col-span-2" placeholder="Search by name or email">

                        <select name="role" class="form-select">
                            <option value="">All Roles</option>
                            <option value="applicant" @selected(request('role') === 'applicant')>Applicant</option>
                            <option value="employer" @selected(request('role') === 'employer')>Employer</option>
                            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                        </select>

                        <div class="flex gap-3">
                            <button type="submit" class="btn-primary w-full">
                                Filter
                            </button>

                            <a href="{{ route('admin.users.index') }}" class="btn-secondary w-full">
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
                            Showing <strong>{{ $users->total() }}</strong> users
                        </p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full table-fixed text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="w-[22%] px-4 py-3">User</th>
                                    <th class="w-[30%] px-4 py-3">Email</th>
                                    <th class="w-[18%] px-4 py-3">Role</th>
                                    <th class="w-[15%] px-4 py-3">Joined</th>
                                    <th class="w-[15%] px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($users as $user)
                                    <tr class="border-b border-slate-100">
                                        <td class="px-4 py-4 font-semibold text-slate-900">
                                            {{ $user->name }}
                                        </td>

                                        <td class="truncate px-4 py-4 text-slate-600">
                                            {{ $user->email }}
                                        </td>

                                        <td class="px-4 py-4">
                                            @if ($user->role === 'admin')
                                                <span class="badge-danger">{{ ucfirst($user->role) }}</span>
                                            @elseif ($user->role === 'employer')
                                                <span class="badge-warning">{{ ucfirst($user->role) }}</span>
                                            @else
                                                <span class="badge-success">{{ ucfirst($user->role) }}</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-4 text-slate-600">
                                            {{ $user->created_at->format('d M Y') }}
                                        </td>

                                        <td class="px-4 py-4 text-right">
                                            @if ($user->id !== auth()->id())
                                                <div class="flex items-center justify-end gap-3">
                                                    <button type="button" class="font-semibold text-blue-600"
                                                        data-user-role-trigger
                                                        data-update-url="{{ route('admin.users.role', $user) }}"
                                                        data-user-name="{{ $user->name }}"
                                                        data-user-role="{{ $user->role }}">
                                                        Change Role
                                                    </button>

                                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="button" class="font-semibold text-red-600"
                                                            data-delete-trigger
                                                            data-delete-title="Delete User"
                                                            data-delete-message="Are you sure you want to delete {{ $user->name }}? This action cannot be undone.">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-400">
                                                    Current user
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-500">
                                            No users found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>
                </div>

            </section>
        </main>

    </div>

    @include('backend.admin.users.partials.role-modal')

@endsection
