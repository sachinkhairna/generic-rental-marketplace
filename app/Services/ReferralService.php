<?php

namespace App\Services;

use App\Repositories\ReferralRepository;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    protected $repo;

    public function __construct(ReferralRepository $repo)
    {
        $this->repo = $repo;
    }

    // --- Basic Operations ---
    public function getAll()
    {
        return $this->repo->getAll();
    }

    public function getStats()
    {
        return $this->repo->getStats();
    }

    /**
     * Approve a referral payout and credit the amount to the Referrer's Wallet.
     */
    public function approvePayout($id)
    {
        $referral = $this->repo->approvePayout($id);

        // Business Logic: Referrer च्या Wallet मध्ये पैसे जमा करा
        if ($referral->payout_status === 'paid' && $referral->status === 'successful') {
            $referrer = User::findOrFail($referral->referrer_id);

            // Wallet balance update करा (समजा users table मध्ये wallet_balance column आहे)
            $referrer->increment('wallet_balance', $referral->reward_amount);

            // Optional: Wallet transaction history table मध्ये entry add करा.
            // WalletTransaction::create([...]);
        }

        return $referral;
    }

    // --- Business Logic ---

    /**
     * Create a new referral record when a new user signs up using a referral code.
     */
    public function createReferral($referrerId, $refereeId)
    {
        // Prevent self-referral
        if ($referrerId === $refereeId) {
            return false;
        }

        // Check if already referred
        $existingReferral = Referral::where('referrer_id', $referrerId)
                                    ->where('referee_id', $refereeId)
                                    ->first();

        if ($existingReferral) {
            return false;
        }

        // Create pending referral
        return Referral::create([
            'referrer_id' => $referrerId,
            'referee_id' => $refereeId,
            'status' => 'pending',
            'reward_amount' => 100.00, // Default reward amount (can be fetched from settings)
            'payout_status' => 'unpaid',
        ]);
    }

    /**
     * Mark referral as successful when the referred user completes their first booking.
     */
    public function markReferralSuccessful($refereeId)
    {
        $referral = Referral::where('referee_id', $refereeId)
                            ->where('status', 'pending')
                            ->first();

        if ($referral) {
            $referral->update(['status' => 'successful']);
            return $referral;
        }

        return null;
    }
}
