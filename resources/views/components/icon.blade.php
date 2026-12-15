@props(['name', 'size' => 20])
@php [$type, $d] = config('icons.' . $name, ['s', '']); @endphp
<svg {{ $attributes->merge(['class' => 'icon']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" aria-hidden="true" focusable="false"
     @if ($type === 'f') fill="currentColor" @else fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" @endif><path d="{{ $d }}"/></svg>
