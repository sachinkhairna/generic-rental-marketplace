@extends('layouts.admin')

@section('title', 'Categories')
@section('header_title', 'Category Management')

@section('content')
    <div class="space-y-6">
        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Categories</h2>
                <p class="text-sm text-gray-500 mt-1">Manage product categories and subcategories</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" 
               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-300 transform hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Category
            </a>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Categories</p>
                        <p class="text-3xl font-bold mt-1" id="totalCategories">-</p>
                    </div>
                    <div class="bg-white/20 p-3 rounded-lg">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium">Active Categories</p>
                        <p class="text-3xl font-bold mt-1" id="activeCategories">-</p>
                    </div>
                    <div class="bg-white/20 p-3 rounded-lg">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Total Products</p>
                        <p class="text-3xl font-bold mt-1" id="totalProducts">-</p>
                    </div>
                    <div class="bg-white/20 p-3 rounded-lg">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            {{-- Table Toolbar --}}
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600">Show</span>
                        <select id="entriesSelect" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span class="text-sm text-gray-600">entries</span>
                    </div>
                    <div class="relative w-full sm:w-72">
                        <input type="text" id="searchInput" placeholder="Search categories..." 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table id="categoriesTable" class="min-w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Category Name</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Parent</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Products</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Subcategories</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <!-- Data will be populated by Yajra DataTables -->
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-gray-600" id="showingText">Showing 0 to 0 of 0 entries</p>
                    <div id="paginationControls" class="flex items-center gap-2">
                        <!-- Pagination will be added by DataTables -->
                    </div>
                </div>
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
            // Setup AJAX CSRF token
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Initialize DataTable
            var table = $('#categoriesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.categories.data') }}",
                pageLength: 10,
                responsive: true,
                order: [[1, 'asc']],
                drawCallback: function(settings) {
                    // Update stats after table is drawn
                    updateStats(this.api());
                },
                columns: [
                    { 
                        data: 'image_url', 
                        name: 'image', 
                        orderable: false, 
                        searchable: false,
                        className: 'px-6 py-4',
                        render: function(data, type, row) {
                            const fallback = 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=200&h=200&fit=crop';
                            const src = data || fallback;
                            const alt = (row.name || 'Category').replace(/"/g, '&quot;');
                            return `<div class="w-14 h-14 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shadow-sm shrink-0">
                                <img src="${src}" alt="${alt}" loading="lazy" onerror="this.src='${fallback}'" class="w-full h-full object-cover">
                            </div>`;
                        }
                    },
                    { 
                        data: 'name', 
                        name: 'name',
                        className: 'px-6 py-4',
                        render: function(data, type, row) {
                            return `
                                <div class="flex flex-col">
                                    <span class="font-semibold text-gray-900 text-base">${data}</span>
                                    <span class="text-xs text-gray-500">${row.slug || ''}</span>
                                </div>
                            `;
                        }
                    },
                    { 
                        data: 'parent_name', 
                        name: 'parent.name',
                        className: 'px-6 py-4',
                        render: function(data) {
                            if (data && data !== 'Main Category') {
                                return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">${data}</span>`;
                            }
                            return `<span class="text-gray-400 text-sm italic">Main Category</span>`;
                        }
                    },
                    { 
                        data: 'products_count', 
                        name: 'products_count', 
                        orderable: false,
                        className: 'px-6 py-4 text-center',
                        render: function(data) {
                            return `<span class="inline-flex items-center justify-center w-10 h-10 bg-blue-50 text-blue-700 rounded-lg font-bold text-sm">${data || 0}</span>`;
                        }
                    },
                    { 
                        data: 'children_count', 
                        name: 'children_count', 
                        orderable: false,
                        className: 'px-6 py-4 text-center',
                        render: function(data) {
                            return `<span class="inline-flex items-center justify-center w-10 h-10 bg-purple-50 text-purple-700 rounded-lg font-bold text-sm">${data || 0}</span>`;
                        }
                    },
                    { 
                        data: 'status', 
                        name: 'is_active', 
                        orderable: false,
                        className: 'px-6 py-4 text-center',
                        render: function(data) {
                            if (data === 'active' || data === 1 || data === true) {
                                return `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-green-400 to-emerald-500 text-white shadow-sm">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Active
                                </span>`;
                            }
                            return `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-gray-400 to-gray-500 text-white shadow-sm">Inactive</span>`;
                        }
                    },
                    { 
                        data: 'action', 
                        name: 'action', 
                        orderable: false, 
                        searchable: false, 
                        className: 'px-6 py-4 text-right',
                        render: function(data, type, row) {
                            return `
                                <div class="flex items-center justify-end gap-2">
                                    <a href="/admin/categories/${row.id}/edit" 
                                       class="inline-flex items-center justify-center w-9 h-9 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                                       title="Edit">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <button onclick="deleteCategory(${row.id})" 
                                            class="inline-flex items-center justify-center w-9 h-9 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                                            title="Delete">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                language: {
                    processing: '<div class="flex items-center justify-center py-8"><div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div></div>',
                    emptyTable: 'No categories found',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    infoEmpty: 'Showing 0 to 0 of 0 entries',
                    infoFiltered: '(filtered from _MAX_ total entries)',
                    search: '',
                    searchPlaceholder: 'Search...',
                    paginate: {
                        first: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>',
                        previous: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>',
                        next: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>',
                        last: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>'
                    }
                }
            });

            // Update stats
            function updateStats(api) {
                var data = api.rows({ search: 'applied' }).data();
                var totalCategories = data.length;
                var activeCategories = 0;
                var totalProducts = 0;

                data.each(function(row) {
                    if (row.is_active === 'active' || row.is_active === 1 || row.is_active === true) {
                        activeCategories++;
                    }
                    totalProducts += parseInt(row.products_count) || 0;
                });

                $('#totalCategories').text(totalCategories);
                $('#activeCategories').text(activeCategories);
                $('#totalProducts').text(totalProducts);
                $('#showingText').text(table.page.info().recordsTotal > 0 ? 
                    `Showing ${table.page.info().start + 1} to ${Math.min(table.page.info().start + table.page.info().length, table.page.info().recordsTotal)} of ${table.page.info().recordsTotal} entries` : 
                    'Showing 0 to 0 of 0 entries');
            }

            // Search functionality
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Entries change
            $('#entriesSelect').on('change', function() {
                table.page.len(this.value).draw();
            });

            // Delete function
            window.deleteCategory = function(id) {
                if (confirm('Are you sure you want to delete this category?')) {
                    $.ajax({
                        url: `/admin/categories/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            table.draw();
                            alert('Category deleted successfully!');
                        },
                        error: function(xhr) {
                            alert('Error deleting category: ' + xhr.responseJSON.message);
                        }
                    });
                }
            };

            // Custom DataTables pagination styling
            $('.dataTables_paginate').addClass('flex items-center gap-2');
            $('.dataTables_paginate .paginate_button').addClass('px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:text-blue-600 transition');
            $('.dataTables_paginate .paginate_button.current').addClass('bg-blue-600 text-white border-blue-600 hover:bg-blue-700');
            $('.dataTables_paginate .paginate_button.disabled').addClass('opacity-50 cursor-not-allowed');
        });
    </script>

    <style>
        /* Custom DataTables Styling */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            display: none;
        }

        .dataTables_wrapper .dataTables_info {
            display: none;
        }

        .dataTables_wrapper .dataTables_paginate {
            float: none;
            text-align: center;
        }

        table.dataTable thead th {
            border-bottom: 2px solid #e5e7eb;
        }

        table.dataTable tbody tr:hover {
            background-color: #f9fafb;
        }

        table.dataTable tbody td {
            vertical-align: middle;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .dataTables_wrapper .dataTables_paginate {
                margin-top: 1rem;
            }
        }
    </style>
    @endpush
@endsection