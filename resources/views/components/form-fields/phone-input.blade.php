@props(['field' => []])

@php
    $label = $field['label'] ?? 'Phone Input';
    $placeholder = $field['placeholder'] ?? '+91 00000 00000';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
    <input
        type="tel"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all bg-white"
    />
</div>
