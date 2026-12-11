<x-layout title="Servizi">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Gestione servizi</h1>

        <a href="{{ route('admin.services.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
            Nuovo servizio
        </a>
    </div>

    @if (session('success'))
        <p class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</p>
    @endif

    <div class="mt-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Durata</th>
                    <th class="px-4 py-3">Prezzo</th>
                    <th class="px-4 py-3">Azioni</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($services as $service)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $service->name }}</td>
                        <td class="px-4 py-3">{{ $service->duration }} min</td>
                        <td class="px-4 py-3">&euro;{{ number_format($service->price, 2, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="{{ route('admin.services.edit', $service) }}"
                               class="font-medium text-indigo-600 hover:underline">Modifica</a>

                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline"
                                  onsubmit="return confirm('Eliminare questo servizio?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-4 font-medium text-red-600 hover:underline">Elimina</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>