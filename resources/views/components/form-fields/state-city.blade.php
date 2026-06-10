@props(['field' => []])

@php
    $label = $field['label'] ?? 'State & City';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
    $states = ['Maharashtra','Delhi','Karnataka','Tamil Nadu','Uttar Pradesh','Gujarat','Rajasthan','West Bengal','Punjab','Kerala'];
    $cities = ['Mumbai','Delhi','Bangalore','Chennai','Farrukhabad','Ahmedabad','Jaipur','Kolkata','Chandigarh','Kochi'];
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
    <div class="grid grid-cols-2 gap-3">
        <select
            @if($required) required @endif
            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all bg-white"
        >
            <option value="">Select State</option>
            @foreach($states as $state)
                <option value="{{ $state }}">{{ $state }}</option>
            @endforeach
        </select>
        <select
            @if($required) required @endif
            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all bg-white"
        >
            <option value="">Select City</option>
            @foreach($cities as $city)
                <option value="{{ $city }}">{{ $city }}</option>
            @endforeach
        </select>
    </div>
</div>
