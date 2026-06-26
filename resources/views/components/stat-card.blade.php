@props(['value', 'label'])

<div {{ $attributes->merge(['class' => 'card']) }}>
    <div class="big">{{ $value }}</div>
    <div>{{ $label }}</div>
</div>
