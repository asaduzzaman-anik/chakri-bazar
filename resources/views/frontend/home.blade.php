@extends('frontend.layouts.app')

@section('title', 'ChakriBazar - Find Your Next Job')

@section('content')

    {{-- Hero --}}
    @include('frontend.partials.hero')

    {{-- Popular Categories --}}
    @include('frontend.partials.categories')

    {{-- Featured Jobs --}}
    @include('frontend.partials.featured-jobs')

@endsection
