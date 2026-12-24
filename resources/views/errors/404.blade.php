<x-layout title="Page not found" description="This page does not exist.">
    <div class="grid gap-3">
        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Page not found</h1>
        <p class="max-w-[60ch] text-pretty text-muted">The address may be mistyped, or the page has moved or been taken down.</p>
        <p class="font-mono text-sm">
            <a href="{{ route('home') }}" class="inline-flex min-h-10 items-center text-accent underline underline-offset-4 hover:text-ink">Go to the CV</a>
        </p>
    </div>
</x-layout>
