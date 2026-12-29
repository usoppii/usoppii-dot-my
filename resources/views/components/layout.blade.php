@props(['title', 'description', 'image' => null, 'type' => 'website'])

@php($cv = App\Models\Cv::current())
@php($photo = $cv->photo ? Storage::disk('public')->url($cv->photo) : null)

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <meta name="description" content="{{ $description }}">

        <title>{{ $title }} | {{ $cv->site_name }}</title>

        <link rel="icon" href="/favicon.ico" sizes="32x32">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="canonical" href="{{ url()->current() }}">

        {{-- Link previews in LinkedIn, WhatsApp, Slack and others. --}}
        <meta property="og:site_name" content="{{ $cv->site_name }}">
        <meta property="og:type" content="{{ $type }}">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:url" content="{{ url()->current() }}">
        @if ($image)
            <meta property="og:image" content="{{ $image }}">
            <meta property="og:image:alt" content="{{ $title }}">
            <meta name="twitter:card" content="summary_large_image">
        @elseif ($photo)
            <meta property="og:image" content="{{ $photo }}">
            <meta property="og:image:width" content="600">
            <meta property="og:image:height" content="600">
            <meta property="og:image:alt" content="{{ $cv->name }}">
            <meta name="twitter:card" content="summary">
        @else
            <meta property="og:image" content="{{ url(URL::signedRoute('share-card', ['title' => $title], absolute: false)) }}">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
            <meta property="og:image:alt" content="{{ $title }}">
            <meta name="twitter:card" content="summary_large_image">
        @endif

        @fonts
        @vite('resources/css/app.css')
    </head>
    <body class="flex min-h-dvh flex-col bg-paper font-sans text-ink antialiased">
        <a href="#content" class="sr-only focus:not-sr-only focus:p-4 print:hidden">Skip to content</a>

        @if (! $cv->is_published)
            <p class="bg-accent px-5 py-1.5 text-center font-mono text-sm text-paper print:hidden">
                Draft: only you can see this site. Publish it at <a href="{{ route('filament.admin.pages.cv') }}" class="underline underline-offset-4">Admin › CV</a>.
            </p>
        @endif

        <header class="border-b border-line print:hidden">
            <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-x-8 px-5 py-2 font-mono text-sm">
                <a href="{{ route('home') }}" class="inline-flex min-h-10 items-center font-semibold hover:text-accent">{{ $cv->site_name }}</a>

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

        <main id="content" tabindex="-1" class="mx-auto w-full max-w-4xl grow px-5 py-10 outline-none sm:py-14 print:max-w-none print:p-0">
            {{ $slot }}
        </main>

        <footer class="border-t border-line print:hidden">
            <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-x-8 gap-y-2 px-5 py-3 font-mono text-sm text-muted">
                <p>&copy; {{ date('Y') }} {{ $cv->site_name }}</p>

                <ul class="flex flex-wrap gap-x-6">
                    @foreach ($cv->links as $link)
                        @if ($link['url'])
                            <li>
                                <a href="{{ $link['url'] }}" class="inline-flex min-h-10 items-center underline-offset-4 hover:text-accent hover:underline">{{ $link['label'] }}</a>
                            </li>
                        @endif
                    @endforeach
                </ul>

                {{-- Credit and disclaimer from the admin CV page. The renderer cleans the HTML: no scripts or unsafe links. --}}
                @php($smallPrint = array_filter([$cv->footer_credit, $cv->footer_disclaimer], fn (?string $html): bool => filled(strip_tags($html ?? ''))))
                @if ($smallPrint)
                    <div class="grid w-full gap-1 border-t border-line py-3 font-sans text-xs text-pretty [&_a]:underline [&_a]:underline-offset-2 [&_a:hover]:text-accent">
                        @foreach ($smallPrint as $html)
                            <div>{!! Filament\Forms\Components\RichEditor\RichContentRenderer::make($html)->toHtml() !!}</div>
                        @endforeach
                    </div>
                @endif
            </div>
        </footer>
    </body>
</html>
