<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Customer;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['room', 'customer'])->latest()->get();
        return view('bookings-list', compact('bookings'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'available')->get();
        return view('bookings-create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string|max:255',
            'room_id'          => 'required|exists:rooms,id',
            'check_in'         => 'required|date',
            'check_out'        => 'required|date|after:check_in',
            'num_guests'       => 'required|integer|min:1|max:10',
            'special_requests' => 'nullable|string',
        ]);

        $customer = Customer::firstOrCreate(
            ['email' => $request->customer_email],
            [
                'name'    => $request->customer_name,
                'phone'   => $request->customer_phone,
                'address' => $request->customer_address,
            ]
        );

        Booking::create([
            'room_id'          => $request->room_id,
            'customer_id'      => $customer->id,
            'check_in'         => $request->check_in,
            'check_out'        => $request->check_out,
            'num_guests'       => $request->num_guests,
            'special_requests' => $request->special_requests,
            'status'           => 'pending',
        ]);

        Room::find($request->room_id)->update(['status' => 'occupied']);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully!');
    }

    public function approve($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'confirmed']);
        return redirect()->route('bookings.index')->with('success', 'Booking approved!');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        Room::find($booking->room_id)->update(['status' => 'available']);
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted!');
    }
}