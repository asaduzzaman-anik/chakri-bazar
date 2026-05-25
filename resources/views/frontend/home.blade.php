@extends('layouts.app')

@section('title', 'ChakriBazar - Find Your Next Job')

@section('content')

    {{-- Navbar --}}
    @include('frontend.partials.navbar')

    {{-- Hero --}}
    @include('frontend.partials.hero')

    {{-- Popular Categories --}}
    @include('frontend.partials.categories')

    {{-- Featured Jobs --}}
    @include('frontend.partials.featured-jobs')

    {{-- Footer --}}
    @include('frontend.partials.footer')

@endsection
