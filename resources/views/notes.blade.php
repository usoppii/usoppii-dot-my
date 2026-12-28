<x-layout title="Notes" :description="'Notes by '.App\Models\Cv::current()->name.'.'">
    <div class="grid gap-3">
        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Notes</h1>

        @if ($categories->isNotEmpty())
            <nav aria-label="Categories" class="font-mono text-sm">
                <ul class="flex flex-wrap gap-x-5">
                    <li>
                        <a href="{{ route('notes') }}" @if ($currentCategory === null) aria-current="page" @endif class="inline-flex min-h-10 items-center text-muted underline-offset-4 hover:text-accent hover:underline aria-[current=page]:text-ink aria-[current=page]:underline">All</a>
                    </li>
                    @foreach ($categories as $category)
                        @php($slug = Str::slug($category))
                        <li>
                            <a href="{{ route('notes', ['category' => $slug]) }}" @if ($currentCategory === $slug) aria-current="page" @endif class="inline-flex min-h-10 items-center text-muted underline-offset-4 hover:text-accent hover:underline aria-[current=page]:text-ink aria-[current=page]:underline">{{ $category }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif

        @if ($notes->isEmpty())
            @if ($currentCategory === null)
                <p class="text-muted">No notes published yet.</p>
            @else
                <p class="text-muted">No notes in this category. <a href="{{ route('notes') }}" class="text-accent underline underline-offset-4 hover:text-ink">See all notes</a></p>
            @endif
        @endif
    </div>

    @if ($notes->isNotEmpty())
        <ul class="mt-10 grid">
            @foreach ($notes as $note)
                <li class="grid gap-2 border-t border-line py-6 sm:grid-cols-[10rem_1fr] sm:gap-8">
                    <p class="grid content-start font-mono text-sm text-muted tabular-nums sm:pt-1">
                        <time datetime="{{ $note->published_at->toDateString() }}">{{ $note->published_at->format('j M Y') }}</time>
                        <span>{{ $note->reading_minutes }} min read</span>
                        @if ($note->category)
                            <span>{{ $note->category }}</span>
                        @endif
                    </p>

                    <article class="grid gap-2">
                        <h2 class="text-lg font-semibold text-balance">
                            <a href="{{ route('notes.show', $note) }}" class="underline-offset-4 hover:text-accent hover:underline">{{ $note->title }}</a>
                        </h2>
                        <p class="max-w-[60ch] text-pretty">{{ $note->summary }}</p>
                    </article>
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
