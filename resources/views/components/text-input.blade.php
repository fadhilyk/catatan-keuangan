@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-warm-200 focus:border-primary-400 focus:ring-primary-400 rounded-md shadow-sm']) }}>
