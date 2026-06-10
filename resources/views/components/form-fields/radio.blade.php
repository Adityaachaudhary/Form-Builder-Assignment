@props(['field' => [], 'fieldId' => 'radio_field'])

@php
    $label = $field['label'] ?? 'Radio Buttons';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
    $options = $field['options'] ?? ['Option 1', 'Option 2', 'Option 3'];
    $groupName = $field['id'] ?? $fieldId;
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
    <div class="space-y-2">
        @foreach($options as $option)
        <label class="flex items-center gap-2.5 cursor-pointer group">
            <input
                type="radio"
                name="{{ $groupName }}"
                value="{{ $option }}"
                @if($required) required @endif
                class="w-4 h-4 accent-indigo-600 cursor-pointer"
            />
            <span class="text-sm text-gray-700 group-hover:text-gray-900 transition-colors">{{ $option }}</span>
        </label>
        @endforeach
    </div>
</div>
