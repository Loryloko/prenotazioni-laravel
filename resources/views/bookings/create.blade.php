<x-layout>
    <h1 class="text-center text-4xl font-bold">Prenota un appuntamento</h1>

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

    <form method="GET" action="{{ route('bookings.create') }}"
        class="mt-6 flex flex-wrap items-end gap-4 rounded-xl bg-white p-6 shadow">
        <label>Servizio
            <select name="service" onchange="this.form.submit()" class="mt-1 block rounded border p-2">
                <option value="">Scegli...</option>
                @foreach ($services as $item)
                    <option value="{{ $item->id }}" @selected($service?->id === $item->id)>
                        {{ $item->name }} ({{ $item->duration }} min)
                    </option>
                @endforeach
            </select>
        </label>

        @if ($service)
            <label>Operatore
                <select name="operator" class="mt-1 block rounded border p-2">
                    <option value="">Scegli...</option>
                    @foreach ($operators as $item)
                        <option value="{{ $item->id }}" @selected($operator?->id === $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </label>

            <label>Giorno
                <input type="date" name="date" value="{{ $date->toDateString() }}"
                    min="{{ now()->toDateString() }}" class="mt-1 block rounded border p-2">
            </label>

            <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                Mostra orari
            </button>
        @endif
    </form>

    @if ($service && $operator)
        <h2 class="mt-10 text-2xl font-semibold">Orari liberi il {{ $date->format('d/m/Y') }}</h2>

        @if ($slots->isEmpty())
            <p class="mt-4 text-gray-600">Nessun orario disponibile in questo giorno.</p>
        @else
            <div class="mt-4 flex flex-wrap gap-3">
                @foreach ($slots as $slot)
                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <input type="hidden" name="operator_id" value="{{ $operator->id }}">
                        <input type="hidden" name="starts_at" value="{{ $slot->format('Y-m-d H:i') }}">
                        <button type="submit"
                            class="rounded-lg bg-indigo-100 px-4 py-2 text-indigo-800 hover:bg-indigo-200">
                            {{ $slot->format('H:i') }}
                        </button>
                    </form>
                @endforeach
            </div>
        @endif
    @endif
</x-layout>
