<?php

namespace App\Services;

use App\Models\Booking;
use App\Repositories\BookingRepository;
use Illuminate\Support\Facades\DB;

class BookingService
{
    protected $repo;

    public function __construct(BookingRepository $repo)
    {
        $this->repo = $repo;
    }
    public function create(array $data)
    {
        return $this->repo->create($data);
    }
    public function getAll($perPage = 20)
    {
        return $this->repo->getAll($perPage);
    }
public function getQueryForVendor($vendorId)
    {
        return $this->repo->getQueryForVendor($vendorId);
    }
    public function findById($id)
    {
        return $this->repo->findById($id);
    }

    public function getStats()
    {
        return $this->repo->getStats();
    }

  public function updateStatus($id, $vendorId, $status, $reason = null, $vendorNotes = null)
    {
        DB::beginTransaction();
        try {
            // 1. Find booking AND ensure it belongs to this specific vendor (Security)
            $booking = Booking::where('id', $id)
                              ->where('vendor_id', $vendorId)
                              ->firstOrFail();

            // 2. Define valid state transitions to prevent illegal jumps
            $validTransitions = [
                'pending'   => ['confirmed', 'rejected', 'cancelled'],
                'confirmed' => ['active', 'cancelled'],
                'active'    => ['completed', 'cancelled'],
            ];

            if (!isset($validTransitions[$booking->status]) || !in_array($status, $validTransitions[$booking->status])) {
                throw new \RuntimeException("Invalid status transition from '{$booking->status}' to '{$status}'.");
            }

            // 3. Validate reason for specific statuses
            if (in_array($status, ['rejected', 'cancelled']) && empty($reason)) {
                throw new \RuntimeException("A reason is required when rejecting or cancelling a booking.");
            }

            // 4. Update the booking
            $booking->status = $status;

            if ($reason) {
                $booking->rejection_reason = $reason;
            }

            if ($vendorNotes) {
                $booking->vendor_notes = $vendorNotes;
            }

            $booking->save();

            // TODO: Dispatch Notification to Customer here
            // e.g., Notification::send($booking->customer, new BookingStatusChanged($booking));

            DB::commit();
            return $booking;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Admin-level booking status update (supports transitioning or overriding any booking).
     */
    public function adminUpdateStatus(int $id, string $status, ?string $reason = null): Booking
    {
        return $this->repo->updateStatus($id, $status, $reason);
    }
}
