@extends('layouts.portfolio', [
    'title' => config('portfolio.name'),
    'subtitle' => config('portfolio.role'),
    'description' => config('portfolio.name').' is a freelance AI engineer building AI applications and automating workflows. Explore project studies in retrieval, competitive research, and automation.',
])

@push('structured-data')
    @if (config('portfolio.search_console_token'))
        <meta name="google-site-verification" content="{{ config('portfolio.search_console_token') }}">
    @endif
    @php
        $profileUrl = \App\PortfolioUrl::forRoute('home');
        $profile = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'url' => $profileUrl,
            'mainEntity' => array_filter([
                '@type' => 'Person',
                '@id' => $profileUrl.'#profile-name',
                'name' => config('portfolio.name'),
                'jobTitle' => config('portfolio.role'),
                'image' => $profileUrl.'images/portfolio/cris.webp',
                'sameAs' => array_values(config('portfolio.profiles')),
            ]),
        ];
    @endphp
    <script type="application/ld+json">{!! \Illuminate\Support\Js::encode($profile) !!}</script>
@endpush

@section('content')
        <a href="#selected-work" class="skip-link">Skip to selected work</a>
        <main id="top">
            <section class="hero" aria-labelledby="profile-name">
                <div class="hero-intro">
                    <div class="bio">
                        <header class="identity">
                            <h1 id="profile-name">
                                {{ config('portfolio.name') }}
                                <span class="profile-role">{{ config('portfolio.role') }}</span>
                            </h1>
                            <div class="mt-3 flex flex-nowrap items-center justify-center gap-x-4 md:justify-start">
                                <img src="{{ asset('images/portfolio/logo_python.png') }}" alt="Python" class="block h-10 w-auto object-contain">
                                <img src="{{ asset('images/portfolio/logo_rust.png') }}" alt="Rust" class="block h-10 w-auto object-contain">
                                <img src="{{ asset('images/portfolio/langchain.png') }}" alt="LangChain" class="block h-10 w-auto object-contain">
                            </div>
                        </header>
                        <div class="bio-copy">
                            <p>I'm {{ config('portfolio.name') }}, a freelance AI engineer. I build AI applications, integrate them into existing tools, and automate manual workflows.</p>
                            <p>I started freelance software development in 2021 and moved into AI engineering in 2024. The projects below explore how teams can check an answer, research a market, and review an automated decision.</p>
                        </div>
                        @include('portfolio.contact-links', ['label' => 'Portfolio links'])
                    </div>
                    <div class="intro-portrait">
                        <div class="intro-note handwriting" aria-hidden="true">
                            <span>Let me<br>introduce<br>myself</span>
                            <svg viewBox="0 0 106 56" fill="none">
                                <path d="M3 44c21 6 58-3 85-31M73 14c6-1 13-3 20-6 0 6-1 12-3 19" stroke="currentColor" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <button class="portrait-button" type="button" data-play-intro aria-label="Play {{ config('portfolio.name') }}’s introduction" aria-haspopup="dialog">
                            <img src="{{ asset('images/portfolio/cris.webp') }}" alt="{{ config('portfolio.name') }} smiling and waving from the studio" width="800" height="800" fetchpriority="high">
                            <span class="play-disc" aria-hidden="true">
                                <svg viewBox="0 0 32 36" fill="currentColor"><path d="M4 3.1c0-2.3 2.5-3.6 4.4-2.4l22 14.9c1.8 1.2 1.8 3.7 0 4.9l-22 14.8C6.5 36.5 4 35.2 4 33Z"/></svg>
                            </span>
                        </button>
                    </div>
                </div>

                <div class="project-reel" data-project-reel>
                    <div class="reel-track" aria-hidden="true">
                        @for ($copy = 0; $copy < 2; $copy++)
                            <div class="reel-group">
                                @foreach (['defense', 'rag', 'analysis', 'automation'] as $kind)
                                    <a class="reel-tile" href="#{{ config('portfolio.projects.'.$kind.'.id') }}" tabindex="-1" aria-label="{{ config('portfolio.projects.'.$kind.'.type') }}">
                                        @include('portfolio.preview', ['kind' => $kind])
                                    </a>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                    <button type="button" class="reel-toggle round-action" data-reel-toggle aria-label="Pause gallery motion" title="Pause gallery motion">
                        <svg class="pause-glyph" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="3" y="2" width="4" height="12" rx="1"/><rect x="9" y="2" width="4" height="12" rx="1"/></svg>
                        <svg class="play-glyph" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 2v12l10-6Z"/></svg>
                    </button>
                </div>
                <div class="read-cue">
                    <a href="#selected-work">Scroll to read more <span aria-hidden="true">↓</span></a>
                </div>
            </section>

            <section id="selected-work" class="work-section" aria-labelledby="work-title">
                <h2 id="work-title" class="section-title handwriting">Selected work</h2>
                @foreach (config('portfolio.projects') as $kind => $project)
                    <article id="{{ $project['id'] }}" class="case-study" aria-labelledby="{{ $project['id'] }}-title">
                        <div class="reading-column">
                            <header class="case-heading">
                                <div class="brand-lockup brand-{{ $kind }}">
                                    <span class="brand-icon" aria-hidden="true">{{ $project['mark'] }}</span>
                                    {{ $project['brand'] }}
                                </div>
                                <span class="year-tag">{{ $project['year'] }}</span>
                            </header>
                            <h3 id="{{ $project['id'] }}-title">{{ $project['headline'] }}</h3>
                            <p>{{ $project['overview'] }}</p>
                            <a class="mt-4 inline-block font-semibold underline underline-offset-4" href="{{ route('work.'.$kind, absolute: false) }}">Read the {{ $project['brand'] }} case study <span aria-hidden="true">→</span></a>
                        </div>
                        <figure class="case-figure">
                            <div class="case-art" role="img" aria-label="{{ $project['caption'] }}">
                                @include('portfolio.preview', ['kind' => $kind])
                            </div>
                        </figure>
                    </article>
                @endforeach
            </section>

            <div class="resume-grid mx-auto grid max-w-[912px] gap-y-24 px-(--gutter) lg:max-w-[1240px] lg:grid-cols-2 lg:gap-x-12">
                <section id="experience" class="experience" aria-labelledby="experience-title">
                    <h2 id="experience-title" class="section-title handwriting">Work Experience</h2>
                    <ol>
                        @foreach (config('portfolio.experience') as $position)
                            <li class="experience-row">
                                <strong>{{ $position['years'] }}</strong>
                                <div>
                                    <h3>{{ $position['role'] }}</h3>
                                    <strong>{{ $position['studio'] }}</strong>
                                    <p>{{ $position['description'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>

                <section id="education" class="experience" aria-labelledby="education-title">
                    <h2 id="education-title" class="section-title handwriting">Education</h2>
                    <ol>
                        @foreach (config('portfolio.education') as $entry)
                            <li class="experience-row grid-cols-[minmax(0,1fr)_auto]">
                                <strong class="self-center">{{ $entry['years'] }}</strong>
                                <img src="{{ asset('images/portfolio/'.$entry['logo']) }}" alt="" width="64" height="64" loading="lazy" class="size-14 object-contain drop-shadow-md sm:size-16">
                                <div class="col-span-2">
                                    <h3>{{ $entry['title'] }}</h3>
                                    <strong class="mt-2 block">{{ $entry['school'] }}</strong>
                                    <h4 class="mt-4 font-semibold">{{ $entry['heading'] }}</h4>
                                    <ul class="mt-1 list-disc space-y-1 pl-5">
                                        @foreach ($entry['items'] as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                    @isset($entry['project_route'])
                                        <h4 class="mt-4 font-semibold">Academic project</h4>
                                        <a class="mt-1 inline-block underline underline-offset-4" href="{{ route($entry['project_route'], absolute: false) }}">{{ $entry['project_title'] }}</a>
                                    @endisset
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>
        </main>
        <footer class="page-footer text-center">
            @if (config('portfolio.contact_email') || config('portfolio.profiles'))
                <p class="handwriting">Want to chat? Say hi!</p>
            @endif
            @include('portfolio.contact-links', ['label' => 'Footer links'])
            <small>© {{ config('portfolio.name') }} {{ now()->year }}</small>
        </footer>
        <a class="back-to-top pill" data-back-to-top href="#top" hidden>Back to top <span aria-hidden="true">↑</span></a>
        @include('portfolio.intro')
@endsection
