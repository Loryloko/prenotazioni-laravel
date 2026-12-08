<x-layout>
    <h1 class="text-center text-4xl font-bold">Gestione servizi</h1>

    <table class="mt-10 w-full rounded-xl bg-white text-left shadow">
        <thead>
            <tr class="border-b">
                <th class="p-3">Nome</th>
                <th class="p-3">Durata</th>
                <th class="p-3">Prezzo</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($services as $service)
                <tr class="border-b">
                    <td class="p-3">{{ $service->name }}</td>
                    <td class="p-3">{{ $service->duration }} min</td>
                    <td class="p-3">€ {{ number_format($service->price, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>
