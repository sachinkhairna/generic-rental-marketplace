@extends('layouts.vendor')

@section('title', 'Booking Requests')
@section('header_title', 'Booking Requests')
@section('header_subtitle', 'Manage your business and track performance.')

@section('content')
    <div class="space-y-6">
        <!-- Stats Overview -->
        @php
            $vendorId = auth()->id();
            $stats = [
                'pending' => \App\Models\Booking::where('vendor_id', $vendorId)->where('status', 'pending')->count(),
                'confirmed' => \App\Models\Booking::where('vendor_id', $vendorId)->where('status', 'confirmed')->count(),
                'active' => \App\Models\Booking::where('vendor_id', $vendorId)->where('status', 'active')->count(),
                'completed' => \App\Models\Booking::where('vendor_id', $vendorId)->where('status', 'completed')->count(),
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Pending -->
            <div class="card bg-gradient-to-br from-amber-50 to-orange-50 border-amber-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-amber-800 font-medium">Pending</p>
                        <p class="text-3xl font-bold text-amber-900 mt-1">{{ $stats['pending'] }}</p>
                    </div>
                    <div class="p-3 bg-amber-100 rounded-lg">
                        <svg class="w-8 h-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Confirmed -->
            <div class="card bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-800 font-medium">Confirmed</p>
                        <p class="text-3xl font-bold text-blue-900 mt-1">{{ $stats['confirmed'] }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Active -->
            <div class="card bg-gradient-to-br from-purple-50 to-pink-50 border-purple-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-purple-800 font-medium">Active</p>
                        <p class="text-3xl font-bold text-purple-900 mt-1">{{ $stats['active'] }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <svg class="w-8 h-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Completed -->
            <div class="card bg-gradient-to-br from-green-50 to-emerald-50 border-green-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-green-800 font-medium">Completed</p>
                        <p class="text-3xl font-bold text-green-900 mt-1">{{ $stats['completed'] }}</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <a href="{{ route('vendor.bookings.create') }}" class="btn-primary inline-flex items-center justify-center w-full sm:w-auto">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create Manual Booking
            </a>
        </div>

        <!-- Filter Bar -->
        <div class="card p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" id="searchInput"
                        class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Search by booking ID, customer, or product...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Filter</label>
                    <select id="statusFilter"
                        class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button onclick="resetFilters()" class="btn-secondary w-full">
                        Reset Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table id="bookingsTable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Booking ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dates</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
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
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

                var table = $('#bookingsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    deferRender: true,
                    ajax: {
                        url: "{{ route('vendor.bookings.data') }}",
                        type: 'GET',
                        data: function(d) {
                            d.custom_search = $('#searchInput').val();
                            d.custom_status = $('#statusFilter').val();
                        },
                        error: function(xhr, status, error) {
                            console.error('DATATABLE ERROR:', xhr.responseText);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error Loading Data',
                                text: 'Failed to load bookings.',
                                confirmButtonColor: '#dc2626'
                            });
                        }
                    },
                    columns: [
                        { data: 'booking_info', name: 'booking_number' },
                        { data: 'customer', name: 'customer.name' },
                        { data: 'product', name: 'product.name' },
                        { data: 'dates', name: 'start_date', orderable: false },
                        { data: 'amount', name: 'total_amount', orderable: false },
                        { data: 'status', name: 'status' },
                        { data: 'actions', name: 'actions', orderable: false, searchable: false }
                    ],
                    order: [[0, 'desc']],
                    pageLength: 10,
                    language: {
                        processing: '<div class="text-blue-600 font-semibold py-4">Loading bookings...</div>',
                        emptyTable: 'No bookings found matching your criteria.',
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

                // Status Filter
                $('#statusFilter').on('change', function() {
                    table.draw();
                });
            });

            function resetFilters() {
                $('#searchInput').val('');
                $('#statusFilter').val('');
                $('#bookingsTable').DataTable().draw();
            }

            function updateBookingStatus(bookingId, status) {
                Swal.fire({
                    title: `Mark as ${status.charAt(0).toUpperCase() + status.slice(1)}?`,
                    text: "This will notify the customer immediately.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, confirm it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitStatusUpdate(bookingId, status);
                    }
                });
            }

            function promptRejection(bookingId) {
                Swal.fire({
                    title: 'Reject Booking',
                    input: 'textarea',
                    inputLabel: 'Rejection Reason (Required)',
                    inputPlaceholder: 'Type the reason for rejection here...',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    confirmButtonText: 'Reject Booking'
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        submitStatusUpdate(bookingId, 'rejected', result.value);
                    }
                });
            }

                        function submitStatusUpdate(bookingId, status, reason = null) {
                Swal.showLoading();
                $.ajax({
                    url: `/vendor/bookings/${bookingId}/update-status`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: status,
                        rejection_reason: reason || '',
                    },
                    success: function(response) {
                        Swal.fire('Success!', response.message, 'success').then(() => {
                            $('#bookingsTable').DataTable().ajax.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.close(); // Hide the loading spinner
                        let msg = 'An unexpected error occurred.';

                        // 👇 Catch 422 Validation Errors specifically
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            msg = Object.values(errors)[0][0]; // Get the first validation error message
                        }
                        // Catch 500 Server/Service Errors
                        else if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }

                        Swal.fire('Error!', msg, 'error');
                    }
                });
            }
        </script>
    @endpush
@endsection
