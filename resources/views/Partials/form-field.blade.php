<!-- Campo de formulario reutilizable -->
<div class="mb-6">
    <label class="block text-sm font-bold text-gray-700 mb-2">
        {{ $label }}
        @if($required ?? false)
            <span class="text-red-600">*</span>
        @endif
    </label>
    
    @if($type === 'textarea')
        <textarea 
            name="{{ $name }}" 
            class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200"
            rows="{{ $rows ?? 3 }}"
            placeholder="{{ $placeholder ?? '' }}"
            {{ ($required ?? false) ? 'required' : '' }}>{{ old($name, $value ?? '') }}</textarea>
    
    @elseif($type === 'select')
        <select 
            name="{{ $name }}" 
            class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200"
            {{ ($required ?? false) ? 'required' : '' }}>
            <option value="">-- Selecciona una opción --</option>
            @foreach($options as $optValue => $optLabel)
                <option value="{{ $optValue }}" {{ old($name, $value ?? '') == $optValue ? 'selected' : '' }}>
                    {{ $optLabel }}
                </option>
            @endforeach
        </select>
    
    @else
        <input 
            type="{{ $type ?? 'text' }}" 
            name="{{ $name }}" 
            class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200"
            placeholder="{{ $placeholder ?? '' }}"
            value="{{ old($name, $value ?? '') }}"
            {{ ($required ?? false) ? 'required' : '' }}>
    @endif
    
    @if($errors->has($name))
        <p class="text-red-500 text-sm mt-2">{{ $errors->first($name) }}</p>
    @endif
</div>
