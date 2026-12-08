<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prenotazioni</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
    <x-nav />

    <main class="mx-auto w-full max-w-5xl flex-1 px-6 py-10">
        {{ $slot }}
    </main>

    <x-footer />
</body>

</html>
