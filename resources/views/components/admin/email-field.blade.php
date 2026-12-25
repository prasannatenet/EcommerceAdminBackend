@props(['label', 'name', 'type' => 'text', 'value' => ''])

<div>
  <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-light-secondary-text">{{ $label }}</label>
  <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" {{ $attributes->merge(['class' => 'block h-14 w-full rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text outline-none transition-colors focus:border-primary']) }}>
</div>
