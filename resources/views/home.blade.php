<x-layout>
    <h1 class="text-center text-4xl font-bold">Prenota il tuo appuntamento</h1>

    <section id="servizi" class="mt-10 grid gap-6 md:grid-cols-3">

        @foreach ($services as $service)
            <x-card titolo="{{ $service->name }}" durata="{{ $service->duration }}" prezzo="{{ $service->price }}" />
        @endforeach
    </section>
</x-layout>
