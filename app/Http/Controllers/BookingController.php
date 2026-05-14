<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Seat;
use App\Models\ShowingTime;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class BookingController extends Controller
{
    public function bookingSeats(Request $request)
    {
        $request->validate([
            'showing_time_id' => 'required|exists:showing_times,id',
            'ticket_id' => 'required|exists:tickets,id',
            'seat_id' => 'required|array',
            'seat_id.*' => 'exists:seats,id',
            'snacks' => 'nullable|array',
            'snacks.*.id' => 'exists:snacks,id',
            'snacks.*.quantity' => 'integer|min:1',
        ]);

        $showtime = ShowingTime::findOrFail($request->showing_time_id);

        return DB::transaction(function () use ($request, $showtime) {
            $selectedSeats = Seat::whereIn('id', $request->seat_id)
                ->whereHas('bookings', function ($query) use ($showtime) {
                    $query->where('showing_time_id', $showtime->id);
                }, '=', 0)
                ->lockForUpdate()
                ->get();

            // Check availability
            if ($selectedSeats->contains('status', 'booked')) {
                $bookedSeats = Seat::whereIn('id', $request->seat_id)
                    ->whereHas('bookings', function ($query) use ($showtime) {
                        $query->where('showing_time_id', $showtime->id);
                    }, '=', 0)
                    ->where('status', 'booked') // or whatever status indicates booked
                    ->pluck('id');
                return response()->json(['error' => 'the following seats are no longer available:' . $bookedSeats], 409);
            }

            // Mark seats as booked
            $selectedSeats->each->update(['status' => 'booked']);

            // Create booking
            $ticket = Ticket::findOrFail($request->ticket_id);
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'showing_time_id' => $showtime->id,
                'seat_ids' => $request->seat_id,
                'booking_price' => $ticket->quantity * $ticket->price,
            ]);
            $booking->seats()->attach($selectedSeats);

            if (isset($validated['snacks'])) {
                foreach ($validated['snacks'] as $snack) {
                    $booking->snacks()->attach($snack['id'], ['quantity' => $snack['quantity']]);
                }
            }

            // Broadcast seat status update via Laravel Echo
            // \Log::info('Booking confirmed: ' . $booking->id);

            return response()->json([
                'message' => 'Booking confirmed!',
                'booking' => $booking,
                'snacks' => 'the snacks are',
                $booking->load('snacks.type')
            ], 201);
        });
    }

    public function getAvailableSeats($id)
    {
        $showtime = ShowingTime::findOrFail($id);
        $availableSeats = Seat::whereHas('bookings', function ($query) use ($showtime) {
            $query->where('showing_time_id', $showtime->id);
        }, '=', 0)
            ->where('status', 'available')
            ->pluck('id');

        return response()->json(['message' => 'the following seats are available:' .  $availableSeats], 200);
    }
}
