<header class="nav" id="nav">
    <div class="container nav__inner">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ setting('name', 'Code Wave') }} home">
            <img src="{{ asset('images/logo-icon-light.png') }}" alt="" class="brand__icon" width="48" height="27">
            <span class="brand__text">
                <span class="brand__name">CODE <span>WAVE</span></span>
                <span class="brand__tag">{{ setting('tagline', 'Global Software Solutions') }}</span>
            </span>
        </a>

        <nav class="nav__menu" id="navMenu" aria-label="Main">
            <a href="{{ route('home') }}#services" class="nav__link">Services</a>
            <a href="{{ route('home') }}#process" class="nav__link">Process</a>
            <a href="{{ route('projects.index') }}" class="nav__link {{ request()->routeIs('projects.*') ? 'is-active' : '' }}">Work</a>
            <a href="{{ route('home') }}#about" class="nav__link">About</a>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm nav__cta">Start a project</a>
        </nav>

        <button class="nav__toggle" id="navToggle" aria-label="Open menu" aria-expanded="false" aria-controls="navMenu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
