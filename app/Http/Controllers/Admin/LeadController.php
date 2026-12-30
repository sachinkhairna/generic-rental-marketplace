<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\LeadMatchingService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function __construct(protected LeadMatchingService $matchingService)
    {
    }

    public function index(Request $request)
    {
        $query = Lead::with(['customer:id,name,email,phone', 'items.category'])
            ->withCount('quotes')
            ->latest();

        if ($request->filled('moderation_status')) {
            $query->where('moderation_status', $request->moderation_status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('location', 'like', "%{$s}%")
                  ->orWhere('contact_name', 'like', "%{$s}%");
            });
        }

        $leads = $query->paginate(20)->withQueryString();
        $pendingCount = Lead::where('moderation_status', 'pending')->count();

        return view('admin.leads.index', compact('leads', 'pendingCount'));
    }

    public function approve(Lead $lead)
    {
        $lead->update([
            'moderation_status' => 'approved',
            'status' => $lead->status === 'pending' ? 'active' : $lead->status,
        ]);

        // Notify matching verified sellers once Admin approves requirement
        $this->matchingService->notifyMatchingVendors($lead);

        return back()->with('success', "Requirement \"{$lead->title}\" approved and matched with verified sellers.");
    }

    public function reject(Request $request, Lead $lead)
    {
        $lead->update([
            'moderation_status' => 'rejected',
            'status' => 'cancelled',
        ]);

        return back()->with('success', "Requirement \"{$lead->title}\" rejected.");
    }
}
