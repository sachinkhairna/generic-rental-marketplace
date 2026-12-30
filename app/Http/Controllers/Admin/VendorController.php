<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\VendorService;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    protected $vendorService;

    public function __construct(VendorService $vendorService)
    {
        $this->vendorService = $vendorService;
    }

    public function index()
    {
        $vendors = $this->vendorService->getAll();
        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('admin.vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'gst' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
        ]);

        $this->vendorService->create($validated);
        return redirect()->route('admin.vendors.index')->with('success', 'Vendor created successfully.');
    }

    public function show($id)
    {
        $vendor = $this->vendorService->getById($id);
        return view('admin.vendors.show', compact('vendor'));
    }

    public function edit($id)
    {
        $vendor = $this->vendorService->getById($id);
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'gst' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8',
            'custom_commission_rate' => 'nullable|numeric|min:0|max:100',
            'custom_commission_note' => 'nullable|string|max:255',
            'custom_commission_expires_at' => 'nullable|date',
        ]);

        $this->vendorService->update($id, $validated);
        return redirect()->route('admin.vendors.index')->with('success', 'Vendor updated successfully.');
    }

    public function destroy($id)
    {
        $this->vendorService->delete($id);
        return redirect()->route('admin.vendors.index')->with('success', 'Vendor deleted successfully.');
    }

    // --- Moderation Actions ---
    public function approval()
    {
        $pendingVendors = $this->vendorService->getPending();
        return view('admin.vendors.approval', compact('pendingVendors'));
    }

    public function approve($id)
    {
        $this->vendorService->approve($id);
        return back()->with('success', 'Vendor approved and notified via email.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate(['rejection_reason' => 'required|string|min:10']);
        $this->vendorService->reject($id, $request->rejection_reason);
        return back()->with('success', 'Vendor rejected and notified via email.');
    }

    public function toggleStatus($id)
    {
        $vendor = $this->vendorService->getById($id);
        $newStatus = $vendor->status === 'active' ? 'suspended' : 'active';
        $vendor->update(['status' => $newStatus]);
        \App\Services\StorefrontCacheService::flush();

        $label = $newStatus === 'active' ? 'activated' : 'suspended';
        return back()->with('success', "Seller \"{$vendor->name}\" has been {$label}.");
    }
}
