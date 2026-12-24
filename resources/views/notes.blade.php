<x-layout title="Notes" :description="'Notes by '.App\Models\Cv::current()->name.'.'">
    <div class="grid gap-3">
        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Notes</h1>

        @if ($notes->isEmpty())
            <p class="text-muted">No notes published yet.</p>
        @endif
    </div>

    @if ($notes->isNotEmpty())
        <ul class="mt-10 grid">
            @foreach ($notes as $note)
                <li class="grid gap-2 border-t border-line py-6 sm:grid-cols-[10rem_1fr] sm:gap-8">
                    <p class="font-mono text-sm text-muted tabular-nums sm:pt-1">
                        <time datetime="{{ $note->published_at->toDateString() }}">{{ $note->published_at->format('j M Y') }}</time>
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
