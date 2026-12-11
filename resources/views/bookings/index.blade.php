<x-layout title="Le mie prenotazioni">
    <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Le mie prenotazioni</h1>

    @if (session('success'))
        <p class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</p>
    @endif

    @if ($bookings->isEmpty())
        <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
            <p class="text-slate-600">Non hai ancora prenotazioni.</p>
            <a href="{{ route('bookings.create') }}"
               class="mt-4 inline-block rounded-lg bg-indigo-600 px-5 py-2 font-semibold text-white hover:bg-indigo-700">
                Prenota ora
            </a>
        </div>
    @else
        <div class="mt-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Servizio</th>
                        <th class="px-4 py-3">Operatore</th>
                        <th class="px-4 py-3">Quando</th>
                        <th class="px-4 py-3">Stato</th>
                        <th class="px-4 py-3">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($bookings as $booking)
                        <tr class="{{ $booking->status === 'cancelled' ? 'text-slate-400' : 'hover:bg-slate-50' }}">
                            <td class="px-4 py-3 font-medium {{ $booking->status === 'cancelled' ? '' : 'text-slate-900' }}">{{ $booking->service->name }}</td>
                            <td class="px-4 py-3">{{ $booking->operator->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $booking->starts_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                @if ($booking->status === 'cancelled')
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">Annullata</span>
                                @else
                                    <span class="rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700">Confermata</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($booking->canBeCancelled())
                                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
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
    @endif
</x-layout>