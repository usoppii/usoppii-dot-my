<x-layout title="Projects" :description="'Projects by '.App\Models\Cv::current()->name.'.'">
    <div class="grid gap-3">
        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Projects</h1>

        @if ($projects->isEmpty())
            <p class="text-muted">No projects published yet.</p>
        @endif
    </div>

    @if ($projects->isNotEmpty())
        <ul class="mt-10 grid">
            @foreach ($projects as $project)
                <li class="grid gap-2 border-t border-line py-6 sm:grid-cols-[10rem_1fr_12rem] sm:gap-8">
                    <p class="font-mono text-sm text-muted tabular-nums sm:pt-1">{{ $project->year }}</p>

                    <article class="grid gap-2">
                        <h2 class="text-lg font-semibold text-balance">
                            <a href="{{ route('projects.show', $project) }}" class="underline-offset-4 hover:text-accent hover:underline">{{ $project->title }}</a>
                        </h2>
                        <p class="max-w-[60ch] text-pretty">{{ $project->summary }}</p>
                        <x-project-details :project="$project" />
                    </article>

                    <x-project-thumbnail :project="$project" class="w-48 sm:w-full sm:pt-1" />
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
