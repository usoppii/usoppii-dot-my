@props(['text'])

<div {{ $attributes->class('markdown') }}>
    {!! Str::markdown($text, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}
</div>
