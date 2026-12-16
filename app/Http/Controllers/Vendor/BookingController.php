<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\VendorBookingCreateRequest;
use App\Http\Requests\VendorBookingStatusRequest;
use App\Services\BookingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class BookingController extends Controller
{
    protected $bookingService;


    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {

        return view('vendor.bookings.index');
    }

    // 👇 Yajra DataTables Endpoint
    public function getData(Request $request)
{
    $vendorId = auth()->id();

    // 👇 1. DEBUG: Log the request to see what's happening
    Log::info('Vendor Bookings DataTable Request', [
        'vendor_id' => $vendorId,
        'request_data' => $request->all()
    ]);

    $query = $this->bookingService->getQueryForVendor($vendorId);

    // 👇 2. DEBUG: Log the count BEFORE filtering
    Log::info('Total Bookings for Vendor BEFORE filters', ['count' => $query->count()]);

    // 👇 3. Fixed Global Search (matches the new JS custom_search)
    if ($request->filled('custom_search')) {
        $search = $request->custom_search;
        $query->where(function($q) use ($search) {
            $q->where('booking_number', 'like', "%{$search}%")
              ->orWhereHas('customer', fn($q) => $q->where('name', 'like', "%{$search}%"))
              ->orWhereHas('product', fn($q) => $q->where('name', 'like', "%{$search}%"));
        });
    }

    // 👇 4. Fixed Custom Filter (matches the new JS custom_status)
    if ($request->filled('custom_status')) {
        $query->where('status', $request->custom_status);
    }

    // 👇 5. DEBUG: Log the count AFTER filtering
    Log::info('Total Bookings for Vendor AFTER filters', ['count' => $query->count()]);

    return DataTables::eloquent($query)
     ->addColumn('booking_info', function ($booking) {
                return '
                    <div>
                        <span class="font-bold text-gray-900">#' . e($booking->booking_number) . '</span>
                        <p class="text-xs text-gray-500">' . $booking->created_at->format('d M Y, h:i A') . '</p>
                    </div>
                ';
            })
       ->addColumn('customer', function ($booking) {
                return '
                    <div class="flex items-center">
                        <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs mr-2">
                            ' . strtoupper(substr($booking->customer->name, 0, 1)) . '
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">' . e($booking->customer->name) . '</p>
                            <p class="text-xs text-gray-500">' . e($booking->customer->phone) . '</p>
                        </div>
                    </div>
                ';
            })
            ->addColumn('product', function ($booking) {
                return '
                    <div>
                        <p class="text-sm text-gray-900 font-medium">' . e($booking->product->name) . '</p>
                        <p class="text-xs text-gray-500 capitalize">' . str_replace('_', ' ', $booking->rental_type) . ' • ' . $booking->quantity . ' units</p>
                    </div>
                ';
            })
            ->addColumn('dates', function ($booking) {
                return '
                    <div class="text-sm text-gray-900">
                        ' . $booking->start_date->format('d M') . ' - ' . $booking->end_date->format('d M Y') . '
                    </div>
                ';
            })
            ->addColumn('amount', function ($booking) {
                $badge = $booking->payment_status === 'paid'
                    ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mt-1">Paid</span>'
                    : '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800 mt-1">Pending</span>';

                return '
                    <p class="text-sm font-bold text-gray-900">₹' . number_format($booking->total_amount) . '</p>
                    ' . $badge . '
                ';
            })
            ->addColumn('status', function ($booking) {
                $colors = [
                    'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                    'confirmed' => 'bg-blue-100 text-blue-800 border-blue-200',
                    'active' => 'bg-purple-100 text-purple-800 border-purple-200',
                    'completed' => 'bg-green-100 text-green-800 border-green-200',
                    'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                    'rejected' => 'bg-gray-100 text-gray-800 border-gray-200',
                ];
                $icons = ['pending' => '⏳', 'confirmed' => '✅', 'active' => '🔵', 'completed' => '✔️', 'cancelled' => '❌', 'rejected' => '🚫'];
                $class = $colors[$booking->status] ?? 'bg-gray-100 text-gray-800';

                return '
                    <span class="px-3 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full border ' . $class . '">
                        <span class="mr-1.5">' . ($icons[$booking->status] ?? '•') . '</span>
                        ' . ucfirst($booking->status) . '
                    </span>
                ';
            })
            ->addColumn('actions', function($booking) {
            $html = '<div class="flex justify-end gap-2 text-sm">';

            // Always show View button
            $html .= '<a href="'.route('vendor.bookings.show', $booking->id).'" class="text-blue-600 hover:text-blue-900 font-medium">View</a>';

            // Dynamic Action Buttons
            if ($booking->status === 'pending') {
                $html .= '<button onclick="updateBookingStatus('.$booking->id.', \'confirmed\')" class="text-green-600 hover:text-green-900 font-medium">Accept</button>';
                $html .= '<button onclick="promptRejection('.$booking->id.')" class="text-red-600 hover:text-red-900 font-medium">Reject</button>';
            } elseif ($booking->status === 'confirmed') {
                $html .= '<button onclick="updateBookingStatus('.$booking->id.', \'active\')" class="text-purple-600 hover:text-purple-900 font-medium">Start</button>';
            } elseif ($booking->status === 'active') {
                // 👇 THE "COMPLETED" BUTTON APPEARS HERE
                $html .= '<button onclick="updateBookingStatus('.$booking->id.', \'completed\')" class="text-green-600 hover:text-green-900 font-bold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Complete
                          </button>';
            }

            $html .= '</div>';
            return $html;
        })

            ->rawColumns(['booking_info', 'customer', 'product', 'dates', 'amount', 'status', 'actions'])
            ->make(true);
}
    public function create()
    {
        $vendorId = auth()->id();

        // Get active products belonging to this vendor
        $products = \App\Models\Product::where('vendor_id', $vendorId)
            ->where('status', 'active')
            ->get(['id', 'name', 'price_per_unit', 'security_deposit', 'rental_type']);

        // Get existing customers (users with role 'customer')
        $customers = \App\Models\User::where('role', 'customer')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone']);

        return view('vendor.bookings.create', compact('products', 'customers'));
    }

    public function store(VendorBookingCreateRequest $request)
{
    try {
        $validated = $request->validated();

        // 👇 1. CALCULATE SUBTOTAL (Price × Quantity)
        $validated['subtotal'] = $validated['price_per_unit'] * $validated['quantity'];

        // 👇 2. Set defaults for optional fields to prevent null errors
        $validated['security_deposit'] = $validated['security_deposit'] ?? 0;
        $validated['delivery_charge'] = $validated['delivery_charge'] ?? 0;
        $validated['platform_fee'] = $validated['platform_fee'] ?? 0;
        $validated['tax_amount'] = $validated['tax_amount'] ?? 0;
        $validated['discount_amount'] = $validated['discount_amount'] ?? 0;

        // 👇 3. Set default status for manual bookings
        $validated['status'] = 'pending';

        // 👇 4. Calculate Vendor Payout (Total - Platform Fee - Tax)
        $validated['vendor_payout'] = max(0, $validated['total_amount'] - $validated['platform_fee'] - $validated['tax_amount']);

        // Save to database
        $this->bookingService->create($validated);

        return redirect()->route('vendor.bookings.index')
            ->with('success', 'Booking created successfully!');

    } catch (\Exception $e) {
        Log::error('BOOKING CREATE FAILED: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'data' => $request->all()
        ]);

        return back()->withInput()->withErrors([
            'debug_error' => 'SYSTEM ERROR: ' . $e->getMessage()
        ]);
    }
}
    public function show($id)
    {
        $booking = $this->bookingService->findById($id, auth()->id());
        return view('vendor.bookings.show', compact('booking'));
    }

    public function updateStatus(VendorBookingStatusRequest $request, $id)
{
    try {
        // 👇 Handle both JSON and form data
        $status = $request->input('status');
        $rejectionReason = $request->input('rejection_reason');
        $vendorNotes = $request->input('vendor_notes');

        $this->bookingService->updateStatus(
            $id,
            auth()->id(),
            $status,
            $rejectionReason,
            $vendorNotes
        );
        return response()->json(['success' => true, 'message' => 'Booking status updated successfully.']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

    public function contactCustomer($id)
    {
        $booking = $this->bookingService->findById($id, auth()->id());
        return view('vendor.bookings.contact', compact('booking'));
    }

    public function sendMessage(Request $request, $id)
    {
        $booking = $this->bookingService->findById($id, auth()->id());

        $request->validate([
            'message' => 'required|string|max:1000',
            'contact_method' => 'required|in:email,whatsapp,sms',
        ]);

        // TODO: Integrate with Email/WhatsApp/SMS service here
        return back()->with('success', 'Message sent successfully to ' . $booking->customer->name);
    }

    public function viewOnMap($id)
    {
        $booking = $this->bookingService->findById($id, auth()->id());

        $location = [
            'address' => $booking->delivery_address ?? 'Address not provided',
            'latitude' => $booking->delivery_latitude ?? 21.1702,
            'longitude' => $booking->delivery_longitude ?? 72.8311,
            'customer_name' => $booking->customer->name,
            'customer_phone' => $booking->customer->phone,
        ];

        return view('vendor.bookings.map', compact('booking', 'location'));
    }

    public function downloadInvoice($id)
    {
        $booking = $this->bookingService->findById($id, auth()->id());
        $pdf = Pdf::loadView('vendor.bookings.invoice', compact('booking'));
        return $pdf->download('Invoice-' . $booking->booking_number . '.pdf');
    }
}
