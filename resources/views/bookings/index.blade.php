<x-layout>
    <h1 class="text-center text-4xl font-bold">Le mie prenotazioni</h1>

    @if (session('success'))
        <p class="mt-4 text-center text-green-700">{{ session('success') }}</p>
    @endif

    @if ($bookings->isEmpty())
        <p class="mt-8 text-center text-gray-600">
            Non hai ancora prenotazioni.
            <a href="{{ route('bookings.create') }}" class="text-indigo-600">Prenota ora</a>
        </p>
    @else
        <table class="mt-8 w-full rounded-xl bg-white text-left shadow">
            <thead>
                <tr class="border-b">
                    <th class="p-3">Servizio</th>
                    <th class="p-3">Operatore</th>
                    <th class="p-3">Quando</th>
                    <th class="p-3">Stato</th>
                    <th class="p-3">Azioni</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $booking)
                    <tr class="border-b">
                        <td class="p-3">{{ $booking->service->name }}</td>
                        <td class="p-3">{{ $booking->operator->name }}</td>
                        <td class="p-3">{{ $booking->starts_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3">{{ $booking->status === 'cancelled' ? 'Annullata' : 'Confermata' }}</td>
                        <td class="p-3">
                            @if ($booking->canBeCancelled())
                                <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                                      onsubmit="return confirm('Annullare questa prenotazione?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-red-600">Annulla</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</x-layout>