<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-transparent border border-[#2A3036] text-gray-300 font-mono text-xs uppercase tracking-wider hover:border-white hover:text-white focus:outline-none transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>