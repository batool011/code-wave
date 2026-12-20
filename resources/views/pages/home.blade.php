@extends('layouts.app')

@section('body_class', 'page-home')

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero">
    <div class="hero__bg" aria-hidden="true">
        <div class="hero__glow hero__glow--1"></div>
        <div class="hero__glow hero__glow--2"></div>
        <svg class="hero__waves" viewBox="0 0 1440 600" preserveAspectRatio="none">
            <path d="M0 420 C 360 300, 720 560, 1080 380 S 1440 300, 1440 300" />
            <path d="M0 470 C 380 360, 700 600, 1100 430 S 1440 360, 1440 360" />
            <path d="M0 520 C 400 420, 760 640, 1120 480 S 1440 420, 1440 420" />
        </svg>
        <div class="hero__grid"></div>
    </div>

    <div class="container hero__inner">
        <div class="hero__content">
            <span class="eyebrow"><span class="eyebrow__dot"></span>{{ setting('hero.eyebrow') }}</span>
            <h1 class="hero__title">
                We build software that <span class="text-gradient">moves your business</span> forward.
            </h1>
            <p class="hero__subtitle">{{ setting('hero.subtitle') }}</p>
            <div class="hero__actions">
                <a href="{{ route('contact') }}" class="btn btn--primary">Start your project @include('partials.icon', ['name' => 'arrow'])</a>
                <a href="{{ route('projects.index') }}" class="btn btn--ghost">See our work</a>
            </div>
            <ul class="hero__trust">
                <li>@include('partials.icon', ['name' => 'check']) Free consultation</li>
                <li>@include('partials.icon', ['name' => 'check']) Fixed, clear quotes</li>
                <li>@include('partials.icon', ['name' => 'check']) Support after launch</li>
            </ul>
        </div>

        <div class="hero__visual" aria-hidden="true">
            <div class="hero__orb">
                <img src="{{ asset('images/logo-icon-light.png') }}" alt="" class="hero__logo">
            </div>
            <div class="code-card">
                <div class="code-card__bar"><i></i><i></i><i></i><span>Project.php</span></div>
<pre class="code-card__body"><code><span class="k">class</span> <span class="c">Project</span> <span class="k">extends</span> <span class="c">Idea</span>
{
    <span class="k">public function</span> <span class="f">launch</span>()
    {
        <span class="k">return</span> <span class="v">$this</span>-><span class="f">design</span>()
            -><span class="f">build</span>()
            -><span class="f">ship</span>(<span class="s">'on time'</span>);
    }
}</code></pre>
            </div>
            <div class="float-chip float-chip--1">@include('partials.icon', ['name' => 'phone']) Flutter apps</div>
            <div class="float-chip float-chip--2">@include('partials.icon', ['name' => 'code']) Laravel platforms</div>
        </div>
    </div>

    <div class="container">
        <div class="stats reveal">
            @foreach (setting('stats', []) as $stat)
                <div class="stat">
                    <div class="stat__value"><span data-count="{{ $stat['value'] }}">0</span>{{ $stat['suffix'] }}</div>
                    <div class="stat__label">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= SERVICES ================= --}}
<section class="section" id="services">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">What we do</span>
            <h2 class="section-title">Services built around your goals</h2>
            <p class="section-lead">From the first sketch to the app store — one team covering design, development and long-term support.</p>
        </div>

        <div class="services">
            @foreach ($services as $service)
                <article class="service reveal">
                    <div class="service__icon">@include('partials.icon', ['name' => $service->icon])</div>
                    <h3 class="service__title">{{ $service->title }}</h3>
                    <p class="service__text">{{ $service->text }}</p>
                    <ul class="service__points">
                        @foreach ($service->points ?? [] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= FEATURED WORK ================= --}}
<section class="section section--alt" id="work">
    <div class="container">
        <div class="section-head section-head--split reveal">
            <div>
                <span class="eyebrow">Selected work</span>
                <h2 class="section-title">Projects we're proud of</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn--ghost">All projects @include('partials.icon', ['name' => 'arrow'])</a>
        </div>

        <div class="projects-grid">
            @foreach ($featured as $project)
                @include('partials.project-card', ['project' => $project])
            @endforeach
        </div>
    </div>
</section>

{{-- ================= PROCESS ================= --}}
<section class="section" id="process">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">How we work</span>
            <h2 class="section-title">A clear process, from idea to launch</h2>
            <p class="section-lead">No black boxes. You know what's happening, what's next and what it costs at every step.</p>
        </div>

        <ol class="process">
            @foreach (setting('process', []) as $i => $step)
                <li class="process__step reveal">
                    <span class="process__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="process__title">{{ $step['title'] }}</h3>
                    <p class="process__text">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ================= ABOUT / WHY US ================= --}}
<section class="section section--alt" id="about">
    <div class="container about">
        <div class="about__intro reveal">
            <span class="eyebrow">Why Code Wave</span>
            <h2 class="section-title">Engineering partners, not just developers</h2>
            <p class="section-lead">We're a team of software engineers and designers who care about the details: how your product feels, how fast it loads and how easy it is to grow. We work with startups, restaurants, agencies and established companies across the region and beyond.</p>
            <a href="{{ route('contact') }}" class="btn btn--primary">Talk to our team @include('partials.icon', ['name' => 'arrow'])</a>
        </div>

        <div class="why">
            @foreach (setting('why', []) as $item)
                <div class="why__item reveal">
                    <span class="why__check">@include('partials.icon', ['name' => 'check'])</span>
                    <div>
                        <h3 class="why__title">{{ $item['title'] }}</h3>
                        <p class="why__text">{{ $item['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= TECH STACK ================= --}}
<section class="section section--tight">
    <div class="container">
        <p class="tech__label reveal">Technologies we work with</p>
        <div class="marquee" aria-label="Technologies">
            <div class="marquee__track">
                @foreach (array_merge(setting('tech', []), setting('tech', [])) as $tech)
                    <span class="marquee__item">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection
