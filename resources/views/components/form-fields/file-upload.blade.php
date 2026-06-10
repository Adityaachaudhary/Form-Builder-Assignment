@props(['field' => []])

@php
    $label = $field['label'] ?? 'File Upload';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
    <div class="border-2 border-dashed border-gray-200 rounded-lg px-4 py-4 text-center hover:border-indigo-400 hover:bg-indigo-50/30 transition-all cursor-pointer group">
        <p class="text-sm text-gray-400 group-hover:text-indigo-500 transition-colors">⬆ Click or drag file to upload</p>
        <input type="file" @if($required) required @endif class="sr-only" />
    </div>
</div>
