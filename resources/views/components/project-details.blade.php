@props(['project'])

{{-- Tech list and links, shared by the project list and a project's own page. --}}
@if ($project->tech)
    <p class="font-mono text-sm text-muted">{{ implode(', ', $project->tech) }}</p>
@endif

@if ($project->live_url || $project->repo_url)
    <p class="flex flex-wrap gap-x-6 font-mono text-sm">
        @if ($project->live_url)
            <a href="{{ $project->live_url }}" class="print-url inline-flex min-h-10 items-center text-accent underline underline-offset-4 hover:text-ink">Live site</a>
        @endif
        @if ($project->repo_url)
            <a href="{{ $project->repo_url }}" class="print-url inline-flex min-h-10 items-center text-accent underline underline-offset-4 hover:text-ink">Code</a>
        @endif
    </p>
@endif
