@if (! request()->routeIs('contact'))
<section class="cta-band">
    <div class="container">
        <div class="cta-band__box reveal">
            <div>
                <h2 class="cta-band__title">Have an idea? Let's turn it into software.</h2>
                <p class="cta-band__text">Tell us about your project and get a free consultation and estimate.</p>
            </div>
            <div class="cta-band__actions">
                <a href="{{ route('contact') }}" class="btn btn--light">Get a free quote</a>
                <a href="https://wa.me/{{ setting('contact.whatsapp') }}" target="_blank" rel="noopener" class="btn btn--ghost-light">WhatsApp us</a>
            </div>
        </div>
    </div>
</section>
@endif

<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo-icon-light.png') }}" alt="" class="brand__icon" width="48" height="27">
                <span class="brand__text">
                    <span class="brand__name">CODE <span>WAVE</span></span>
                    <span class="brand__tag">{{ setting('tagline', 'Global Software Solutions') }}</span>
                </span>
            </a>
            <p class="footer__about">We design and build web platforms, mobile apps and business systems for companies that want software done right.</p>
            <div class="social">
                @foreach (setting('social', []) as $network => $url)
                    <a href="{{ $url }}" class="social__link" aria-label="{{ ucfirst($network) }}" target="_blank" rel="noopener">
                        @include('partials.icon', ['name' => $network])
                    </a>
                @endforeach
            </div>
        </div>

        <div>
            <h3 class="footer__title">Services</h3>
            <ul class="footer__list">
                @foreach ($footerServices ?? [] as $service)
                    <li><a href="{{ route('home') }}#services">{{ $service->title }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="footer__title">Company</h3>
            <ul class="footer__list">
                <li><a href="{{ route('home') }}#about">About us</a></li>
                <li><a href="{{ route('projects.index') }}">Our work</a></li>
                <li><a href="{{ route('home') }}#process">How we work</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>

        <div>
            <h3 class="footer__title">Get in touch</h3>
            <ul class="footer__list footer__list--contact">
                <li>@include('partials.icon', ['name' => 'mail']) <a href="mailto:{{ setting('contact.email') }}">{{ setting('contact.email') }}</a></li>
                <li>@include('partials.icon', ['name' => 'phone-call']) <a href="tel:{{ preg_replace('/\s+/', '', setting('contact.phone')) }}">{{ setting('contact.phone') }}</a></li>
                <li>@include('partials.icon', ['name' => 'pin']) <span>{{ setting('contact.location') }}</span></li>
            </ul>
        </div>
    </div>

    <div class="container footer__bottom">
        <p>&copy; {{ date('Y') }} {{ setting('name', 'Code Wave') }}. All rights reserved.</p>
        <a href="#main" class="footer__top">Back to top ↑</a>
    </div>
</footer>
