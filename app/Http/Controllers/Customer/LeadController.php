<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadItem;
use App\Models\Category;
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
public function index()
{
    $user = auth()->user();

    // Fetch all leads for this customer, with quote counts
    $leads = Lead::where('customer_id', $user->id)
        ->withCount('quotes') // Adds a 'quotes_count' attribute
        ->with(['items.category'])
        ->latest()
        ->paginate(10);

    return view('customer.leads.index', compact('leads'));
}
    public function create()
{
    $categories = Category::where('is_active', true)
        ->whereNull('parent_id')
        ->with('children')
        ->get(['id', 'name', 'slug']);

    // 🧮 Generate random math question for bot protection
    session([
        'math_num1' => rand(1, 9),
        'math_num2' => rand(1, 9),
    ]);

    return view('customer.leads.create', compact('categories'));
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            // Lead details
            'title' => 'required|string|max:255',
            'lead_type' => 'required|in:product_rental,event,service',
            'event_type' => 'nullable|in:wedding,birthday,corporate,garba,navratri,other',
            'event_date' => 'nullable|date|after_or_equal:today',
            'guest_count' => 'nullable|integer|min:1',
            'location' => 'required|string|max:255',
            'pincode' => 'nullable|string|max:10',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0|gte:budget_min',
            'description' => 'required|string|min:20',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'nullable|email|max:255',
             'website_url' => 'nullable|empty', // Honeypot must be empty
        'math_answer' => 'required|numeric',

            // Lead items (dynamic array)
            'items' => 'required|array|min:1',
            'items.*.category_id' => 'required|exists:categories,id',
            'items.*.subcategory_id' => 'nullable|exists:categories,id',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'nullable|string|max:50',
            'items.*.specifications' => 'nullable|string|max:1000',
            'items.*.estimated_price' => 'nullable|numeric|min:0',
        ]);
        if (!empty($request->website_url)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bot activity detected.',
                    'errors' => ['website_url' => ['Bot activity detected.']],
                ], 422);
            }
            return back()->withErrors(['website_url' => 'Bot activity detected.'])->withInput();
        }

        // 2. Check Math Answer
        $expectedAnswer = (int) session('math_num1') + (int) session('math_num2');
        if ((int) $validated['math_answer'] !== $expectedAnswer) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Incorrect math answer. Please try again.',
                    'errors' => ['math_answer' => ['Incorrect math answer. Please try again.']],
                ], 422);
            }
            return back()->withErrors(['math_answer' => 'Incorrect math answer. Please try again.'])->withInput();
        }
        DB::beginTransaction();

        try {
            // Create lead (starts in pending Admin moderation before matching sellers)
            $lead = Lead::create([
                'customer_id' => auth()->id(),
                'title' => $validated['title'],
                'lead_type' => $validated['lead_type'],
                'event_type' => $validated['event_type'] ?? null,
                'event_date' => $validated['event_date'] ?? null,
                'guest_count' => $validated['guest_count'] ?? null,
                'location' => $validated['location'],
                'pincode' => $validated['pincode'] ?? null,
                'budget_min' => $validated['budget_min'] ?? null,
                'budget_max' => $validated['budget_max'] ?? null,
                'description' => $validated['description'],
                'status' => 'pending',
                'moderation_status' => 'pending',
                'contact_name' => $validated['contact_name'],
                'contact_phone' => $validated['contact_phone'],
                'contact_email' => $validated['contact_email'] ?? null,
            ]);

            // Create lead items
            foreach ($validated['items'] as $itemData) {
                LeadItem::create([
                    'lead_id' => $lead->id,
                    'category_id' => $itemData['category_id'],
                    'subcategory_id' => $itemData['subcategory_id'] ?? null,
                    'item_name' => $itemData['item_name'],
                    'quantity' => $itemData['quantity'],
                    'unit' => $itemData['unit'] ?? null,
                    'specifications' => $itemData['specifications'] ?? null,
                    'estimated_price' => $itemData['estimated_price'] ?? null,
                ]);
            }

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your requirement has been submitted for Admin approval! Added to your Event Calendar.',
                    'redirect_url' => route('customer.calendar.index', array_filter([
                        'month' => $lead->event_date?->format('Y-m'),
                    ])),
                ]);
            }

            return redirect()->route('customer.dashboard')
                ->with('success', 'Your requirement has been submitted! Once approved by Admin, matching verified sellers will send quotes.');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => app()->environment('local') ? ('Error: ' . $e->getMessage()) : 'Something went wrong. Please try again.',
                ], 500);
            }

    // In development, show the actual error
    if (app()->environment('local')) {
        return back()->with('error', 'Error: ' . $e->getMessage())
            ->withInput();
    }

    return back()->with('error', 'Something went wrong. Please try again.')
        ->withInput();
}
    }

    public function show($id)
    {
        $lead = Lead::where('customer_id', auth()->id())
            ->with(['items.category', 'items.subcategory', 'quotes.vendor'])
            ->findOrFail($id);

        return view('customer.leads.show', compact('lead'));
    }

    public function acceptQuote($leadId, $quoteId)
    {
        $lead = Lead::where('customer_id', auth()->id())->findOrFail($leadId);
        $quote = $lead->quotes()->where('vendor_id', '!=', auth()->id())->findOrFail($quoteId);

        // Accept this quote
        $quote->update(['status' => 'accepted']);

        // Reject all other quotes
        $lead->quotes()->where('id', '!=', $quoteId)->update(['status' => 'rejected']);

        // Update lead status
        $lead->update(['status' => 'closed']);

        return back()->with('success', 'Quote accepted! The vendor will contact you shortly.');
    }
}
