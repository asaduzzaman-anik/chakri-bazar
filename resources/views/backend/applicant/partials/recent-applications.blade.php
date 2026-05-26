<div class="card">
    <div class="mb-5 flex items-center justify-between">
        <h2 class="text-lg font-bold text-slate-900">
            Recent Applications
        </h2>

        <a href="#" class="text-sm font-semibold text-blue-600">
            View All
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500">
                    <th class="py-3">Job</th>
                    <th class="py-3">Company</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Applied</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recentApplications ?? [] as $application)
                    <tr class="border-b border-slate-100">
                        <td class="py-4 font-medium text-slate-900">
                            {{ $application->jobList->title ?? 'N/A' }}
                        </td>

                        <td class="py-4 text-slate-600">
                            {{ $application->jobList->company->name ?? 'N/A' }}
                        </td>

                        <td class="py-4">
                            @if ($application->status === 'shortlisted')
                                <span class="badge-success">
                                @elseif ($application->status === 'rejected')
                                    <span class="badge-danger">
                                    @elseif ($application->status === 'hired')
                                        <span class="badge-success">
                                        @else
                                            <span class="badge-warning">
                            @endif
                            {{ ucfirst($application->status) }}
                            </span>
                        </td>

                        <td class="py-4 text-slate-600">
                            {{ $application->created_at->format('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-slate-500">
                            No applications yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
