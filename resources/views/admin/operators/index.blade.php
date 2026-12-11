<x-layout title="Operatori">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Gestione operatori</h1>

        <a href="{{ route('admin.operators.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
            Nuovo operatore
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
                    <th class="px-4 py-3">Servizi</th>
                    <th class="px-4 py-3">Stato</th>
                    <th class="px-4 py-3">Azioni</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($operators as $operator)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $operator->name }}</td>
                        <td class="px-4 py-3">{{ $operator->services->pluck('name')->join(', ') }}</td>
                        <td class="px-4 py-3">
                            @if ($operator->active)
                                <span class="rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700">Attivo</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">Disattivo</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-medium">
                                <a href="{{ route('admin.operators.working-hours.index', $operator) }}"
                                   class="text-indigo-600 hover:underline">Orari</a>
                                <a href="{{ route('admin.operators.time-offs.index', $operator) }}"
                                   class="text-indigo-600 hover:underline">Ferie</a>
                                <a href="{{ route('admin.operators.edit', $operator) }}"
                                   class="text-indigo-600 hover:underline">Modifica</a>

                                <form method="POST" action="{{ route('admin.operators.destroy', $operator) }}"
                                      onsubmit="return confirm('Eliminare questo operatore?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Elimina</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>