<x-layout>
    <h1 class="text-center text-4xl font-bold">Gestione servizi</h1>

    @if (session('success'))
        <p class="mt-4 text-green-700">{{ session('success') }}</p>
    @endif

    <a href="{{ route('admin.services.create') }}" class="mt-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">
        Nuovo servizio
    </a>

    <table class="mt-10 w-full rounded-xl bg-white text-left shadow">
        <thead>
            <tr class="border-b">
                <th class="p-3">Nome</th>
                <th class="p-3">Durata</th>
                <th class="p-3">Prezzo</th>
                <th class="p-3">Azioni</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($services as $service)
                <tr class="border-b">
                    <td class="p-3">{{ $service->name }}</td>
                    <td class="p-3">{{ $service->duration }} min</td>
                    <td class="p-3">€ {{ number_format($service->price, 2, ',', '.') }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-indigo-600">Modifica</a>

                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline"
                            onsubmit="return confirm('Eliminare questo servizio?')">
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
