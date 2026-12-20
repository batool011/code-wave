<article class="pcard reveal" data-category="{{ $project->category }}">
    <a href="{{ route('projects.show', $project->slug) }}" class="pcard__link" aria-label="View {{ $project->title }}">
        <div class="pcard__media">
            @include('partials.project-visual', ['project' => $project])
            <span class="pcard__badge">{{ $project->category_label }}</span>
        </div>
        <div class="pcard__body">
            <div class="pcard__meta">{{ $project->client }} · {{ $project->year }}</div>
            <h3 class="pcard__title">{{ $project->title }}</h3>
            <p class="pcard__text">{{ $project->summary }}</p>
            <ul class="tags">
                @foreach ($project->tech ?? [] as $tech)
                    <li>{{ $tech }}</li>
                @endforeach
            </ul>
            <span class="pcard__more">View case study @include('partials.icon', ['name' => 'arrow'])</span>
        </div>
    </a>
</article>
