@props(['titolo', 'durata', 'prezzo'])

<div class="rounded-xl bg-white p-6 shadow hover:shadow-lg">
    <h2 class="text-xl font-semibold">{{ $titolo }}</h2>
    <p class="mt-2 text-gray-600">{{ $durata }} minuti</p>
    <p class="mt-4 text-2xl font-bold">&euro;{{ $prezzo }}</p>
</div>