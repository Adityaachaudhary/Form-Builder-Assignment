@props(['field' => []])

@php
    $label = $field['label'] ?? 'Dropdown';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
    $options = $field['options'] ?? ['Option 1', 'Option 2', 'Option 3'];
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
    <select
        @if($required) required @endif
        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all bg-white appearance-none cursor-pointer"
    >
        <option value="">Select an option...</option>
        @foreach($options as $option)
            <option value="{{ $option }}">{{ $option }}</option>
        @endforeach
    </select>
</div>
