<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadItem;
use App\Models\VendorQuote;
use App\Models\VendorQuoteItem;
use App\Services\LeadMatchingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    protected $matchingService;

    public function __construct(LeadMatchingService $matchingService)
    {
        $this->matchingService = $matchingService;
    }

    /**
     * Show matching leads for this vendor
     */
    public function index(Request $request)
    {
        $vendor = auth()->user();

        // Get leads that match this vendor's categories and location
        $leads = Lead::where('status', 'active')
            ->where('moderation_status', 'approved')
            ->whereDoesntHave('quotes', function($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            }) // Exclude leads vendor already quoted on
            ->whereHas('items', function($q) use ($vendor) {
                // Match by vendor's product categories
                $q->whereIn('category_id', function($subQ) use ($vendor) {
                    $subQ->select('category_id')
                         ->from('products')
                         ->where('vendor_id', $vendor->id)
                         ->where('status', 'active');
                });

                // Also match by location if vendor has city set
                if ($vendor->city) {
                    $q->where(function($subQ) use ($vendor) {
                        $subQ->whereHas('lead', function($leadQ) use ($vendor) {
                            $leadQ->where('location', 'like', '%' . $vendor->city . '%');
                        });
                    });
                }
            })
            ->with(['customer:id,name,phone', 'items.category'])
            ->latest()
            ->paginate(10);

        return view('vendor.leads.index', compact('leads'));
    }

    /**
     * Show lead details and submit quote
     */
    public function show(Lead $lead)
    {
        $vendor = auth()->user();

        // Check if vendor already quoted
        $existingQuote = VendorQuote::where('lead_id', $lead->id)
            ->where('vendor_id', $vendor->id)
            ->first();

        if ($existingQuote) {
            return redirect()->route('vendor.leads.index')
                ->with('info', 'You have already submitted a quote for this requirement.');
        }

        // Check if vendor matches this lead (prevent direct URL access)
        $matchScore = $this->matchingService->calculateMatchScore($vendor, $lead, $lead->items);

        if ($matchScore < 30) {
            return redirect()->route('vendor.leads.index')
                ->with('error', 'This requirement does not match your services.');
        }

        return view('vendor.leads.show', compact('lead', 'matchScore'));
    }

    /**
     * Submit quote for a lead
     */
    public function submitQuote(Request $request, Lead $lead)
    {
        $vendor = auth()->user();

        $validated = $request->validate([
            'total_amount' => 'required|numeric|min:0',
            'proposal' => 'required|string|min:20',
            'valid_until' => 'required|date|after:today',
            'quote_items' => 'required|array|min:1',
            'quote_items.*.lead_item_id' => 'required|exists:lead_items,id',
            'quote_items.*.item_description' => 'required|string|max:255',
            'quote_items.*.quantity' => 'required|integer|min:1',
            'quote_items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Create main quote
            $quote = VendorQuote::create([
                'lead_id' => $lead->id,
                'vendor_id' => $vendor->id,
                'total_amount' => $validated['total_amount'],
                'proposal' => $validated['proposal'],
                'valid_until' => $validated['valid_until'],
                'status' => 'pending',
                'match_score' => $this->matchingService->calculateMatchScore($vendor, $lead, $lead->items),
            ]);

            // Create quote items
            foreach ($validated['quote_items'] as $itemData) {
                VendorQuoteItem::create([
                    'quote_id' => $quote->id,
                    'lead_item_id' => $itemData['lead_item_id'],
                    'item_description' => $itemData['item_description'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $itemData['quantity'] * $itemData['unit_price'],
                ]);
            }

            DB::commit();

            // TODO: Send notification to customer
            // Notification::send($lead->customer, new NewQuoteNotification($quote));

            return redirect()->route('vendor.leads.index')
                ->with('success', 'Your quote has been submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to submit quote. Please try again.');
        }
    }
}
