@props(['titolo', 'durata', 'prezzo'])

<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
    <h3 class="text-lg font-semibold text-slate-900">{{ $titolo }}</h3>

    <span class="mt-3 inline-block rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700">
        {{ $durata }} minuti
    </span>

    <p class="mt-6 text-3xl font-bold text-slate-900">
        &euro;{{ number_format($prezzo, 2, ',', '.') }}
    </p>
</div>