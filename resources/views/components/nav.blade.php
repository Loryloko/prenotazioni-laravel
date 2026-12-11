<header class="sticky top-0 z-10 border-b border-slate-200 bg-white/80 backdrop-blur">
    <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-3 sm:px-6">
        <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-indigo-600">Prenotazioni</a>

        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-medium text-slate-600">
            <a href="{{ route('home') }}#servizi" class="hover:text-indigo-600">Servizi</a>
            <a href="{{ route('bookings.create') }}" class="hover:text-indigo-600">Prenota</a>

            @guest
                <a href="{{ route('login') }}" class="hover:text-indigo-600">Accedi</a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-indigo-600 px-3 py-1.5 text-white hover:bg-indigo-700">Registrati</a>
            @endguest

            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="rounded-md bg-indigo-50 px-2 py-0.5 text-indigo-700 hover:bg-indigo-100">Admin</a>
                @endif

                <a href="{{ route('bookings.index') }}" class="hover:text-indigo-600">Le mie prenotazioni</a>
                <span class="hidden text-slate-400 sm:inline">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="hover:text-indigo-600">Esci</button>
                </form>
            @endauth
        </div>
    </nav>
</header>