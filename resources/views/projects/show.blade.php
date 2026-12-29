<x-layout
    :title="$project->title"
    :description="$project->summary"
    :image="$project->screenshots ? Storage::disk('public')->url($project->screenshots[0]['path']) : null"
    type="article"
>
    @unless ($project->is_published)
        <p class="mb-6 border-l-2 border-accent py-1 pl-3 font-mono text-sm text-muted print:hidden">Draft: visitors can't see this project.</p>
    @endunless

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

    @if ($project->screenshots)
        <div class="mt-10 grid gap-4 sm:grid-cols-2">
            @foreach ($project->screenshots as $screenshot)
                @php($url = Storage::disk('public')->url($screenshot['path']))
                <a href="{{ $url }}" data-screenshot @class(['block', 'sm:col-span-2' => $loop->first])>
                    <img
                        src="{{ $url }}"
                        alt="{{ $screenshot['alt'] }}"
                        @isset($screenshot['width']) width="{{ $screenshot['width'] }}" height="{{ $screenshot['height'] }}" @endisset
                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                        decoding="async"
                        class="aspect-video w-full border border-line bg-line/40 object-contain"
                    >
                </a>
            @endforeach
        </div>

        <dialog id="screenshot-viewer" aria-label="Screenshot" class="m-auto max-w-[95vw] bg-transparent p-0 backdrop:bg-black/85">
            <form method="dialog" class="flex justify-end">
                <button class="inline-flex min-h-10 items-center px-1 font-mono text-sm text-white underline underline-offset-4">Close</button>
            </form>
            <img alt="" class="h-auto max-h-[85dvh] w-auto max-w-full">
        </dialog>

        @vite('resources/js/app.js')
    @endif

    @if ($project->body)
        <x-markdown :text="$project->body" class="mt-10 max-w-[68ch] border-t border-line pt-8" />
    @endif

    <x-neighbours route="projects.show" :previous="$previous" :next="$next" />
</x-layout>
