<x-layout :title="$note->title" :description="$note->summary" type="article">
    <p class="font-mono text-sm">
        <a href="{{ route('notes') }}" class="inline-flex min-h-10 items-center text-muted underline-offset-4 hover:text-accent hover:underline">All notes</a>
    </p>

    <header class="mt-4 grid gap-1">
        <h1 class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl">{{ $note->title }}</h1>
        <p class="font-mono text-muted tabular-nums">
            <time datetime="{{ $note->published_at->toDateString() }}">{{ $note->published_at->format('j M Y') }}</time>
        </p>
    </header>

    <x-markdown :text="$note->body" class="mt-10 max-w-[68ch] border-t border-line pt-8" />
</x-layout>
