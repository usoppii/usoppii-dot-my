@php($cv = config('cv'))

<x-layout :title="$cv['title']" :description="$cv['summary']">
    <header class="grid gap-5">
        <div class="grid gap-1">
            <h1 class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl">{{ $cv['name'] }}</h1>
            <p class="font-mono text-muted">{{ $cv['title'] }}, {{ $cv['location'] }}</p>
        </div>

        <p class="max-w-[60ch] text-lg text-pretty">{{ $cv['summary'] }}</p>

        <dl class="grid font-mono text-sm">
            @foreach ($cv['links'] as $link)
                <div class="flex min-h-10 flex-wrap items-center gap-x-4">
                    <dt class="w-20 text-muted">{{ $link['label'] }}</dt>
                    <dd class="min-w-0 wrap-anywhere">
                        @if ($link['url'])
                            <a href="{{ $link['url'] }}" class="inline-flex min-h-10 items-center text-accent underline underline-offset-4 hover:text-ink">{{ $link['text'] }}</a>
                        @else
                            {{ $link['text'] }}
                        @endif
                    </dd>
                </div>
            @endforeach
        </dl>
    </header>

    <section class="mt-10 grid gap-4 border-t border-line pt-6 sm:grid-cols-[10rem_1fr] sm:gap-8">
        <h2 class="font-mono font-semibold">Experience</h2>

        <div class="grid gap-8">
            @foreach ($cv['experience'] as $job)
                <article class="grid gap-2">
                    <div>
                        <h3 class="font-semibold">{{ $job['role'] }}, {{ $job['company'] }}</h3>
                        <p class="font-mono text-sm text-muted tabular-nums">{{ $job['start'] }} to {{ $job['end'] }}</p>
                    </div>
                    <ul class="grid max-w-[60ch] list-disc gap-1 pl-5 text-pretty marker:text-muted">
                        @foreach ($job['highlights'] as $highlight)
                            <li>{{ $highlight }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-10 grid gap-4 border-t border-line pt-6 sm:grid-cols-[10rem_1fr] sm:gap-8">
        <h2 class="font-mono font-semibold">Skills</h2>

        <dl class="grid gap-4">
            @foreach ($cv['skills'] as $skill)
                <div>
                    <dt class="font-semibold">{{ $skill['group'] }}</dt>
                    <dd class="font-mono text-sm text-muted">{{ implode(', ', $skill['items']) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="mt-10 grid gap-4 border-t border-line pt-6 sm:grid-cols-[10rem_1fr] sm:gap-8">
        <h2 class="font-mono font-semibold">Education</h2>

        <div class="grid gap-6">
            @foreach ($cv['education'] as $study)
                <article>
                    <h3 class="font-semibold">{{ $study['qualification'] }}, {{ $study['school'] }}</h3>
                    <p class="font-mono text-sm text-muted tabular-nums">{{ $study['start'] }} to {{ $study['end'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</x-layout>
