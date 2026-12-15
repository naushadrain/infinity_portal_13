{{-- Links from a dashboard page to its public forms. Needs: $routeName --}}
<div class="flex flex-wrap items-center gap-2 mb-5 text-sm">
    <span class="text-slate-500 dark:text-ink-400">Public form:</span>
    @foreach (['Perth', 'Victoria'] as $formCity)
        <a href="{{ route($routeName, $formCity) }}" target="_blank" rel="noopener"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-ink-800 bg-white dark:bg-ink-900 font-medium hover:bg-slate-50 dark:hover:bg-ink-800">
            {{ $formCity }} <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        </a>
    @endforeach
</div>
