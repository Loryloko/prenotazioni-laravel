<x-layout title="Modifica servizio">
    <div class="mx-auto max-w-md">
        <h1 class="text-center text-2xl font-bold text-slate-900 sm:text-3xl">Modifica servizio</h1>

        <form method="POST" action="{{ route('admin.services.update', $service) }}"
              class="mt-8 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @method('PUT')

            <x-form-errors />

            <x-input label="Nome" name="name" :value="$service->name" />
            <x-input label="Durata (minuti)" name="duration" type="number" :value="$service->duration" />
            <x-input label="Prezzo" name="price" inputmode="decimal" :value="$service->price" />

            <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 py-2.5 font-semibold text-white hover:bg-indigo-700">
                Salva modifiche
            </button>
        </form>

        <p class="mt-6 text-center text-sm">
            <a href="{{ route('admin.services.index') }}" class="text-slate-600 hover:underline">&larr; Torna ai servizi</a>
        </p>
    </div>
</x-layout>