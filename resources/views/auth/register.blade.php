<x-layout>
    <form method="POST" action="{{ route('register') }}"
          class="mx-auto max-w-md space-y-4 rounded-xl bg-white p-6 shadow">
        @csrf
        <h1 class="text-2xl font-bold">Registrati</h1>

        @if ($errors->any())
            <ul class="text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <label class="block">Nome
            <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded border p-2">
        </label>
        <label class="block">Email
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded border p-2">
        </label>
        <label class="block">Password
            <input type="password" name="password" required class="mt-1 w-full rounded border p-2">
        </label>
        <label class="block">Conferma password
            <input type="password" name="password_confirmation" required class="mt-1 w-full rounded border p-2">
        </label>

        <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-white hover:bg-indigo-700">
            Crea account
        </button>
    </form>
</x-layout>