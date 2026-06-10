@props(['field' => []])

@php $label = $field['label'] ?? 'Description text'; $cssClass = $field['cssClass'] ?? ''; @endphp
<div class="field-wrap {{ $cssClass }}">
    <p class="text-sm text-gray-500 leading-relaxed">{{ $label }}</p>
</div>
