<x-mail::message>
# Prenotazione confermata

Ciao {{ $booking->user->name }}, ti aspettiamo:

- **Servizio:** {{ $booking->service->name }}
- **Operatore:** {{ $booking->operator->name }}
- **Quando:** {{ $booking->starts_at->format('d/m/Y H:i') }}

Se non puoi venire, puoi annullare dalla pagina "Le mie prenotazioni".

<x-mail::button :url="route('bookings.index')">
Le mie prenotazioni
</x-mail::button>

Grazie,<br>
{{ config('app.name') }}
</x-mail::message>