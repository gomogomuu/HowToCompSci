@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-mono text-xs uppercase tracking-wider text-emerald-400 border border-emerald-500/40 bg-emerald-500/10 px-3 py-2']) }}>
        {{ $status }}
    </div>
@endif
