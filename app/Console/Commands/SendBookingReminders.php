<?php

namespace App\Console\Commands;

use App\Mail\BookingReminder;
use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendBookingReminders extends Command
{
    protected $signature = 'bookings:send-reminders';

    protected $description = 'Invia il promemoria per le prenotazioni di domani';

    public function handle(): int
    {
        $start = now()->addDay()->startOfDay();
        $end = $start->copy()->endOfDay();

        $bookings = Booking::with(['user', 'service', 'operator'])
            ->where('status', 'confirmed')
            ->whereNull('reminder_sent_at')
            ->whereBetween('starts_at', [$start, $end])
            ->get();

        foreach ($bookings as $booking) {
            Mail::to($booking->user)->queue(new BookingReminder($booking));

            $booking->update(['reminder_sent_at' => now()]);
        }

        $this->info("Promemoria inviati: {$bookings->count()}");

        return self::SUCCESS;
    }
}