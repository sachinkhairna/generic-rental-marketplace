<?php
namespace App\Repositories;
use App\Models\Referral;

class ReferralRepository {
    public function getAll() { return Referral::with(['referrer', 'referee'])->latest()->get(); }
    public function getStats() {
        return [
            'total' => Referral::count(),
            'successful' => Referral::where('status', 'successful')->count(),
            'total_payout' => Referral::where('payout_status', 'paid')->sum('reward_amount'),
            'pending_payout' => Referral::where('status', 'successful')->where('payout_status', 'unpaid')->sum('reward_amount'),
        ];
    }
    public function approvePayout($id) {
        $referral = Referral::findOrFail($id);
        $referral->update(['payout_status' => 'paid']);
        return $referral;
    }
}
