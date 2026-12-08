@extends('layouts.portfolio', ['title' => $project['headline'], 'description' => $project['overview']])

@section('content')
    <main class="py-12 sm:py-20">
        <article>
            <header class="reading-column">
                <a class="underline underline-offset-4" href="{{ route('home', absolute: false) }}#{{ $project['id'] }}">← Selected work</a>
                <p class="mt-12 text-neutral-600">Concept study · {{ $project['year'] }} · {{ config('portfolio.name') }}</p>
                <h1 class="my-5 text-4xl font-semibold tracking-tight sm:text-5xl">{{ $project['headline'] }}</h1>
                <p>{{ $project['overview'] }}</p>
            </header>
            <figure class="case-figure">
                <div class="case-art" role="img" aria-label="{{ $project['caption'] }}">
                    @include('portfolio.preview', ['kind' => $kind])
                </div>
                <figcaption>{{ $project['caption'] }}. Illustrative data.</figcaption>
            </figure>
            <div class="reading-column space-y-8 text-lg leading-relaxed">
                <section>
                    <h2 class="mb-2 text-2xl font-semibold">Design approach</h2>
                    <p>{{ $project['approach'] }}</p>
                </section>
                <section>
                    <h2 class="mb-2 text-2xl font-semibold">{{ $project['detail'] }}</h2>
                    <p>{{ $project['reflection'] }}</p>
                </section>
                <section class="border-l-2 border-neutral-300 pl-5">
                    <h2 class="mb-2 text-2xl font-semibold">Illustrative example</h2>
                    <p class="mb-2 font-semibold">{{ $project['example_question'] }}</p>
                    <p>{{ $project['example_answer'] }}</p>
                    @isset($project['example_sources'])
                        <details class="mt-4">
                            <summary class="cursor-pointer font-semibold">Read the sample source passages</summary>
                            <dl class="mt-3 space-y-3">
                                @foreach ($project['example_sources'] as $source => $passage)
                                    <div>
                                        <dt class="font-semibold">{{ $source }}</dt>
                                        <dd>“{{ $passage }}”</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </details>
                    @endisset
                </section>
            </div>
        </article>
    </main>
@endsection
