@php($cv = App\Models\Cv::current())

<x-layout :title="$cv->title" :description="$cv->summary">
    <header @class(['grid gap-5', 'sm:grid-cols-[1fr_10rem] sm:gap-8 print:grid-cols-[1fr_7rem]' => $cv->photo])>
        @if ($cv->photo)
            @php($photoClasses = 'aspect-square w-full object-cover')
            <div class="grid w-24 content-start gap-2 sm:col-start-2 sm:row-start-1 sm:w-40 print:col-start-2 print:row-start-1 print:w-28">
                @if ($cv->photo_casual)
                    {{-- A mouse shows the casual photo on hover. resources/js/app.js switches it on tap. --}}
                    <button type="button" data-photo-swap aria-pressed="false" aria-label="Show casual photo" class="group relative block cursor-pointer overflow-hidden rounded-lg border border-line">
                        <img src="{{ Storage::disk('public')->url($cv->photo) }}" alt="{{ $cv->name }}" width="600" height="600" class="{{ $photoClasses }}">
                        <img src="{{ Storage::disk('public')->url($cv->photo_casual) }}" alt="" width="600" height="600" class="{{ $photoClasses }} absolute inset-0 opacity-0 group-hover:opacity-100 group-aria-pressed:opacity-100 motion-safe:transition-opacity motion-safe:duration-200 print:hidden">
                    </button>
                    <p aria-hidden="true" class="text-center font-mono text-xs text-muted print:hidden">
                        <span class="hidden [@media(hover:hover)]:inline">Hover me</span>
                        <span class="[@media(hover:hover)]:hidden">Tap me</span>
                    </p>
                @else
                    <img src="{{ Storage::disk('public')->url($cv->photo) }}" alt="{{ $cv->name }}" width="600" height="600" class="{{ $photoClasses }} rounded-lg border border-line">
                @endif
            </div>
        @endif

        <div class="grid content-start gap-5 sm:col-start-1 sm:row-start-1 print:col-start-1 print:row-start-1">
            <div class="grid gap-1">
                <h1 class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl">{{ $cv->name }}</h1>
                <p class="font-mono text-muted">{{ $cv->title }}@if ($cv->location), {{ $cv->location }}@endif</p>
            </div>

            <p class="max-w-[60ch] text-lg text-pretty">{{ $cv->summary }}</p>

            <dl class="grid font-mono text-sm">
                @foreach ($cv->links as $link)
                    <div class="flex min-h-10 flex-wrap items-center gap-x-4">
                        <dt class="w-20 text-muted">{{ $link['label'] }}</dt>
                        <dd class="min-w-0 wrap-anywhere">
                            @if ($link['url'])
                                <a href="{{ $link['url'] }}" class="print-url inline-flex min-h-10 items-center text-accent underline underline-offset-4 hover:text-ink">{{ $link['text'] }}</a>
                            @else
                                {{ $link['text'] }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>

            {{-- Shown by resources/js/app.js, so it never appears without JavaScript. --}}
            <p class="print:hidden">
                <button type="button" data-print hidden class="inline-flex min-h-10 items-center font-mono text-sm text-accent underline underline-offset-4 hover:text-ink">Print or save as PDF</button>
            </p>
        </div>
    </header>

    @if ($featuredProjects->isNotEmpty())
        <section class="mt-10 grid gap-4 border-t border-line pt-6 sm:grid-cols-[10rem_1fr] sm:gap-8">
            <h2 class="font-mono font-semibold">Selected projects</h2>

            <div class="grid gap-8">
                @foreach ($featuredProjects as $project)
                    <article class="grid gap-4 break-inside-avoid sm:grid-cols-[1fr_10rem]">
                        <div class="grid content-start gap-2">
                            <div>
                                <h3 class="font-semibold text-balance">
                                    <a href="{{ route('projects.show', $project) }}" class="print-url underline-offset-4 hover:text-accent hover:underline">{{ $project->title }}</a>
                                </h3>
                                @if ($project->year)
                                    <p class="font-mono text-sm text-muted tabular-nums">{{ $project->year }}</p>
                                @endif
                            </div>
                            <p class="max-w-[60ch] text-pretty">{{ $project->summary }}</p>
                            <x-project-details :project="$project" />
                        </div>

                        <x-project-thumbnail :project="$project" class="w-48 sm:w-full sm:pt-1" />
                    </article>
                @endforeach

                <p class="font-mono text-sm print:hidden">
                    <a href="{{ route('projects') }}" class="inline-flex min-h-10 items-center text-accent underline underline-offset-4 hover:text-ink">All projects</a>
                </p>
            </div>
        </section>
    @endif

    <section class="mt-10 grid gap-4 border-t border-line pt-6 sm:grid-cols-[10rem_1fr] sm:gap-8">
        <h2 class="font-mono font-semibold">Experience</h2>

        <div class="grid gap-8">
            @foreach ($cv->experience as $job)
                <article class="grid gap-2 break-inside-avoid">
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
            @foreach ($cv->skills as $skill)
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
            @foreach ($cv->education as $study)
                <article class="break-inside-avoid">
                    <h3 class="font-semibold">{{ $study['qualification'] }}, {{ $study['school'] }}</h3>
                    <p class="font-mono text-sm text-muted tabular-nums">{{ $study['start'] }} to {{ $study['end'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    @vite('resources/js/app.js')
</x-layout>
