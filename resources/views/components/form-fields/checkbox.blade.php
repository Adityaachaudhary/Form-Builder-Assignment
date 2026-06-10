@props(['field' => []])

@php
    $label = $field['label'] ?? 'Checkboxes';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
    $options = $field['options'] ?? ['Option 1', 'Option 2', 'Option 3'];
    $fieldId = $field['id'] ?? 'checkbox_field';
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
    <div class="space-y-2">
        @foreach($options as $idx => $option)
        <label class="flex items-center gap-2.5 cursor-pointer group">
            <input
                type="checkbox"
                name="{{ $fieldId }}[]"
                value="{{ $option }}"
                class="w-4 h-4 accent-indigo-600 cursor-pointer rounded"
            />
            <span class="text-sm text-gray-700 group-hover:text-gray-900 transition-colors">{{ $option }}</span>
        </label>
        @endforeach
    </div>
</div>
