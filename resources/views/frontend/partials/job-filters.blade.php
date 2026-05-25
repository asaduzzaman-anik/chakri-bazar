<div class="card sticky top-6">

    <h2 class="mb-5 text-lg font-bold text-slate-900">
        Filters
    </h2>

    <form method="GET" action="{{ route('jobs.index') }}" class="space-y-5">

        <div>
            <label class="form-label">Category</label>
            <select name="category" class="form-select">
                <option value="">All Categories</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label">Job Type</label>
            <select name="job_type" class="form-select">
                <option value="">Any Type</option>
                <option value="full-time" @selected(request('job_type') === 'full-time')>Full-time</option>
                <option value="part-time" @selected(request('job_type') === 'part-time')>Part-time</option>
                <option value="remote" @selected(request('job_type') === 'remote')>Remote</option>
                <option value="internship" @selected(request('job_type') === 'internship')>Internship</option>
            </select>
        </div>

        <div>
            <label class="form-label">Experience</label>
            <select name="experience" class="form-select">
                <option value="">Any Experience</option>
                <option value="Entry Level" @selected(request('experience') === 'Entry Level')>Entry Level</option>
                <option value="1-3 Years" @selected(request('experience') === '1-3 Years')>1-3 Years</option>
                <option value="3-5 Years" @selected(request('experience') === '3-5 Years')>3-5 Years</option>
                <option value="5+ Years" @selected(request('experience') === '5+ Years')>5+ Years</option>
            </select>
        </div>

        <button type="submit" class="btn-primary w-full">
            Apply Filters
        </button>

        <a href="{{ route('jobs.index') }}" class="btn-secondary w-full">
            Reset Filters
        </a>

    </form>
</div>
