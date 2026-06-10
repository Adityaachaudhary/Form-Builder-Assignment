@props(['field' => []])

@php
    $label = $field['label'] ?? 'Section Title';
    $cssClass = $field['cssClass'] ?? '';
@endphp

<div class="field-wrap {{ $cssClass }}">
    <h2 class="text-xl font-bold text-gray-900" style="font-family:'Syne',sans-serif;">{{ $label }}</h2>
</div>
