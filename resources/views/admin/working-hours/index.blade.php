<x-layout>
    <h1 class="text-center text-4xl font-bold">Orari di {{ $operator->name }}</h1>

    @if (session('success'))
        <p class="mt-4 text-green-700">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul class="mt-4 text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.operators.working-hours.store', $operator) }}"
          class="mt-6 flex flex-wrap items-end gap-4 rounded-xl bg-white p-6 shadow">
        @csrf
        <label>Giorno
            <select name="weekday" class="mt-1 block rounded border p-2">
                @foreach (App\Models\WorkingHour::WEEKDAYS as $number => $label)
                    <option value="{{ $number }}" @selected(old('weekday') == $number)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Dalle
            <input type="time" name="start_time" value="{{ old('start_time') }}" required class="mt-1 block rounded border p-2">
        </label>
        <label>Alle
            <input type="time" name="end_time" value="{{ old('end_time') }}" required class="mt-1 block rounded border p-2">
        </label>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Aggiungi</button>
    </form>

    <table class="mt-10 w-full rounded-xl bg-white text-left shadow">
        <thead>
            <tr class="border-b">
                <th class="p-3">Giorno</th>
                <th class="p-3">Orario</th>
                <th class="p-3">Azioni</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hours as $hour)
                <tr class="border-b">
                    <td class="p-3">{{ App\Models\WorkingHour::WEEKDAYS[$hour->weekday] }}</td>
                    <td class="p-3">{{ substr($hour->start_time, 0, 5) }} - {{ substr($hour->end_time, 0, 5) }}</td>
                    <td class="p-3">
                        <form method="POST" action="{{ route('admin.working-hours.destroy', $hour) }}" class="inline"
                              onsubmit="return confirm('Eliminare questo orario?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Elimina</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('admin.operators.index') }}" class="mt-6 inline-block text-indigo-600">← Torna agli operatori</a>
</x-layout>