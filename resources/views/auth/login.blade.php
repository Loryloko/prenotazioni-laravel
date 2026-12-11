<x-layout title="Accedi">
    <div class="mx-auto max-w-md">
        <h1 class="text-center text-2xl font-bold text-slate-900 sm:text-3xl">Accedi</h1>
        <p class="mt-2 text-center text-sm text-slate-600">Entra per gestire le tue prenotazioni.</p>

        <form method="POST" action="{{ route('login') }}"
              class="mt-8 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf

            @if ($errors->any())
                <ul class="space-y-1 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600">
                Ricordami
            </label>

            <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 py-2.5 font-semibold text-white hover:bg-indigo-700">
                Accedi
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Non hai un account?
            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:underline">Registrati</a>
        </p>
    </div>
</x-layout>