<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
class CheckoutController extends Controller
{
    /**
     * Show the checkout page with calculated totals
     */
    public function index(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->with(['vendor', 'category'])->firstOrFail();

        // Get dates and quantity from URL parameters (passed from the product page form)
        $startDate = $request->get('start_date', date('Y-m-d'));
        $endDate = $request->get('end_date', date('Y-m-d', strtotime('+1 day')));
        $quantity = $request->get('quantity', 1);

        // Calculate duration in days
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $days = $start->diffInDays($end);
        if ($days < 1) $days = 1; // Minimum 1 day

        // Calculate Total Price
        // Note: Adjust logic if your rental_type is 'hourly' or 'monthly'
        $totalPrice = $product->price_per_unit * $quantity * $days;
        $deposit = $product->security_deposit * $quantity;
        $grandTotal = $totalPrice + $deposit;

        return view('customer.checkout.index', compact(
            'product', 'startDate', 'endDate', 'quantity',
            'days', 'totalPrice', 'deposit', 'grandTotal'
        ));
    }

    /**
     * Process the booking and payment
     */
    public function process(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'start_date' => 'required|date|after_or_equal:today',
        'end_date' => 'required|date|after:start_date',
        'quantity' => 'required|integer|min:1',
        'total_amount' => 'required|numeric|min:0',
    ]);

    $product = Product::findOrFail($request->product_id);

    // Check availability
    if ($product->available_quantity < $request->quantity) {
        return back()->withErrors(['quantity' => 'Not enough units available.']);
    }

    // Calculate rental duration
    $start = Carbon::parse($request->start_date);
    $end = Carbon::parse($request->end_date);
    $days = $start->diffInDays($end);
    if ($days < 1) $days = 1;

    // Calculate amounts
    $subtotal = $product->price_per_unit * $request->quantity * $days;
    $securityDeposit = $product->security_deposit * $request->quantity;
    $platformFee = $subtotal * 0.05; // 5% platform fee (adjust as needed)
    $taxAmount = $subtotal * 0.18; // 18% GST (adjust as needed)
    $totalAmount = $subtotal + $securityDeposit + $platformFee + $taxAmount;
    $vendorPayout = $subtotal - $platformFee; // What vendor gets

    DB::beginTransaction();
    try {
        // 1. Create Booking with ALL required fields
        $booking = Booking::create([
            'booking_number' => 'BK-' . strtoupper(substr(md5(time() . rand()), 0, 8)),
            'customer_id' => Auth::id(),
            'product_id' => $product->id,
            'vendor_id' => $product->vendor_id,
            'rental_type' => $product->rental_type, // 👈 REQUIRED
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'quantity' => $request->quantity,
            'price_per_unit' => $product->price_per_unit, // 👈 REQUIRED
            'subtotal' => $subtotal, // 👈 REQUIRED
            'security_deposit' => $securityDeposit,
            'platform_fee' => $platformFee,
            'tax_amount' => $taxAmount,
            'discount_amount' => 0,
            'delivery_charge' => 0,
            'total_amount' => $totalAmount,
            'vendor_payout' => $vendorPayout, // 👈 REQUIRED
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => $request->payment ?? 'razorpay',
        ]);

        DB::commit();

        // TODO: Redirect to payment gateway (Razorpay) here
        // For now, just redirect to bookings page
        return redirect()->route('customer.bookings')
            ->with('success', 'Booking created successfully! Please complete payment.');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Booking failed: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Booking failed: ' . $e->getMessage()]);
    }
}
}
