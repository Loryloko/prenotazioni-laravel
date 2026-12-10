<?php

namespace App\Http\Controllers;

use App\Models\Operator;
use App\Models\Service;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use App\Http\Requests\BookingRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use Illuminate\Support\Facades\Gate;
use App\Mail\BookingConfirmed;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function create(Request $request, AvailabilityService $availability)
    {
        $services = Service::all();
        $service = $services->firstWhere('id', $request->query('service'));
        $operators = $service ? $service->operators()->where('active', true)->get() : collect();
        $operator = $operators->firstWhere('id', $request->query('operator'));
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = CarbonImmutable::parse($validated['date'] ?? now()->toDateString());
        $slots = $service && $operator
            ? $availability->slotsFor($operator, $service, $date)
            : collect();

        return view('bookings.create', compact('services', 'service', 'operators', 'operator', 'date', 'slots'));
    }

    public function store(BookingRequest $request, AvailabilityService $availability)
    {
        $service = Service::findOrFail($request->validated('service_id'));
        $operator = Operator::where('active', true)->findOrFail($request->validated('operator_id'));
        $startsAt = CarbonImmutable::parse($request->validated('starts_at'));

        abort_unless($operator->services()->whereKey($service->id)->exists(), 422);

        $booking = DB::transaction(function () use ($availability, $operator, $service, $startsAt, $request) {
            Operator::whereKey($operator->id)->lockForUpdate()->first();

            $isFree = $availability->slotsFor($operator, $service, $startsAt)
                ->contains(fn($slot) => $slot->equalTo($startsAt));

            if (! $isFree) {
                return null;
            }

            return $operator->bookings()->create([
                'service_id' => $service->id,
                'user_id' => $request->user()->id,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->addMinutes($service->duration),
            ]);
        });

        if (! $booking) {
            return back()
                ->withErrors(['starts_at' => 'Questo orario non è più disponibile, scegline un altro.'])
                ->withInput();
        }

        Mail::to($request->user())->queue(new BookingConfirmed($booking));
        return redirect()->route('bookings.index')->with('success', 'Prenotazione confermata');
    }

    public function index(Request $request)
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['service', 'operator'])
            ->orderBy('starts_at')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function cancel(Booking $booking)
    {
        Gate::authorize('cancel', $booking);

        abort_unless($booking->canBeCancelled(), 422);

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')->with('success', 'Prenotazione annullata');
    }
}
