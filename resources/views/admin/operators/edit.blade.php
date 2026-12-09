<x-layout>
    <form method="POST" action="{{ route('admin.operators.update', $operator) }}"
        class="mx-auto max-w-md space-y-4 rounded-xl bg-white p-6 shadow">
        @csrf
        @method('PUT')
        <h1 class="text-2xl font-bold">Modifica operatore</h1>

        @if ($errors->any())
            <ul class="text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <label class="block">Nome
            <input type="text" name="name" value="{{ old('name', $operator->name) }}" required
                class="mt-1 w-full rounded border p-2">
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="active" value="1" @checked(old('active', $operator->active))>
            Attivo
        </label>
        <p class="font-medium">Servizi che svolge</p>
        @foreach ($services as $service)
            <label class="flex items-center gap-2">
                <input type="checkbox" name="services[]" value="{{ $service->id }}" @checked(in_array($service->id, old('services', $operator->services->pluck('id')->all())))>
                {{ $service->name }}
            </label>
        @endforeach

        <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-white hover:bg-indigo-700">
            Aggiorna
        </button>

    </form>
</x-layout>
