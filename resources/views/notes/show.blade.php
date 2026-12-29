<x-layout :title="$note->title" :description="$note->summary" type="article">
    @unless ($note->is_published)
        <p class="mb-6 border-l-2 border-accent py-1 pl-3 font-mono text-sm text-muted print:hidden">Draft: visitors can't see this note.</p>
    @endunless

    <p class="font-mono text-sm">
        <a href="{{ route('notes') }}" class="inline-flex min-h-10 items-center text-muted underline-offset-4 hover:text-accent hover:underline">All notes</a>
    </p>

    <header class="mt-4 grid gap-1">
        <h1 class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl">{{ $note->title }}</h1>
        <p class="font-mono text-muted tabular-nums">
            @if ($note->published_at)
                <time datetime="{{ $note->published_at->toDateString() }}">{{ $note->published_at->format('j M Y') }}</time>
            @else
                Not dated yet
            @endif
            &middot; {{ $note->reading_minutes }} min read
            @if ($note->category)
                &middot; <a href="{{ route('notes', ['category' => Str::slug($note->category)]) }}" class="underline-offset-4 hover:text-accent hover:underline">{{ $note->category }}</a>
            @endif
        </p>
    </header>

    <x-markdown :text="$note->body" class="mt-10 max-w-[68ch] border-t border-line pt-8" />

    <x-neighbours route="notes.show" :previous="$newer" :next="$older" previous-label="Newer" next-label="Older" />
</x-layout>
