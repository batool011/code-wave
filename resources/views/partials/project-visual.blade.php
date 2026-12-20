{{-- Shows the project screenshot if set, otherwise a styled device mockup --}}
@php($c = $project->colors)
<div class="pvisual pvisual--{{ $project->device ?? 'browser' }}" style="--c1: {{ $c[0] }}; --c2: {{ $c[1] }};">
    @if ($project->image)
        <img src="{{ asset($project->image) }}" alt="{{ $project->title }} screenshot" loading="lazy" class="pvisual__img">
    @elseif (($project->device ?: 'browser') === 'phone')
        <div class="mock-phone">
            <div class="mock-phone__notch"></div>
            <div class="mock-ui">
                <div class="mock-ui__bar"></div>
                <div class="mock-ui__search"></div>
                <div class="mock-ui__chips"><i></i><i></i><i></i></div>
                <div class="mock-ui__card"></div>
                <div class="mock-ui__row"><i></i><i></i></div>
                <div class="mock-ui__row"><i></i><i></i></div>
            </div>
        </div>
        <div class="mock-phone mock-phone--back">
            <div class="mock-ui">
                <div class="mock-ui__card mock-ui__card--tall"></div>
                <div class="mock-ui__row"><i></i><i></i></div>
            </div>
        </div>
    @else
        <div class="mock-browser">
            <div class="mock-browser__bar"><i></i><i></i><i></i><span></span></div>
            <div class="mock-browser__body">
                <div class="mock-side"><i></i><i></i><i></i><i></i></div>
                <div class="mock-main">
                    <div class="mock-hero"></div>
                    <div class="mock-grid"><i></i><i></i><i></i></div>
                    <div class="mock-lines"><i></i><i></i></div>
                </div>
            </div>
        </div>
    @endif
</div>
