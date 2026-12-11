<x-layout title="Area admin">
    <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Area amministratore</h1>
    <p class="mt-2 text-slate-600">Gestisci servizi, operatori e prenotazioni.</p>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.services.index') }}"
           class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <h2 class="text-lg font-semibold text-slate-900">Servizi</h2>
            <p class="mt-2 text-sm text-slate-600">Crea e modifica i servizi offerti</p>
        </a>

        <a href="{{ route('admin.operators.index') }}"
           class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <h2 class="text-lg font-semibold text-slate-900">Operatori</h2>
            <p class="mt-2 text-sm text-slate-600">Gestisci chi lavora e quali servizi svolge</p>
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <h2 class="text-lg font-semibold text-slate-900">Agenda</h2>
            <p class="mt-2 text-sm text-slate-600">Vedi e annulla le prenotazioni del giorno</p>
        </a>
    </div>
</x-layout>