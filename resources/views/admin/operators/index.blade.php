<x-layout>
    <h1 class="text-center text-4xl font-bold">Gestione operatori</h1>

    @if (session('success'))
        <p class="mt-4 text-green-700">{{ session('success') }}</p>
    @endif

    <a href="{{ route('admin.operators.create') }}" class="mt-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">
        Nuovo operatore
    </a>

    <table class="mt-10 w-full rounded-xl bg-white text-left shadow">
        <thead>
            <tr class="border-b">
                <th class="p-3">Nome</th>
                <th class="p-3">Servizi</th>
                <th class="p-3">Stato</th>
                <th class="p-3">Azioni</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($operators as $operator)
                <tr class="border-b">
                    <td class="p-3">{{ $operator->name }}</td>
                    <td class="p-3">{{ $operator->services->pluck('name')->join(', ') }}</td>
                    <td class="p-3">{{ $operator->active ? 'Attivo' : 'Disattivo' }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.operators.working-hours.index', $operator) }}"
                            class="text-indigo-600">Orari</a>
                        <a href="{{ route('admin.operators.edit', $operator) }}"
                            class="ml-3 text-indigo-600">Modifica</a>
                        <a href="{{ route('admin.operators.time-offs.index', $operator) }}"
                            class="text-indigo-600">Ferie</a>
                            
                        <form method="POST" action="{{ route('admin.operators.destroy', $operator) }}" class="inline"
                            onsubmit="return confirm('Eliminare questo operatore?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-3 text-red-600">Elimina</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>
