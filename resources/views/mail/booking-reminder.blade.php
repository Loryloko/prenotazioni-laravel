<x-mail::message>
# Il tuo appuntamento è domani

Ciao {{ $booking->user->name }}, ti ricordiamo la tua prenotazione:

- **Servizio:** {{ $booking->service->name }}
- **Operatore:** {{ $booking->operator->name }}
- **Quando:** {{ $booking->starts_at->format('d/m/Y H:i') }}

Se non puoi venire, annulla dalla pagina "Le mie prenotazioni" così liberi l'orario per altri.

<x-mail::button :url="route('bookings.index')">
Le mie prenotazioni
</x-mail::button>

Grazie,<br>
{{ config('app.name') }}
</x-mail::message>