<x-layout title="Prenota">
    <h1 class="text-center text-2xl font-bold text-slate-900 sm:text-3xl">Prenota un appuntamento</h1>

    @if (session('success'))
        <p class="mt-4 rounded-lg bg-green-50 p-3 text-center text-sm text-green-700">{{ session('success') }}</p>
    @endif

    <div class="mt-4">
        <x-form-errors />
    </div>

    <form method="GET" action="{{ route('bookings.create') }}"
          class="mt-6 grid items-end gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label for="service" class="block text-sm font-medium text-slate-700">Servizio</label>
            <select id="service" name="service" onchange="this.form.submit()"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Scegli...</option>
                @foreach ($services as $item)
                    <option value="{{ $item->id }}" @selected($service?->id === $item->id)>
                        {{ $item->name }} ({{ $item->duration }} min)
                    </option>
                @endforeach
            </select>
        </div>

        @if ($service)
            <div>
                <label for="operator" class="block text-sm font-medium text-slate-700">Operatore</label>
                <select id="operator" name="operator"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    <option value="">Scegli...</option>
                    @foreach ($operators as $item)
                        <option value="{{ $item->id }}" @selected($operator?->id === $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-slate-700">Giorno</label>
                <input id="date" type="date" name="date" value="{{ $date->toDateString() }}"
                       min="{{ now()->toDateString() }}"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>

            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                Mostra orari
            </button>
        @endif
    </form>

    @if ($service && $operator)
        <h2 class="mt-10 text-xl font-semibold text-slate-900">Orari liberi il {{ $date->format('d/m/Y') }}</h2>

        @if ($slots->isEmpty())
            <p class="mt-4 rounded-lg bg-slate-100 p-4 text-sm text-slate-600">
                Nessun orario disponibile in questo giorno. Prova un altro giorno o un altro operatore.
            </p>
        @else
            <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-4 md:grid-cols-6">
                @foreach ($slots as $slot)
                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <input type="hidden" name="operator_id" value="{{ $operator->id }}">
                        <input type="hidden" name="starts_at" value="{{ $slot->format('Y-m-d H:i') }}">
                        <button type="submit"
                                class="w-full rounded-lg border border-indigo-200 bg-indigo-50 py-2 font-semibold text-indigo-700 hover:bg-indigo-600 hover:text-white">
                            {{ $slot->format('H:i') }}
                        </button>
                    </form>
                @endforeach
            </div>
        @endif
    @endif
</x-layout>