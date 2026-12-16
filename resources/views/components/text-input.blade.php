@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#08090A] border-[#2A3036] text-gray-100 font-mono text-sm focus:border-emerald-500 focus:ring-emerald-500 rounded-none shadow-none placeholder:text-gray-600']) }}>