<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\VendorCustomerRequest;
use App\Services\CustomerService;
use App\Models\User;
use App\Models\State;
use App\Models\City;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
class CustomerController extends Controller
{
    protected $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index()
    {
        $vendorId = auth()->id();

        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'new_this_month' => User::where('role', 'customer')->whereMonth('created_at', now()->month)->count(),
            'vip_customers' => User::where('role', 'customer')->whereHas('bookings', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId)
                  ->selectRaw('customer_id, sum(total_amount) as total')
                  ->groupBy('customer_id')
                  ->having('total', '>=', 50000);
            })->count(),
        ];

        return view('vendor.customers.index', compact('stats'));
    }

    // 👇 Yajra DataTables Endpoint
    public function getData(Request $request)
    {
        $vendorId = auth()->id();
        $query = $this->customerService->getQueryForVendor($vendorId);

        // Global Search
        if ($request->filled('custom_search')) {
            $search = $request->custom_search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return DataTables::eloquent($query)
            ->addColumn('customer', function ($user) {
                return '
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-sm font-bold">
                            ' . strtoupper(substr($user->name, 0, 1)) . '
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">' . e($user->name) . '</p>
                            <p class="text-xs text-gray-500">Joined ' . $user->created_at->format('d M Y') . '</p>
                        </div>
                    </div>
                ';
            })
            ->addColumn('contact', function ($user) {
                return '
                    <p class="text-sm text-gray-900">' . e($user->email) . '</p>
                    <p class="text-xs text-gray-500">' . e($user->phone ?? 'N/A') . '</p>
                ';
            })
           ->addColumn('location', function ($user) {
    if ($user->city && $user->city->name) {
        return '<span class="text-sm text-gray-900">' . e($user->city->name) . '</span>';
    }
    return '<span class="text-sm text-gray-500">N/A</span>';
})
            ->addColumn('bookings', function ($user) {
                return '<p class="text-sm font-semibold text-gray-900">' . $user->bookings_count . '</p>';
            })
            ->addColumn('actions', function ($user) {
                $showUrl = route('vendor.customers.show', $user->id);
                $editUrl = route('vendor.customers.edit', $user->id);

                return '
                    <div class="flex items-center justify-end space-x-3">
                        <a href="' . $showUrl . '" class="text-blue-600 hover:text-blue-900 font-medium text-xs">View</a>
                        <a href="' . $editUrl . '" class="text-gray-600 hover:text-gray-900 font-medium text-xs">Edit</a>
                    </div>
                ';
            })
            ->rawColumns(['customer', 'contact', 'location', 'bookings', 'actions'])
            ->make(true);
    }

    public function create()
{
    $states = State::all();
    $cities = City::all(); // We will group this in the view for JS
    return view('vendor.customers.create', compact('states', 'cities'));
}

    public function store(VendorCustomerRequest $request)
    {
        $this->customerService->create($request->validated());
        return redirect()->route('vendor.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show($id)
    {
        $customer = $this->customerService->findById($id, auth()->id());
        return view('vendor.customers.show', compact('customer'));
    }

    public function edit($id)
{
    $customer = $this->customerService->findById($id, auth()->id());
    $states = State::all();
    $cities = City::all();
    return view('vendor.customers.edit', compact('customer', 'states', 'cities'));
}

    public function update(VendorCustomerRequest $request, $id)
    {
        $this->customerService->update($id, $request->validated());
        return redirect()->route('vendor.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $this->customerService->delete($id);
        return redirect()->route('vendor.customers.index')->with('success', 'Customer deleted successfully.');
    }
}
