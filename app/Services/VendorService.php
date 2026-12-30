<?php
namespace App\Services;

use App\Models\VendorSubscription;
use App\Repositories\VendorRepository;
use App\Mail\VendorApprovedMail;
use App\Mail\VendorRejectedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class VendorService
{
    protected $repo;
    protected $subscriptionService;

    public function __construct(VendorRepository $repo, SubscriptionService $subscriptionService)
    {
        $this->repo = $repo;
        $this->subscriptionService = $subscriptionService;
    }

    public function getAll() { return $this->repo->getAll(); }
    public function getById($id) { return $this->repo->getById($id); }
    public function create(array $data) { return $this->repo->create($data); }
    public function update($id, array $data) { return $this->repo->update($id, $data); }
    public function delete($id) { return $this->repo->delete($id); }
    public function getPending() { return $this->repo->getPending(); }

    public function approve($id)
    {
        $vendor = $this->repo->getById($id);
        $vendor->update([
            'status' => 'active',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        // Activate or queue the plan selected at vendor registration
        $pendingSub = VendorSubscription::with('plan')
            ->where('vendor_id', $vendor->id)
            ->where('status', 'pending_approval')
            ->latest('id')
            ->first();

        if ($pendingSub && $pendingSub->plan) {
            if ((float) $pendingSub->plan->price <= 0) {
                $this->subscriptionService->activatePlan($vendor, $pendingSub->plan);
                $pendingSub->delete();
            } else {
                $pendingSub->update(['status' => 'pending_payment']);
            }
        }

        Mail::to($vendor->email)->send(new VendorApprovedMail($vendor, Auth::user()->name));
        return $vendor;
    }

    public function reject($id, $reason)
    {
        $vendor = $this->repo->getById($id);
        $vendor->update(['status' => 'rejected', 'rejection_reason' => $reason]);
        Mail::to($vendor->email)->send(new VendorRejectedMail($vendor, $reason));
        return $vendor;
    }
}
