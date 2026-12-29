@php
    $lines = ['$ php artisan launch', '> Building the CV... done', '> Adding projects... done', '> This site is coming soon.'];
    $delay = 300;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <meta name="robots" content="noindex">

        <title>{{ $siteName }}</title>

        <link rel="icon" href="/favicon.ico" sizes="32x32">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts
        @vite('resources/css/app.css')
    </head>
    <body class="grid min-h-dvh place-items-center bg-paper p-5 font-sans text-ink antialiased">
        <main class="grid gap-4">
            <h1 class="font-mono text-lg font-semibold">{{ $siteName }}</h1>

            {{-- Each line types out after the one before it. See .typing-line in resources/css/app.css. --}}
            <div class="rounded-lg border border-line px-5 py-4 font-mono text-sm leading-7">
                @foreach ($lines as $line)
                    @php($characters = mb_strlen($line))
                    <p class="flex">
                        <span @class([
                            'typing-line',
                            'text-accent' => $loop->first,
                            'text-muted' => ! $loop->first && ! $loop->last,
                        ]) style="--characters: {{ $characters }}; --delay: {{ $delay }}ms">{{ $line }}</span>
                        @if ($loop->last)
                            <span class="typing-cursor" style="--delay: {{ $delay }}ms" aria-hidden="true">_</span>
                        @endif
                    </p>
                    @php($delay += $characters * 35 + 250)
                @endforeach
            </div>
        </main>
    </body>
</html>
