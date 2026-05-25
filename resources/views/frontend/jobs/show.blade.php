@extends('layouts.app')

@section('title', 'Laravel Developer - ChakriBazar')

@section('content')

    <section class="bg-slate-100">
        <div class="mx-auto max-w-7xl px-6 py-10">
            <span class="badge-success">Full-time</span>

            <h1 class="mt-4 text-3xl font-bold text-slate-900">
                Laravel Developer
            </h1>

            <p class="mt-2 text-slate-600">
                TechSoft BD · Dhaka, Bangladesh
            </p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-6 py-10 lg:grid-cols-3">

        {{-- Main Content --}}
        <main class="space-y-6 lg:col-span-2">

            <div class="card">
                <h2 class="mb-4 text-xl font-bold text-slate-900">
                    Job Description
                </h2>

                <p class="leading-7 text-slate-600">
                    We are looking for a Laravel Developer who can build and maintain
                    modern web applications using Laravel, Blade, MySQL, and Tailwind CSS.
                </p>
            </div>

            <div class="card">
                <h2 class="mb-4 text-xl font-bold text-slate-900">
                    Responsibilities
                </h2>

                <ul class="list-disc space-y-2 pl-5 text-slate-600">
                    <li>Develop and maintain Laravel applications.</li>
                    <li>Build reusable Blade components and layouts.</li>
                    <li>Work with MySQL databases and REST APIs.</li>
                    <li>Collaborate with designers and project managers.</li>
                </ul>
            </div>

            <div class="card">
                <h2 class="mb-4 text-xl font-bold text-slate-900">
                    Requirements
                </h2>

                <ul class="list-disc space-y-2 pl-5 text-slate-600">
                    <li>Good knowledge of PHP and Laravel.</li>
                    <li>Experience with Blade and Tailwind CSS.</li>
                    <li>Understanding of database relationships.</li>
                    <li>Basic Git and deployment knowledge.</li>
                </ul>
            </div>

        </main>

        {{-- Sidebar --}}
        <aside class="space-y-6">

            <div class="card">
                <h2 class="mb-4 text-lg font-bold text-slate-900">
                    Job Overview
                </h2>

                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-slate-500">Salary</p>
                        <p class="font-semibold text-slate-900">৳35k - ৳60k</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Location</p>
                        <p class="font-semibold text-slate-900">Dhaka</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Experience</p>
                        <p class="font-semibold text-slate-900">1-3 Years</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Deadline</p>
                        <p class="font-semibold text-slate-900">30 June 2026</p>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    <a href="#" class="btn-primary w-full">Apply Now</a>
                    <button class="btn-secondary w-full">Save Job</button>
                </div>
            </div>

            <div class="card">
                <h2 class="mb-4 text-lg font-bold text-slate-900">
                    Company Info
                </h2>

                <p class="font-semibold text-slate-900">
                    TechSoft BD
                </p>

                <p class="mt-2 text-sm text-slate-600">
                    A software company building business automation and web applications.
                </p>

                <a href="#" class="mt-4 inline-block text-sm font-semibold text-blue-600">
                    View Company Profile
                </a>
            </div>

        </aside>

    </section>

@endsection
