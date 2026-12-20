@extends('layouts.app')

@section('title', 'Contact — ' . setting('name', 'Code Wave'))
@section('description', 'Tell us about your project and get a free consultation from Code Wave.')
@section('body_class', 'page-contact')

@section('content')

<section class="page-hero">
    <div class="page-hero__bg" aria-hidden="true"></div>
    <div class="container">
        <span class="eyebrow">Contact</span>
        <h1 class="page-hero__title">Let's build <span class="text-gradient">something great</span></h1>
        <p class="page-hero__lead">Share a few details about your project. We reply within one business day with next steps and a free estimate.</p>
    </div>
</section>

<section class="section section--flush-top">
    <div class="container contact">
        <aside class="contact__info reveal">
            <div class="info-card">
                <span class="info-card__icon">@include('partials.icon', ['name' => 'mail'])</span>
                <div><h3>Email</h3><a href="mailto:{{ setting('contact.email') }}">{{ setting('contact.email') }}</a></div>
            </div>
            <div class="info-card">
                <span class="info-card__icon">@include('partials.icon', ['name' => 'phone-call'])</span>
                <div><h3>Phone</h3><a href="tel:{{ preg_replace('/\s+/', '', setting('contact.phone')) }}">{{ setting('contact.phone') }}</a></div>
            </div>
            <div class="info-card">
                <span class="info-card__icon">@include('partials.icon', ['name' => 'whatsapp'])</span>
                <div><h3>WhatsApp</h3><a href="https://wa.me/{{ setting('contact.whatsapp') }}" target="_blank" rel="noopener">Chat with us</a></div>
            </div>
            <div class="info-card">
                <span class="info-card__icon">@include('partials.icon', ['name' => 'pin'])</span>
                <div><h3>Location</h3><p>{{ setting('contact.location') }}</p></div>
            </div>
            <div class="info-card">
                <span class="info-card__icon">@include('partials.icon', ['name' => 'clock'])</span>
                <div><h3>Working hours</h3><p>{{ setting('contact.hours') }}</p></div>
            </div>
        </aside>

        <div class="contact__form reveal">
            @if (session('success'))
                <div class="alert alert--success" role="status">
                    @include('partials.icon', ['name' => 'check']) {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert--error" role="alert">Please check the highlighted fields and try again.</div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="form" novalidate>
                @csrf

                {{-- honeypot --}}
                <div class="hp" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="form__row">
                    <div class="field @error('name') has-error @enderror">
                        <label for="name">Full name *</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name">
                        @error('name') <span class="field__error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field @error('email') has-error @enderror">
                        <label for="email">Email *</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email') <span class="field__error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form__row">
                    <div class="field @error('phone') has-error @enderror">
                        <label for="phone">Phone</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel">
                        @error('phone') <span class="field__error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field @error('company') has-error @enderror">
                        <label for="company">Company</label>
                        <input id="company" name="company" type="text" value="{{ old('company') }}" autocomplete="organization">
                        @error('company') <span class="field__error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form__row">
                    <div class="field">
                        <label for="service">Service needed</label>
                        <select id="service" name="service">
                            <option value="">Select a service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->title }}" @selected(old('service') === $service->title)>{{ $service->title }}</option>
                            @endforeach
                            <option value="Other" @selected(old('service') === 'Other')>Other</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="budget">Estimated budget</label>
                        <select id="budget" name="budget">
                            <option value="">Select a range</option>
                            @foreach (['Under $1,000', '$1,000 – $5,000', '$5,000 – $15,000', '$15,000+', 'Not sure yet'] as $range)
                                <option value="{{ $range }}" @selected(old('budget') === $range)>{{ $range }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field @error('message') has-error @enderror">
                    <label for="message">Project details *</label>
                    <textarea id="message" name="message" rows="6" required placeholder="What are you building, who is it for, and when do you need it?">{{ old('message') }}</textarea>
                    @error('message') <span class="field__error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn--primary btn--block">Send message @include('partials.icon', ['name' => 'arrow'])</button>
                <p class="form__note">We'll never share your details with anyone.</p>
            </form>
        </div>
    </div>
</section>

@endsection
