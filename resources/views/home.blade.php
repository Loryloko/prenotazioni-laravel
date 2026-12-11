<x-layout title="Prenota">
    <section class="text-center">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl">
            Prenota il tuo appuntamento
        </h1>
        <p class="mx-auto mt-4 max-w-xl text-base text-slate-600 sm:text-lg">
            Scegli il servizio, l'operatore e l'orario che preferisci. Ci vogliono pochi secondi.
        </p>
        <a href="{{ route('bookings.create') }}"
           class="mt-8 inline-block rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white shadow-sm hover:bg-indigo-700">
            Prenota ora
        </a>
    </section>

    <section id="servizi" class="mt-16 scroll-mt-20">
        <h2 class="text-2xl font-bold text-slate-900">I nostri servizi</h2>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <x-card titolo="{{ $service->name }}" durata="{{ $service->duration }}" prezzo="{{ $service->price }}" />
            @endforeach
        </div>
    </section>
</x-layout>