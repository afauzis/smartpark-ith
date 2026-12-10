@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200 focus:border-orange-500 focus:ring-orange-500 rounded-xl shadow-sm']) }}>
