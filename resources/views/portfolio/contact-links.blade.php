<nav class="contact-links flex flex-wrap items-center gap-3" aria-label="{{ $label }}">
    <a class="pill" href="#selected-work">Work <span aria-hidden="true">↘</span></a>
    <a class="pill" href="#experience">Experience <span aria-hidden="true">↘</span></a>
    @if (config('portfolio.contact_email'))
        <a class="pill" href="mailto:{{ config('portfolio.contact_email') }}">Email {{ config('portfolio.name') }} <span aria-hidden="true">↗</span></a>
    @else
        <span class="text-sm text-neutral-600">Contact email coming soon</span>
    @endif
    @foreach (config('portfolio.profiles') as $platform => $url)
        <a class="pill" href="{{ $url }}" rel="me">{{ $platform }} <span aria-hidden="true">↗</span></a>
    @endforeach
</nav>
