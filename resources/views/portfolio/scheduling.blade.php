@extends('layouts.portfolio', [
    'title' => 'Intelligent Class Scheduling System for Tarlac Agricultural University',
    'description' => 'Academic project from Crisly Dela Cruz’s IT degree at Tarlac Agricultural University, with a 2022 copyright registration reference and an illustrative timetable.',
])

@section('content')
    <main class="reading-column py-12 sm:py-20">
        <a class="underline underline-offset-4" href="{{ route('home', absolute: false) }}#education">← Education</a>
        <article class="mt-12 space-y-8 text-lg leading-relaxed">
            <header>
                <p class="text-neutral-600">Academic project · 2022</p>
                <h1 class="my-5 text-4xl font-semibold tracking-tight sm:text-5xl">Intelligent Class Scheduling System for Tarlac Agricultural University</h1>
                <p>This project appears in {{ config('portfolio.name') }}’s BS in Information Technology portfolio at Tarlac Agricultural University.</p>
            </header>
            <section>
                <h2 class="mb-2 text-2xl font-semibold">What does the portfolio record?</h2>
                <p>The education record lists copyright registration <strong>No. 2022-1084</strong>, issued by the National Library of the Philippines in 2022.</p>
                @if (config('portfolio.scheduling_record_url'))
                    <a class="mt-3 inline-block underline underline-offset-4" href="{{ config('portfolio.scheduling_record_url') }}">View the registration record</a>
                @else
                    <p class="mt-3 text-neutral-600">A public copy of the registration record is pending.</p>
                @endif
            </section>
            <section class="border-l-2 border-neutral-300 pl-5">
                <h2 class="mb-2 text-2xl font-semibold">Illustrative scheduling example</h2>
                <p>Suppose two one-hour classes request the same lab at 9 am. An example scheduling rule reserves each room for one section per time slot. Moving the second class to 10 am resolves the conflict.</p>
                <table class="mt-4 w-full text-left text-base">
                    <caption class="mb-2 text-left font-semibold">Sample lab timetable</caption>
                    <thead><tr class="border-b"><th scope="col">Section</th><th scope="col">Room</th><th scope="col">Start</th></tr></thead>
                    <tbody>
                        <tr class="border-b"><td>IT 1A</td><td>Lab A</td><td>9 am</td></tr>
                        <tr><td>IT 1B</td><td>Lab A</td><td>10 am</td></tr>
                    </tbody>
                </table>
            </section>
            <p class="text-base text-neutral-600">Details of {{ config('portfolio.name') }}’s individual contribution and the system’s implementation are pending. The timetable illustrates the scheduling problem using sample data.</p>
        </article>
    </main>
@endsection
