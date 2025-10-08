@props(['label' => '', 'value' => '', 'name' => null, 'readonly' => false])

<div>
    @php
        // generate a fallback name from the label if none provided
        $fieldName = $name ?? 
            Illuminate\Support\Str::of($label)->lower()->replace(' ', '_')->__toString();
    @endphp

    <label for="{{ $fieldName }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    <input
        id="{{ $fieldName }}"
        name="{{ $fieldName }}"
        type="text"
        value="{{ $value }}"
        {{ $readonly ? 'readonly' : '' }}
        {{ $attributes->merge(['class' => 'mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 bg-white']) }}
    />

    {{-- show validation error if any for this field name --}}
    @error($fieldName)
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>