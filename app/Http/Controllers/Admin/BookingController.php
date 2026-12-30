<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $stats = $this->bookingService->getStats();
        $bookings = $this->bookingService->getAll(15);

        return view('admin.bookings.index', compact('stats', 'bookings'));
    }

    public function show($id)
    {
        $booking = $this->bookingService->findById($id);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,active,completed,cancelled,rejected',
            'rejection_reason' => 'nullable|required_if:status,rejected,cancelled|string|min:5',
        ]);

        $this->bookingService->adminUpdateStatus(
            (int) $id,
            $request->status,
            $request->rejection_reason
        );

        return redirect()->route('admin.bookings.show', $id)
            ->with('success', 'Booking status updated successfully.');
    }
}
