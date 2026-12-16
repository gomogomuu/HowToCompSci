<x-public-layout>
    <x-slot name="title">{{ $guide->title }}</x-slot>

    @php
        $categoryLabels = [
            'github' => 'Github Workflow',
            'shortcuts' => 'Shortcut Penting untuk Coding',
            'os_hygiene' => 'OS & Path Hygiene',
            'debugging' => 'Proper Debugging',
            'vscode' => 'VS Code Ergonomics',
            'leetcode' => 'LeetCode Mental Test',
        ];
        $categoryLabel = $categoryLabels[$guide->category] ?? \Illuminate\Support\Str::headline($guide->category);
    @endphp

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <a href="{{ route('guides.index', ['category' => $guide->category]) }}"
           class="inline-flex items-center gap-2 border border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60 px-4 py-2 font-mono text-xs text-zinc-300 hover:text-white rounded-none transition mb-6">
            &larr; BACK TO POCKET GUIDES
        </a>

        <article class="bg-[#0d0d0d] border border-zinc-800 p-6 md:p-8 rounded-none">
            <header class="border-b border-zinc-800 pb-6 mb-6">
                <div class="font-mono text-xs flex items-center justify-between gap-3">
                    <span class="border border-emerald-500/40 bg-emerald-500/10 text-emerald-400 px-2.5 py-0.5 uppercase tracking-wider">{{ $categoryLabel }}</span>
                    <span class="text-zinc-500 uppercase tracking-wider">{{ $guide->reading_time }} MIN READ</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-white uppercase tracking-tight mt-3">{{ $guide->title }}</h1>
                <p class="text-sm text-zinc-400 leading-relaxed mt-3">{{ $guide->summary }}</p>
                @if($guide->is_optional)
                    <span class="inline-block mt-3 border border-amber-500/40 bg-amber-500/10 text-amber-400 px-2.5 py-0.5 font-mono text-[11px] uppercase tracking-wider">Optional Challenge</span>
                @endif
            </header>

            <div class="guide-content space-y-4 text-sm text-zinc-300 leading-relaxed">
                {!! \Illuminate\Support\Str::markdown($guide->content_markdown) !!}
            </div>

            <footer class="border-t border-zinc-800 pt-4 mt-8 flex items-center justify-between font-mono text-xs">
                <a href="{{ route('guides.index') }}" class="text-emerald-400 hover:underline">&larr; ALL POCKET GUIDES</a>
                <span class="text-zinc-500">BINUS CS // SURVIVAL SPEC</span>
            </footer>
        </article>
    </div>

    <style>
        .guide-content h1,.guide-content h2,.guide-content h3,.guide-content h4{
            font-family:"JetBrains Mono",ui-monospace,SFMono-Regular,monospace;
            font-size:.875rem;
            font-weight:700;
            color:#fff;
            text-transform:uppercase;
            letter-spacing:.05em;
            padding-top:1rem;
            padding-bottom:.25rem;
        }
        .guide-content p{margin:0}
        .guide-content ul,.guide-content ol{margin:0;padding-left:1.25rem;color:#d4d4d8}
        .guide-content ul{list-style:disc}
        .guide-content ol{list-style:decimal}
        .guide-content li{margin:.25rem 0;line-height:1.7}
        .guide-content strong{color:#fff;font-weight:700}
        .guide-content a{color:#34d399;text-decoration:underline}
        .guide-content code{
            background:#080808;
            border:1px solid #27272a;
            padding:.1rem .35rem;
            font-family:"JetBrains Mono",ui-monospace,monospace;
            font-size:.75rem;
            color:#34d399;
        }
        .guide-content pre{
            position:relative;
            background:#080808;
            border:1px solid #27272a;
            padding:1rem;
            padding-right:4.5rem;
            overflow-x:auto;
            font-family:"JetBrains Mono",ui-monospace,monospace;
            font-size:.75rem;
            color:#34d399;
            line-height:1.7;
            margin:0;
        }
        .guide-content pre code{
            background:transparent;
            border:0;
            padding:0;
            color:inherit;
            display:block;
            white-space:pre;
            font-size:inherit;
        }
        .guide-content blockquote{
            border-left:2px solid #34d399;
            background:#080808;
            padding:.75rem 1rem;
            color:#a1a1aa;
        }
        .guide-content hr{border-color:#27272a}
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.guide-content pre').forEach(function (pre) {
                var button = document.createElement('button');
                button.type = 'button';
                button.textContent = 'COPY';
                button.className = 'absolute top-2 right-2 border border-zinc-800 bg-[#0d0d0d] px-2 py-1 text-[10px] font-mono text-zinc-400 hover:text-white';
                button.addEventListener('click', function () {
                    var code = pre.querySelector('code');
                    var text = code ? code.innerText : pre.innerText;
                    if (!navigator.clipboard || !navigator.clipboard.writeText) {
                        return;
                    }
                    navigator.clipboard.writeText(text).then(function () {
                        button.textContent = 'COPIED';
                        setTimeout(function () { button.textContent = 'COPY'; }, 1200);
                    });
                });
                pre.appendChild(button);
            });
        });
    </script>
</x-public-layout>
