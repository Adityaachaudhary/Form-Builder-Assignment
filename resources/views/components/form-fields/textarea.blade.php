@props([
    'field' => [],
])

@php
    $label = $field['label'] ?? 'Text Area';
    $placeholder = $field['placeholder'] ?? 'Enter your message...';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
    $minChars = $field['minChars'] ?? null;
    $maxChars = $field['maxChars'] ?? null;
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
        @if($required)
            <span class="text-red-500 ml-0.5">*</span>
        @endif
    </label>
    <textarea
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        @if($minChars !== null) minlength="{{ $minChars }}" @endif
        @if($maxChars !== null) maxlength="{{ $maxChars }}" @endif
        rows="4"
        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all bg-white resize-none"
    ></textarea>
</div>
