<x-layout>
    <h1 class="text-center text-4xl font-bold">Agenda del {{ $date->format('d/m/Y') }}</h1>

    @if (session('success'))
        <p class="mt-4 text-center text-green-700">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul class="mt-4 text-center text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="GET" action="{{ route('admin.bookings.index') }}"
          class="mt-6 flex flex-wrap items-end gap-4 rounded-xl bg-white p-6 shadow">
        <label>Giorno
            <input type="date" name="date" value="{{ $date->toDateString() }}"
                   class="mt-1 block rounded border p-2">
        </label>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
            Mostra
        </button>
    </form>

    @forelse ($bookingsByOperator as $operatorName => $bookings)
        <h2 class="mt-10 text-2xl font-semibold">{{ $operatorName }}</h2>

        <table class="mt-4 w-full rounded-xl bg-white text-left shadow">
            <thead>
                <tr class="border-b">
                    <th class="p-3">Orario</th>
                    <th class="p-3">Cliente</th>
                    <th class="p-3">Servizio</th>
                    <th class="p-3">Stato</th>
                    <th class="p-3">Azioni</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $booking)
                    <tr class="border-b">
                        <td class="p-3">{{ $booking->starts_at->format('H:i') }} - {{ $booking->ends_at->format('H:i') }}</td>
                        <td class="p-3">{{ $booking->user->name }}</td>
                        <td class="p-3">{{ $booking->service->name }}</td>
                        <td class="p-3">{{ $booking->status === 'cancelled' ? 'Annullata' : 'Confermata' }}</td>
                        <td class="p-3">
                            @if ($booking->canBeCancelled())
                                <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}"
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
    @empty
        <p class="mt-8 text-center text-gray-600">Nessuna prenotazione in questo giorno.</p>
    @endforelse

    <a href="{{ route('admin.dashboard') }}" class="mt-6 inline-block text-indigo-600">← Torna alla dashboard</a>
</x-layout>