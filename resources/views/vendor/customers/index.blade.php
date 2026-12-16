@extends('layouts.vendor')

@section('title', 'Customers (CRM)')
@section('header_title', 'Customer Relationship Management')
@section('header_subtitle', 'Manage your customers and grow repeat business.')

@section('content')
    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="card bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-800 font-medium">Total Customers</p>
                        <p class="text-2xl font-bold text-blue-900 mt-1">{{ $stats['total_customers'] }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card bg-gradient-to-br from-green-50 to-emerald-50 border-green-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-green-800 font-medium">New This Month</p>
                        <p class="text-2xl font-bold text-green-900 mt-1">{{ $stats['new_this_month'] }}</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card bg-gradient-to-br from-purple-50 to-pink-50 border-purple-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-purple-800 font-medium">VIP Customers</p>
                        <p class="text-2xl font-bold text-purple-900 mt-1">{{ $stats['vip_customers'] }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex justify-end">
            <a href="{{ route('vendor.customers.create') }}" class="btn-primary inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Manual Customer
            </a>
        </div>

        <!-- Filter Bar -->
        <div class="card p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" id="searchInput"
                        class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Search by name, email, or phone...">
                </div>
                <div class="flex items-end">
                    <button onclick="resetFilters()" class="btn-secondary w-full">
                        Reset Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Customers Table -->
        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table id="customersTable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Location</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Your Bookings</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200"></tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

        <script>
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var table = $('#customersTable').DataTable({
                    processing: true,
                    serverSide: true,
                    deferRender: true,
                    ajax: {
                        url: "{{ route('vendor.customers.data') }}",
                        type: 'GET',
                        data: function(d) {
                            d.custom_search = $('#searchInput').val();
                        },
                        error: function(xhr, status, error) {
                            console.error('DATATABLE ERROR:', xhr.responseText);
                        }
                    },
                    columns: [
                        { data: 'customer', name: 'name' },
                        { data: 'contact', name: 'email', orderable: false },
                        { data: 'location', name: 'city', orderable: false },
                        { data: 'bookings', name: 'bookings_count' },
                        { data: 'actions', name: 'actions', orderable: false, searchable: false }
                    ],
                    order: [[3, 'desc']], // Sort by bookings count by default
                    pageLength: 10,
                    language: {
                        processing: '<div class="text-blue-600 font-semibold py-4">Loading customers...</div>',
                        emptyTable: 'No customers found matching your criteria.',
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "Showing 0 to 0 of 0 entries",
                        infoFiltered: "(filtered from _MAX_ total entries)"
                    }
                });

                // Search with debounce
                let searchTimeout;
                $('#searchInput').on('keyup', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(function() {
                        table.draw();
                    }, 300);
                });
            });

            function resetFilters() {
                $('#searchInput').val('');
                $('#customersTable').DataTable().draw();
            }
        </script>
    @endpush
@endsection
