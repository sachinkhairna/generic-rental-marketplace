@extends('layouts.vendor')

@section('title', 'My Products')
@section('header_title', 'My Products')
@section('header_subtitle', 'Manage your inventory, pricing, and availability.')

@section('content')
    <div class="space-y-6">
        <!-- Top Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Product Inventory</h2>
                <p class="text-sm text-gray-500">Manage and track all your rental listings.</p>
            </div>
            @if (isset($planState) && !$planState['can_create_product'])
                <a href="{{ route('vendor.subscription.index') }}" class="btn-primary bg-amber-600 hover:bg-amber-700 inline-flex items-center justify-center">
                    {{ $planState['is_suspended'] ? 'Subscription Suspended — View Status' : 'Limit Reached — Upgrade Plan' }}
                </a>
            @else
                <a href="{{ route('vendor.products.create') }}" class="btn-primary inline-flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add New Product
                </a>
            @endif
        </div>

        @if (isset($planState))
            <div class="card p-4 border-l-4 {{ $planState['is_suspended'] ? 'border-red-500 bg-red-50/40' : (!$planState['can_create_product'] ? 'border-amber-500 bg-amber-50/40' : 'border-blue-500') }}">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                    <div>
                        <span class="font-bold text-gray-900">{{ $planState['plan_name'] }} Plan</span>
                        <span class="text-gray-600 ml-2">
                            Listings Used: <strong>{{ $planState['products_count'] }} / {{ $planState['max_products'] ?? 'Unlimited' }}</strong>
                            • Featured Slots: <strong>{{ $planState['featured_count'] }} / {{ $planState['max_featured_products'] }}</strong>
                        </span>
                    </div>
                    <a href="{{ route('vendor.subscription.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                        Change / Upgrade Plan →
                    </a>
                </div>
            </div>
        @endif

        <!-- Filtration Bar -->
        <div class="card p-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <label class="sr-only">Search Products</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" id="searchInput"
                            class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pl-10"
                            placeholder="Search by product name...">
                    </div>
                </div>

                <!-- Category Filter -->
                <div>
                    <select id="categoryFilter"
                        class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <select id="statusFilter"
                        class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="pending">Pending Approval</option>
                        <option value="rejected">Rejected</option>
                        <option value="inactive">Inactive</option>
                        <option value="out_of_stock">Out of Stock</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table id="productsTable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Product
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Category & Type
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Pricing
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Stock
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Status
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Data will be populated by Yajra DataTables -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.dataTables.min.css">

        <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>

        <script>
            $(document).ready(function() {

                console.log('jQuery:', typeof jQuery !== 'undefined');
                console.log('DataTables:', typeof $.fn.DataTable !== 'undefined');

                var table = $('#productsTable').DataTable({

                    processing: true,
                    serverSide: true,

                    ajax: {
                        url: "{{ route('vendor.products.data') }}",
                        type: "GET",

                        data: function(d) {
                            d.product_search = $('#searchInput').val();
                            d.category = $('#categoryFilter').val();
                            d.status = $('#statusFilter').val();
                        },

                        beforeSend: function() {
                            console.log('Loading products...');
                        },

                        error: function(xhr, error, thrown) {
                            console.error('========== DATATABLE ERROR ==========');
                            console.error('HTTP Status:', xhr.status);
                            console.error('Error:', error);
                            console.error('Thrown:', thrown);
                            console.error('Response:', xhr.responseText);
                            console.error('======================================');
                        }
                    },

                    columns: [

                        {
                            data: 'product',
                            name: 'name',
                            orderable: true,
                            searchable: true
                        },

                        {
                            data: 'category_type',
                            name: 'category.name',
                            orderable: false,
                            searchable: false
                        },

                        {
                            data: 'pricing',
                            name: 'price_per_unit',
                            orderable: true,
                            searchable: false
                        },

                        {
                            data: 'stock',
                            name: 'available_quantity',
                            orderable: true,
                            searchable: false
                        },

                        {
                            data: 'status',
                            name: 'status',
                            orderable: true,
                            searchable: false
                        },

                        {
                            data: 'actions',
                            name: 'actions',
                            orderable: false,
                            searchable: false
                        }

                    ],

                    order: [
                        [0, 'desc']
                    ],

                    pageLength: 10,

                    responsive: true,

                    language: {
                        processing: '<div class="text-blue-600 font-semibold py-4">Loading data...</div>',
                        emptyTable: 'No products found matching your criteria.',
                        info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                        infoEmpty: 'Showing 0 to 0 of 0 entries',
                        infoFiltered: '(filtered from _MAX_ total entries)'
                    },

                    initComplete: function() {
                        console.log('DataTables initialized successfully');
                    }
                });


                // Search
                $('#searchInput').on('keyup', function() {
                    table.ajax.reload();
                });


                // Category
                $('#categoryFilter').on('change', function() {
                    table.ajax.reload();
                });


                // Status
                $('#statusFilter').on('change', function() {
                    table.ajax.reload();
                });

            });
        </script>
        <script>
            // Global delete confirmation function
            function confirmDelete(productId, productName) {
                Swal.fire({
                    title: 'Are you sure?',
                    html: `Do you want to delete <strong>${productName}</strong>?<br><br>
               <span class="text-red-600 text-sm">This action cannot be undone and all associated images will be permanently deleted.</span>`,
                    icon: 'warning',
                    iconColor: '#ef4444',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                    focusConfirm: false,
                    showLoaderOnConfirm: true,
                    preConfirm: async () => {
                        // You can add additional validation here if needed
                        return true;
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Submit the delete form
                        document.getElementById(`delete-form-${productId}`).submit();
                    }
                });
            }

            // Image deletion confirmation
            function confirmImageDelete(imagePath, callback) {
                Swal.fire({
                    title: 'Remove this image?',
                    text: 'This image will be marked for deletion when you save the product.',
                    icon: 'question',
                    iconColor: '#f59e0b',
                    showCancelButton: true,
                    confirmButtonColor: '#f59e0b',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, remove it',
                    cancelButtonText: 'Keep it',
                    reverseButtons: true,
                    focusConfirm: false
                }).then((result) => {
                    if (result.isConfirmed && callback) {
                        callback();
                    }
                });
            }
        </script>
    @endpush
@endsection
