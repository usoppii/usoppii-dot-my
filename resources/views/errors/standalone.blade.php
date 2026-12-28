{{-- A frame for error pages that must work without the database or built files. --}}
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <meta name="robots" content="noindex">
        <title>@yield('title')</title>
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <style>
            :root { --paper: #f8f9f7; --ink: #1a201e; --muted: #56605c; --accent: #0b6655; }
            @media (prefers-color-scheme: dark) {
                :root { --paper: #141817; --ink: #e3e8e5; --muted: #9aa5a0; --accent: #7accb8; }
            }
            body { margin: 0; background: var(--paper); color: var(--ink); font: 1rem/1.6 system-ui, sans-serif; }
            main { max-width: 56rem; margin: 0 auto; padding: 4rem 1.25rem; }
            h1 { margin: 0 0 .75rem; font-size: 1.875rem; letter-spacing: -.02em; }
            p { max-width: 60ch; margin: 0 0 .75rem; color: var(--muted); }
            a { color: var(--accent); font-family: ui-monospace, monospace; font-size: .875rem; text-underline-offset: 4px; }
            a:hover { color: var(--ink); }
        </style>
    </head>
    <body>
        <main>
            @yield('content')
        </main>
    </body>
</html>
