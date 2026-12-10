<nav class="flex items-center justify-between bg-white px-6 py-4 shadow">
    <a href="{{ route('home') }}" class="text-xl font-bold">Prenotazioni</a>
    <a href="{{ route('home') }}#servizi" class="hover:text-indigo-600">Servizi</a>
    <div class="flex items-center gap-4">
        @guest
            <a href="{{ route('login') }}">Accedi</a>
            <a href="{{ route('register') }}">Registrati</a>
        @endguest

        @auth
            <span>Ciao, {{ auth()->user()->name }}</span>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="rounded bg-indigo-100 px-2 text-sm text-indigo-700">Admin</a>
            @endif

            <a href="{{route('bookings.index')}}">Le mie prenotazioni</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Esci</button>
            </form>
        @endauth
    </div>
</nav>
