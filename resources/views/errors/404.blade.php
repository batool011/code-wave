@extends('layouts.app')

@section('title', 'Page not found — ' . setting('name', 'Code Wave'))

@section('content')
<section class="page-hero page-hero--error">
    <div class="page-hero__bg" aria-hidden="true"></div>
    <div class="container">
        <span class="error-code text-gradient">404</span>
        <h1 class="page-hero__title">This page drifted away</h1>
        <p class="page-hero__lead">The page you're looking for doesn't exist or has moved.</p>
        <div class="hero__actions">
            <a href="{{ route('home') }}" class="btn btn--primary">Back to home</a>
            <a href="{{ route('projects.index') }}" class="btn btn--ghost">See our work</a>
        </div>
    </div>
</section>
@endsection
