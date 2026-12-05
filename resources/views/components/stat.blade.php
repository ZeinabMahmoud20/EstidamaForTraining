@props(['label', 'value', 'icon' => 'fa-chart-simple', 'tone' => '', 'animate' => false])
@php($numeric = $animate && is_numeric($value))
<div {{ $attributes->merge(['class' => 'card stat' . ($tone ? ' stat--' . $tone : '') . ($animate ? ' stat--animated' : '')]) }}>
    @if ($animate)<span class="stat__glow" aria-hidden="true"></span>@endif
    <div class="stat__icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></div>
    <div class="stat__body">
        <div class="stat__value" @if ($numeric) data-count="{{ $value }}" @endif>{{ $value }}</div>
        <div class="stat__label">{{ $label }}</div>
    </div>
</div>
