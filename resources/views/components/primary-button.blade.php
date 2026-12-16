<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-white text-black font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>