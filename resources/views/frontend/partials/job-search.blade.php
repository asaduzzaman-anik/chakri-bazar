<section class="bg-slate-100">
    <div class="mx-auto max-w-7xl px-6 py-10">

        <h1 class="text-3xl font-bold text-slate-900">
            Browse Jobs
        </h1>

        <p class="mt-2 text-slate-600">
            Find jobs that match your skills, location, and career goals.
        </p>

        <form method="GET" action="{{ route('jobs.index') }}" class="mt-8 rounded-2xl bg-white p-4 shadow-sm">
            <div class="grid gap-4 md:grid-cols-4">

                <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-input"
                    placeholder="Job title or keyword">

                <input type="text" name="location" value="{{ request('location') }}" class="form-input"
                    placeholder="Location">

                <select name="job_type" class="form-select">
                    <option value="">Job Type</option>
                    <option value="full-time" @selected(request('job_type') === 'full-time')>Full-time</option>
                    <option value="part-time" @selected(request('job_type') === 'part-time')>Part-time</option>
                    <option value="remote" @selected(request('job_type') === 'remote')>Remote</option>
                    <option value="internship" @selected(request('job_type') === 'internship')>Internship</option>
                </select>

                <button class="btn-primary w-full">
                    Search
                </button>

            </div>
        </form>
    </div>
</section>
