@props(['project'])

{{-- A project's first screenshot, linking to its page. Hidden from screen readers and keyboard, as the title already links there. --}}
@if ($project->screenshots)
    @php($screenshot = $project->screenshots[0])
    <a href="{{ route('projects.show', $project) }}" tabindex="-1" aria-hidden="true" {{ $attributes->class(['block print:hidden']) }}>
        <img
            src="{{ Storage::disk('public')->url($screenshot['path']) }}"
            alt=""
            @isset($screenshot['width']) width="{{ $screenshot['width'] }}" height="{{ $screenshot['height'] }}" @endisset
            loading="lazy"
            decoding="async"
            class="aspect-video w-full border border-line bg-line/40 object-contain"
        >
    </a>
@endif
