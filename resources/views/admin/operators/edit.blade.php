<x-layout title="Modifica operatore">
    <div class="mx-auto max-w-md">
        <h1 class="text-center text-2xl font-bold text-slate-900 sm:text-3xl">Modifica operatore</h1>

        <form method="POST" action="{{ route('admin.operators.update', $operator) }}"
              class="mt-8 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @method('PUT')

            <x-form-errors />

            <x-input label="Nome" name="name" :value="$operator->name" />

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="active" value="1" @checked(old('active', $operator->active))
                       class="rounded border-slate-300 text-indigo-600">
                Attivo
            </label>

            <fieldset>
                <legend class="text-sm font-medium text-slate-700">Servizi che svolge</legend>
                <div class="mt-2 space-y-2">
                    @foreach ($services as $service)
                        <label class="flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="services[]" value="{{ $service->id }}"
                                   @checked(in_array($service->id, old('services', $operator->services->pluck('id')->all())))
                                   class="rounded border-slate-300 text-indigo-600">
                            {{ $service->name }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 py-2.5 font-semibold text-white hover:bg-indigo-700">
                Aggiorna
            </button>
        </form>

        <p class="mt-6 text-center text-sm">
            <a href="{{ route('admin.operators.index') }}" class="text-slate-600 hover:underline">&larr; Torna agli operatori</a>
        </p>
    </div>
</x-layout>