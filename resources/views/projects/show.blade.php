<x-layout :title="$project->title" :description="$project->summary">
    <p class="font-mono text-sm">
        <a href="{{ route('projects') }}" class="inline-flex min-h-10 items-center text-muted underline-offset-4 hover:text-accent hover:underline">All projects</a>
    </p>

    <header class="mt-4 grid gap-3">
        <div class="grid gap-1">
            <h1 class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl">{{ $project->title }}</h1>
            @if ($project->year)
                <p class="font-mono text-muted tabular-nums">{{ $project->year }}</p>
            @endif
        </div>

        <p class="max-w-[60ch] text-lg text-pretty">{{ $project->summary }}</p>
        <x-project-details :project="$project" />
    </header>

    @if ($body)
        <div class="markdown mt-10 max-w-[68ch] border-t border-line pt-8">
            {!! $body !!}
        </div>
    @endif
</x-layout>
