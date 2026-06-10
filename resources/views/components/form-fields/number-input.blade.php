@props(['field' => []])

@php
    $label = $field['label'] ?? 'Number Input';
    $placeholder = $field['placeholder'] ?? 'Enter a number...';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
    $defaultValue = $field['defaultValue'] ?? '';
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
    <input
        type="number"
        placeholder="{{ $placeholder }}"
        value="{{ $defaultValue }}"
        @if($required) required @endif
        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all bg-white"
    />
</div>
