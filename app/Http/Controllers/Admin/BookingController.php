<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = CarbonImmutable::parse($validated['date'] ?? now()->toDateString());

        $bookingsByOperator = Booking::with(['service', 'operator', 'user'])
            ->whereBetween('starts_at', [$date->startOfDay(), $date->endOfDay()])
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn ($booking) => $booking->operator->name);

        return view('admin.bookings.index', compact('date', 'bookingsByOperator'));
    }

    public function cancel(Booking $booking)
    {
        abort_unless($booking->canBeCancelled(), 422);

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Prenotazione annullata');
    }
}