<x-layout>
    <form method="POST" action="{{ route('admin.services.update', $service) }}"
          class="mx-auto max-w-md space-y-4 rounded-xl bg-white p-6 shadow">
        @csrf
        @method('PUT')
        <h1 class="text-2xl font-bold">Modifica servizio</h1>

        @if ($errors->any())
            <ul class="text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <label class="block">Nome
            <input type="text" name="name" value="{{ old('name', $service->name) }}" required class="mt-1 w-full rounded border p-2">
        </label>
        <label class="block">Durata Minuti
            <input type="number" name="duration" value="{{ old('duration', $service->duration) }}" required class="mt-1 w-full rounded border p-2">
        </label>
        <label class="block">Prezzo
            <input type="text" name="price" inputmode="decimal" value="{{ old('price', $service->price) }}" required class="mt-1 w-full rounded border p-2">
        </label>
        <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-white hover:bg-indigo-700">
            Salva Modifiche
        </button>
    </form>
</x-layout>