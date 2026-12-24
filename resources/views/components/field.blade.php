@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => true])
<div>
    <label class="mb-1.5 block text-sm font-semibold" for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        @required($required) @if ($errors->has($name)) aria-invalid="true" @endif
        {{ $attributes->class(['w-full min-h-12 rounded-lg border border-slate-400 bg-white px-3 py-2 outline-offset-2 focus:outline-2 focus:outline-teal-800 aria-invalid:border-red-700']) }}>
</div>
