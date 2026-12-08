<x-layout>
    <form method="POST" action="{{ route('login') }}" class="mx-auto max-w-md space-y-4 rounded-xl bg-white p-6 shadow">
        @csrf
        <h1 class="text-2xl font-bold">Accedi</h1>

        @if ($errors->any())
            <ul class="text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <label class="block">Email
            <input type="email" name="email" value="{{ old('email') }}" required
                class="mt-1 w-full rounded border p-2">
        </label>
        <label class="block">Password
            <input type="password" name="password" required class="mt-1 w-full rounded border p-2">
        </label>
            <label class="flex items-center">
                <input type="checkbox" name="remember"  class="mr-2">
                <span>Ricordami</span>
            </label>
        <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-white hover:bg-indigo-700">
            Accedi
        </button>
    </form>
</x-layout>
