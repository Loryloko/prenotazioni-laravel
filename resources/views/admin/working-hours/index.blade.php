<x-layout title="Orari di {{ $operator->name }}">
    <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Orari di {{ $operator->name }}</h1>

    @if (session('success'))
        <p class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</p>
    @endif

    <x-form-errors />

    <form method="POST" action="{{ route('admin.operators.working-hours.store', $operator) }}"
          class="mt-6 grid items-end gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
        @csrf

        <div>
            <label for="weekday" class="block text-sm font-medium text-slate-700">Giorno</label>
            <select id="weekday" name="weekday"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                @foreach (App\Models\WorkingHour::WEEKDAYS as $number => $label)
                    <option value="{{ $number }}" @selected(old('weekday') == $number)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <x-input label="Dalle" name="start_time" type="time" />
        <x-input label="Alle" name="end_time" type="time" />

        <button type="submit"
                class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
            Aggiungi
        </button>
    </form>

    <div class="mt-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Giorno</th>
                    <th class="px-4 py-3">Orario</th>
                    <th class="px-4 py-3">Azioni</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($hours as $hour)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ App\Models\WorkingHour::WEEKDAYS[$hour->weekday] }}</td>
                        <td class="px-4 py-3">{{ substr($hour->start_time, 0, 5) }} - {{ substr($hour->end_time, 0, 5) }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.working-hours.destroy', $hour) }}"
                                  onsubmit="return confirm('Eliminare questo orario?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Elimina</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="mt-6 text-sm">
        <a href="{{ route('admin.operators.index') }}" class="text-slate-600 hover:underline">&larr; Torna agli operatori</a>
    </p>
</x-layout>