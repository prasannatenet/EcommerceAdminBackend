@props(['label', 'name', 'type' => 'text', 'value' => ''])

<div class="relative">
  <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" placeholder=" " {{ $attributes->merge(['class' => 'peer block h-14 w-full rounded-full border border-gray-500/20 bg-transparent px-4 py-3 text-sm text-light-primary-text outline-none transition-colors focus:border-primary']) }}>
  <label for="{{ $name }}" class="absolute start-4 top-2 z-10 -translate-y-4 scale-75 cursor-text bg-white px-1 text-sm text-primary transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:scale-100 peer-placeholder-shown:bg-transparent peer-placeholder-shown:text-light-disabled-text peer-focus:top-2 peer-focus:-translate-y-4 peer-focus:scale-75 peer-focus:bg-white peer-focus:text-primary" style="left: 10px">{{ $label }}</label>
</div>
