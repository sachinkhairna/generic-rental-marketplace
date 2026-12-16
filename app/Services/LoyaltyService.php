<?php

namespace App\Services;

use App\Repositories\LoyaltyRepository;
use App\Models\LoyaltyTier;
use App\Models\User;

class LoyaltyService
{
    protected $repo;

    public function __construct(LoyaltyRepository $repo)
    {
        $this->repo = $repo;
    }

    // --- Basic CRUD Operations ---
    public function getAll()
    {
        return $this->repo->getAll();
    }

    public function findById($id)
    {
        return $this->repo->findById($id);
    }

    public function create(array $data)
    {
        return $this->repo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repo->delete($id);
    }

    // --- Business Logic ---

    /**
     * Calculate and assign the correct Loyalty Tier to a User based on their booking count.
     */
    public function calculateUserTier(User $user)
    {
        // समजा User कडे 'bookings_count' नावाचे field आहे किंवा आपण bookings relationship वापरू शकतो.
        // $bookingCount = $user->bookings()->where('status', 'completed')->count();
        $bookingCount = $user->bookings_count ?? 0;

        // Find the tier where user's booking count falls between min and max
        $tier = LoyaltyTier::where('is_active', true)
            ->where('min_bookings', '<=', $bookingCount)
            ->where(function($query) use ($bookingCount) {
                $query->where('max_bookings', '>=', $bookingCount)
                      ->orWhereNull('max_bookings'); // Unlimited max bookings
            })
            ->orderBy('min_bookings', 'desc')
            ->first();

        // Update user's tier if it has changed
        if ($tier && $user->loyalty_tier_id !== $tier->id) {
            $user->update(['loyalty_tier_id' => $tier->id]);
        }

        return $tier;
    }

    /**
     * Add Loyalty Points to a user's account after a successful booking.
     */
    public function addLoyaltyPoints(User $user, $bookingAmount)
    {
        // Logic: ₹1000 booking = 50 points (Example)
        $pointsEarned = floor($bookingAmount / 1000) * 50;

        if ($pointsEarned > 0) {
            $user->increment('loyalty_points', $pointsEarned);

            // Tier recalculate करा कारण points/bookings वाढले आहेत
            $this->calculateUserTier($user);
        }

        return $pointsEarned;
    }
}
