<?php
namespace App\Repositories;

use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ModerationRepository
{
    public function getStats()
    {
        return [
            'total_reports' => Report::count(),
            'pending_reviews' => Report::where('status', 'pending')->count(),
            'fake_listings' => Report::where('reason', 'Fake Listing')->count(),
            'spam_detected' => Report::where('reason', 'Spam')->count(),
            'trust_score_avg' => User::where('role', 'vendor')->avg('trust_score') ?? 0,
        ];
    }

    public function getReports($perPage = 10)
    {
        return Report::with(['reporter', 'reportable', 'moderator'])
            ->latest()
            ->paginate($perPage);
    }

    public function findById($id)
    {
        return Report::with(['reporter', 'reportable', 'moderator'])->findOrFail($id);
    }

    public function updateStatus($id, $status, $actionTaken, $moderatorId)
    {
        return Report::where('id', $id)->update([
            'status' => $status,
            'action_taken' => $actionTaken,
            'moderator_id' => $moderatorId,
        ]);
    }
}
