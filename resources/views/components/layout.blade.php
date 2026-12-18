@props(['title', 'description'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <meta name="description" content="{{ $description }}">

        <title>{{ $title }} | {{ config('cv.name') }}</title>

        @fonts
        @vite('resources/css/app.css')
    </head>
    <body class="flex min-h-dvh flex-col bg-paper font-sans text-ink antialiased">
        <a href="#content" class="sr-only focus:not-sr-only focus:p-4">Skip to content</a>

        <header class="border-b border-line">
            <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-x-8 px-5 py-2 font-mono text-sm">
                <a href="{{ route('home') }}" class="inline-flex min-h-10 items-center font-semibold hover:text-accent">usoppii.my</a>

                <nav aria-label="Primary">
                    <ul class="flex gap-6">
                        @foreach (['home' => 'CV', 'projects' => 'Projects', 'notes' => 'Notes'] as $route => $label)
                            <li>
                                <a
                                    href="{{ route($route) }}"
                                    @if (request()->routeIs($route, "{$route}.*")) aria-current="page" @endif
                                    class="inline-flex min-h-10 items-center text-muted underline-offset-8 hover:text-accent aria-[current=page]:text-ink aria-[current=page]:underline"
                                >{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </div>
        </header>

        <main id="content" tabindex="-1" class="mx-auto w-full max-w-4xl grow px-5 py-10 outline-none sm:py-14">
            {{ $slot }}
        </main>

        <footer class="border-t border-line">
            <p class="mx-auto max-w-4xl px-5 py-5 font-mono text-sm text-muted">&copy; {{ date('Y') }} {{ config('cv.name') }}</p>
        </footer>
    </body>
</html>
