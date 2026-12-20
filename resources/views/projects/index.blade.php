@extends('layouts.app')

@section('title', 'Our Work — ' . setting('name', 'Code Wave'))
@section('description', 'Selected web, mobile and business-system projects built by Code Wave.')

@section('content')

<section class="page-hero">
    <div class="page-hero__bg" aria-hidden="true"></div>
    <div class="container">
        <span class="eyebrow">Portfolio</span>
        <h1 class="page-hero__title">Our <span class="text-gradient">work</span></h1>
        <p class="page-hero__lead">A selection of platforms, apps and systems we've designed and built for our clients.</p>
    </div>
</section>

<section class="section section--flush-top">
    <div class="container">
        <div class="filters" role="tablist" aria-label="Filter projects">
            <button class="filter is-active" data-filter="all" role="tab" aria-selected="true">All <span>{{ $projects->count() }}</span></button>
            @foreach ($categories as $key => $label)
                <button class="filter" data-filter="{{ $key }}" role="tab" aria-selected="false">
                    {{ $label }} <span>{{ $projects->where('category', $key)->count() }}</span>
                </button>
            @endforeach
        </div>

        @if ($projects->isEmpty())
            <p class="empty-state">No projects yet. Run <code>php artisan db:seed</code> to load the sample content.</p>
        @endif

        <div class="projects-grid" id="projectsGrid">
            @foreach ($projects as $project)
                @include('partials.project-card', ['project' => $project])
            @endforeach
        </div>
    </div>
</section>

@endsection
