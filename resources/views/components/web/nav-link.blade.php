@props(['active' => false])

@php
$classes = 'inline-flex items-center px-3 py-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none ';

if ($active) {
    $classes .= 'text-white border-b-2 border-teal-400';
} else {
    $classes .= 'text-gray-400 hover:text-white hover:border-b-2 hover:border-gray-500';
}
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>