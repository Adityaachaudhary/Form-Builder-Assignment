@props(['field' => []])

@php
    $label = $field['label'] ?? 'City';
    $required = $field['required'] ?? false;
    $cssClass = $field['cssClass'] ?? '';
    $cities = [
        'Mumbai','Delhi','Bangalore','Hyderabad','Ahmedabad',
        'Chennai','Kolkata','Pune','Jaipur','Surat',
        'Lucknow','Kanpur','Nagpur','Indore','Thane',
        'Bhopal','Visakhapatnam','Pimpri-Chinchwad','Patna','Vadodara',
        'Farrukhabad','Agra','Varanasi','Coimbatore','Meerut',
    ];
@endphp

<div class="field-wrap {{ $cssClass }}">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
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
