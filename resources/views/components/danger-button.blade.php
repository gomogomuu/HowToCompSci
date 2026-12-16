<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-red-600/90 border border-red-500/60 text-white font-mono text-xs font-bold uppercase tracking-wider hover:bg-red-500 focus:outline-none focus:ring-1 focus:ring-red-400 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
