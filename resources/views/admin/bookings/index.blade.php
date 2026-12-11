<x-layout title="Agenda">
    <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Agenda del {{ $date->format('d/m/Y') }}</h1>

    @if (session('success'))
        <p class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</p>
    @endif

    <x-form-errors />

    <form method="GET" action="{{ route('admin.bookings.index') }}"
          class="mt-6 flex flex-wrap items-end gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="date" class="block text-sm font-medium text-slate-700">Giorno</label>
            <input id="date" type="date" name="date" value="{{ $date->toDateString() }}"
                   class="mt-1 rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>
        <button type="submit"
                class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
            Mostra
        </button>
    </form>

    @forelse ($bookingsByOperator as $operatorName => $bookings)
        <h2 class="mt-10 text-xl font-semibold text-slate-900">{{ $operatorName }}</h2>

        <div class="mt-4 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Orario</th>
                        <th class="px-4 py-3">Cliente</th>
                        <th class="px-4 py-3">Servizio</th>
                        <th class="px-4 py-3">Stato</th>
                        <th class="px-4 py-3">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($bookings as $booking)
                        <tr class="{{ $booking->status === 'cancelled' ? 'text-slate-400' : 'hover:bg-slate-50' }}">
                            <td class="whitespace-nowrap px-4 py-3 font-medium">
                                {{ $booking->starts_at->format('H:i') }} - {{ $booking->ends_at->format('H:i') }}
                            </td>
                            <td class="px-4 py-3">{{ $booking->user->name }}</td>
                            <td class="px-4 py-3">{{ $booking->service->name }}</td>
                            <td class="px-4 py-3">
                                @if ($booking->status === 'cancelled')
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">Annullata</span>
                                @else
                                    <span class="rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700">Confermata</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($booking->canBeCancelled())
                                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}"
                                          onsubmit="return confirm('Annullare questa prenotazione?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-medium text-red-600 hover:underline">Annulla</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <p class="mt-8 rounded-lg bg-slate-100 p-4 text-center text-sm text-slate-600">
            Nessuna prenotazione in questo giorno.
        </p>
    @endforelse

    <p class="mt-6 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:underline">&larr; Torna alla dashboard</a>
    </p>
</x-layout>