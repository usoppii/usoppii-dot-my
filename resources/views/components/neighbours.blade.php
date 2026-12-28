@props(['route', 'previous', 'next', 'previousLabel' => 'Previous', 'nextLabel' => 'Next'])

{{-- Links to the items before and after this one in the public list. --}}
@if ($previous || $next)
    <nav aria-label="{{ $previousLabel }} and {{ Str::lower($nextLabel) }}" class="mt-16 grid gap-6 border-t border-line pt-6 sm:grid-cols-2 print:hidden">
        @if ($previous)
            <a href="{{ route($route, $previous) }}" rel="prev" class="group grid content-start gap-1">
                <span class="font-mono text-sm text-muted">{{ $previousLabel }}</span>
                <span class="font-semibold text-balance underline-offset-4 group-hover:text-accent group-hover:underline">{{ $previous->title }}</span>
            </a>
        @endif

        @if ($next)
            <a href="{{ route($route, $next) }}" rel="next" class="group grid content-start gap-1 sm:col-start-2 sm:text-right">
                <span class="font-mono text-sm text-muted">{{ $nextLabel }}</span>
                <span class="font-semibold text-balance underline-offset-4 group-hover:text-accent group-hover:underline">{{ $next->title }}</span>
            </a>
        @endif
    </nav>
@endif
