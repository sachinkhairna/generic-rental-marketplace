<?php
namespace App\Services;

use App\Repositories\ModerationRepository;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ModerationService
{
    protected $repo;

    public function __construct(ModerationRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getStats() { return $this->repo->getStats(); }
    public function getReports($perPage = 10) { return $this->repo->getReports($perPage); }
    public function findById($id) { return $this->repo->findById($id); }

    /**
     * Resolve a report and take action against the target.
     */
    public function resolveReport($id, $action, $moderatorId)
    {
        $report = $this->findById($id);
        $target = $report->reportable; // The Product or User being reported

        DB::beginTransaction();
        try {
            // 1. Update Report Status
            $this->repo->updateStatus($id, 'resolved', $action, $moderatorId);

            // 2. Take Action on the Target
            if ($target instanceof User) {
                $this->handleUserAction($target, $action);
            } elseif ($target instanceof \App\Models\Product) {
                $this->handleProductAction($target, $action);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }

    protected function handleUserAction(User $user, $action)
    {
        if ($action === 'user_suspended') {
            $user->update(['status' => 'suspended']);
        } elseif ($action === 'user_banned') {
            $user->update(['status' => 'suspended']); // Or delete/deactivate
        } elseif ($action === 'warning') {
            // Logic to send warning email/notification
        }
    }

    protected function handleProductAction($product, $action)
    {
        if ($action === 'content_removed') {
            $product->update(['status' => 'rejected']); // Or delete
        }
    }
}
