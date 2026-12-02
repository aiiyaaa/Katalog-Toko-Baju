@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-md border-sand-dark bg-white px-3 py-2.5 text-sm text-ink shadow-sm focus:border-denim focus:ring-denim']) }}>
