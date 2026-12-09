<x-layout>
    <h1 class="text-3xl font-bold">Area amministratore</h1>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        <a href="{{ route('admin.services.index') }}"
           class="rounded-xl bg-white p-6 shadow hover:shadow-lg">
            <h2 class="text-xl font-semibold">Servizi</h2>
            <p class="mt-2 text-gray-600">Crea e modifica i servizi offerti</p>
        </a>

        <a href="{{ route('admin.operators.index') }}"
           class="rounded-xl bg-white p-6 shadow hover:shadow-lg">
            <h2 class="text-xl font-semibold">Operatori</h2>
            <p class="mt-2 text-gray-600">Gestisci chi lavora e quali servizi svolge</p>
        </a>
    </div>
</x-layout>