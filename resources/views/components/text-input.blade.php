@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-neutral-300 text-neutral-900 focus:border-sun-500 focus:ring-sun-500 rounded-lg shadow-sm transition-colors duration-200']) }}>
