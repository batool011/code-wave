@extends('layouts.app')

@section('title', $project->title . ' — ' . setting('name', 'Code Wave'))
@section('description', $project->summary)

@section('content')

<section class="page-hero page-hero--project">
    <div class="page-hero__bg" aria-hidden="true"></div>
    <div class="container">
        <a href="{{ route('projects.index') }}" class="back-link">@include('partials.icon', ['name' => 'arrow-left']) All projects</a>
        <span class="eyebrow">{{ $project->category_label }} project</span>
        <h1 class="page-hero__title">{{ $project->title }}</h1>
        <p class="page-hero__lead">{{ $project->summary }}</p>
    </div>
</section>

<section class="section section--flush-top">
    <div class="container">
        <div class="case__media reveal">
            @include('partials.project-visual', ['project' => $project])
        </div>

        <div class="case">
            <div class="case__main reveal">
                <h2 class="case__heading">Overview</h2>
                <p class="case__text">{{ $project->description }}</p>

                <h2 class="case__heading">Key features</h2>
                <ul class="case__features">
                    @foreach ($project->features ?? [] as $feature)
                        <li>@include('partials.icon', ['name' => 'check']) {{ $feature }}</li>
                    @endforeach
                </ul>
            </div>

            <aside class="case__aside reveal">
                <dl class="case__facts">
                    <div><dt>Client</dt><dd>{{ $project->client }}</dd></div>
                    <div><dt>Year</dt><dd>{{ $project->year }}</dd></div>
                    <div><dt>Category</dt><dd>{{ $project->category_label }}</dd></div>
                    <div>
                        <dt>Tech stack</dt>
                        <dd>
                            <ul class="tags">
                                @foreach ($project->tech ?? [] as $tech)
                                    <li>{{ $tech }}</li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                </dl>
                <a href="{{ route('contact') }}" class="btn btn--primary btn--block">Build something similar</a>
            </aside>
        </div>

        @if ($next)
        <a href="{{ route('projects.show', $next->slug) }}" class="next-project reveal">
            <span class="next-project__label">Next project</span>
            <span class="next-project__title">{{ $next->title }} @include('partials.icon', ['name' => 'arrow'])</span>
        </a>
        @endif
    </div>
</section>

@if ($related->isNotEmpty())
<section class="section section--alt">
    <div class="container">
        <div class="section-head section-head--split reveal">
            <h2 class="section-title">More projects</h2>
            <a href="{{ route('projects.index') }}" class="btn btn--ghost">View all @include('partials.icon', ['name' => 'arrow'])</a>
        </div>
        <div class="projects-grid">
            @foreach ($related as $item)
                @include('partials.project-card', ['project' => $item])
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
