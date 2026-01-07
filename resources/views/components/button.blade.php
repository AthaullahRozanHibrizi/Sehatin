@props(['href' => null, 'type' => 'button', 'variant' => 'cta'])
@php
    $base = $variant === 'cta' ? 'btn btn-cta' : 'btn btn-outline-secondary';
@endphp
@if($href)
<a {{ $attributes->merge(['href' => $href, 'class' => $base ]) }}>{{ $slot }}</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class' => $base ]) }}>{{ $slot }}</button>
@endif
