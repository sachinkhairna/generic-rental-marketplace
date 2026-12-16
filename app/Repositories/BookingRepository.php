<?php

namespace App\Repositories;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingRepository
{
    public function create(array $data)
    {
        // Generate unique booking number: BK-YYYYMMDD-RANDOM
        $data['booking_number'] = 'BK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $data['vendor_id'] = auth()->id(); // Ensure it's tied to the logged-in vendor

        // Calculate vendor payout (Total - Platform Fee - Tax)
        $data['vendor_payout'] = max(0, ($data['total_amount'] ?? 0) - ($data['platform_fee'] ?? 0) - ($data['tax_amount'] ?? 0));

        return \App\Models\Booking::create($data);
    }
     public function getQueryForVendor($vendorId)
    {
        return Booking::where('vendor_id', $vendorId)
            ->with(['customer', 'product.category'])
            ->latest();
    }
    public function getAll($perPage = 20)
    {
        return Booking::with(['customer', 'vendor', 'product'])
            ->latest()
            ->paginate($perPage);
    }

    public function findById($id)
    {
        return Booking::with(['customer', 'vendor', 'product.category'])->findOrFail($id);
    }

    public function getStats()
    {
        return [
            'completed' => Booking::where('status', 'completed')->count(),
            'active' => Booking::whereIn('status', ['confirmed', 'active'])->count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];
    }

    public function updateStatus($id, $status, $rejectionReason = null)
    {
        $booking = $this->findById($id);

        $updateData = ['status' => $status];
        if ($status === 'rejected' || $status === 'cancelled') {
            $updateData['rejection_reason'] = $rejectionReason;
        }

        $booking->update($updateData);
        return $booking;
    }
}
