@extends('layouts.admin')

@section('title', 'Master Plans')
@section('header_title', 'Master Plans & Packages')

@section('content')
    @php $activeTab = request('tab', 'subscriptions'); @endphp
    <div class="space-y-6">

        {{-- Alerts --}}
        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg flex items-center justify-between">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg flex items-center justify-between">
                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">&times;</button>
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                <p class="text-sm font-semibold text-red-800 mb-1">Please fix the following errors:</p>
                <ul class="list-disc list-inside text-xs text-red-700 space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card border-l-4 border-slate-700">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Master Plans</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_plans'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Subscriptions + Ad Packages</p>
            </div>
            <div class="card border-l-4 border-green-500 bg-green-50/40">
                <p class="text-xs font-semibold uppercase tracking-wider text-green-700">Active Plans</p>
                <p class="text-3xl font-bold text-green-900 mt-1">{{ $stats['active_plans'] }}</p>
                <p class="text-xs text-green-700 mt-1">Visible to vendors</p>
            </div>
            <div class="card border-l-4 border-amber-500 bg-amber-50/40">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Suspended Plans</p>
                <p class="text-3xl font-bold text-amber-900 mt-1">{{ $stats['suspended_plans'] }}</p>
                <p class="text-xs text-amber-700 mt-1">Hidden from new signups</p>
            </div>
            <div class="card border-l-4 border-purple-500 bg-purple-50/40">
                <p class="text-xs font-semibold uppercase tracking-wider text-purple-700">Active Subscribers</p>
                <p class="text-3xl font-bold text-purple-900 mt-1">{{ $stats['active_subscribers'] }}</p>
                <p class="text-xs text-purple-700 mt-1">Active + 3-Day Trials</p>
            </div>
        </div>

        {{-- Header & Tabs --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="inline-flex rounded-xl bg-gray-200 p-1">
                <button type="button" onclick="switchTab('subscriptions')" id="tab-btn-subscriptions"
                    class="px-4 py-2 text-sm font-semibold rounded-lg transition {{ $activeTab === 'subscriptions' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    Subscription Plans ({{ $subscriptionPlans->count() }})
                </button>
                <button type="button" onclick="switchTab('ads')" id="tab-btn-ads"
                    class="px-4 py-2 text-sm font-semibold rounded-lg transition {{ $activeTab === 'ads' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    Advertisement Packages ({{ $adPackages->count() }})
                </button>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="openCreatePlanModal()"
                    class="inline-flex items-center px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Subscription Plan
                </button>
                <button type="button" onclick="openCreateAdModal()"
                    class="inline-flex items-center px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Ad Package
                </button>
            </div>
        </div>

        {{-- ==================== SUBSCRIPTION PLANS TAB ==================== --}}
        <div id="tab-panel-subscriptions" class="{{ $activeTab === 'subscriptions' ? '' : 'hidden' }} space-y-4">
            <div class="card overflow-hidden p-0">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Plan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pricing & Cycle</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Strategy Quotas</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Subscribers</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($subscriptionPlans as $plan)
                                @php
                                    $planPayload = [
                                        'id' => $plan->id,
                                        'name' => $plan->name,
                                        'slug' => $plan->slug,
                                        'tagline' => $plan->tagline,
                                        'description' => $plan->description,
                                        'price' => (float) $plan->price,
                                        'billing_cycle' => $plan->billing_cycle,
                                        'duration_days' => $plan->duration_days,
                                        'trial_days' => $plan->trial_days,
                                        'commission_rate' => (float) $plan->commission_rate,
                                        'max_products' => $plan->max_products,
                                        'max_leads_per_month' => $plan->max_leads_per_month,
                                        'max_featured_products' => $plan->max_featured_products,
                                        'features_text' => implode("\n", $plan->features ?? []),
                                        'limitations_text' => implode("\n", $plan->limitations ?? []),
                                        'badge_color' => $plan->badge_color,
                                        'razorpay_plan_id' => $plan->razorpay_plan_id,
                                        'is_popular' => $plan->is_popular,
                                        'status' => $plan->status,
                                        'sort_order' => $plan->sort_order,
                                    ];
                                @endphp
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-900 text-sm">{{ $plan->name }}</span>
                                            @if ($plan->isTrialPlan())
                                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-100 text-emerald-800">3-DAY TRIAL</span>
                                            @endif
                                            @if ($plan->is_popular)
                                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-purple-100 text-purple-800">POPULAR</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $plan->tagline ?? $plan->slug }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-gray-900">
                                            {{ (float) $plan->price == 0 ? 'Free' : '₹' . number_format($plan->price, 2) }}
                                        </p>
                                        <p class="text-xs text-gray-500 capitalize">
                                            {{ $plan->billing_cycle }} • {{ $plan->duration_days }}d
                                            @if ($plan->trial_days > 0 && !$plan->isTrialPlan())
                                                ({{ $plan->trial_days }}d trial)
                                            @endif
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-600 space-y-0.5">
                                        <div>Commission: <strong class="text-gray-900">{{ $plan->commission_rate }}%</strong></div>
                                        <div>Products: <strong class="text-gray-900">{{ $plan->max_products ?? 'Unlimited' }}</strong></div>
                                        <div>Leads/mo: <strong class="text-gray-900">{{ $plan->max_leads_per_month ?? 'Unlimited' }}</strong> • Featured: <strong class="text-gray-900">{{ $plan->max_featured_products }}</strong></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 text-xs font-bold">
                                            {{ $plan->active_subscribers_count }} active
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($plan->status === 'active')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                        @elseif ($plan->status === 'suspended')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Suspended</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($plan->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right text-xs font-semibold space-x-2 whitespace-nowrap">
                                        <button type="button" onclick='openEditPlanModal(@json($planPayload))'
                                            class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.plans.subscriptions.toggle', $plan->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg transition {{ $plan->status === 'active' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                                                {{ $plan->status === 'active' ? 'Suspend' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.plans.subscriptions.destroy', $plan->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Delete plan {{ addslashes($plan->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                        No subscription plans found. Click "New Subscription Plan" or run <code>SubscriptionPlanSeeder</code>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ==================== ADVERTISEMENT PACKAGES TAB ==================== --}}
        <div id="tab-panel-ads" class="{{ $activeTab === 'ads' ? '' : 'hidden' }} space-y-4">
            <div class="card overflow-hidden p-0">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ad Package</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type & Approval</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Price & Duration</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Slots / Active Ads</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($adPackages as $pkg)
                                @php
                                    $pkgPayload = [
                                        'id' => $pkg->id,
                                        'name' => $pkg->name,
                                        'slug' => $pkg->slug,
                                        'ad_type' => $pkg->ad_type,
                                        'icon' => $pkg->icon,
                                        'tagline' => $pkg->tagline,
                                        'description' => $pkg->description,
                                        'price' => (float) $pkg->price,
                                        'duration_days' => $pkg->duration_days,
                                        'max_concurrent_slots' => $pkg->max_concurrent_slots,
                                        'requires_admin_approval' => $pkg->requires_admin_approval,
                                        'features_text' => implode("\n", $pkg->features ?? []),
                                        'status' => $pkg->status,
                                        'sort_order' => $pkg->sort_order,
                                    ];
                                @endphp
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="font-bold text-gray-900 text-sm">{{ $pkg->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $pkg->tagline ?? $pkg->slug }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        <p class="font-semibold text-gray-900">{{ $pkg->ad_type }}</p>
                                        <p class="text-gray-500 mt-0.5">
                                            {{ $pkg->requires_admin_approval ? 'Admin approval required' : 'Auto-activates on pay' }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-gray-900">₹{{ number_format($pkg->price, 2) }}</p>
                                        <p class="text-xs text-gray-500">{{ $pkg->duration_days }} Days (+18% GST)</p>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-700">
                                        <div>Max Slots: <strong>{{ $pkg->max_concurrent_slots ?? 'Unlimited' }}</strong></div>
                                        <div>Running Ads: <strong>{{ $pkg->active_ads_count }}</strong></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($pkg->status === 'active')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Suspended</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right text-xs font-semibold space-x-2 whitespace-nowrap">
                                        <button type="button" onclick='openEditAdModal(@json($pkgPayload))'
                                            class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.plans.ad-packages.toggle', $pkg->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg transition {{ $pkg->status === 'active' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                                                {{ $pkg->status === 'active' ? 'Suspend' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.plans.ad-packages.destroy', $pkg->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Delete ad package {{ addslashes($pkg->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                        No advertisement packages found. Click "New Ad Package" or run <code>AdvertisementPackageSeeder</code>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== SUBSCRIPTION PLAN MODAL (CREATE / EDIT) ==================== --}}
    <div id="planModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm overflow-y-auto p-4 sm:p-6">
        <div class="flex min-h-full items-start justify-center">
            <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full my-auto flex flex-col max-h-[calc(100vh-3rem)] overflow-hidden">
                <div class="flex-shrink-0 flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 id="planModalTitle" class="text-lg font-bold text-gray-900">Create Subscription Plan</h3>
                    <button type="button" onclick="closeModal('planModal')" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
                </div>

                <form id="planForm" method="POST" action="{{ route('admin.plans.subscriptions.store') }}" class="flex-1 flex flex-col min-h-0">
                    @csrf
                    <input type="hidden" name="_method" id="planFormMethod" value="POST">

                    <div id="planFormBody" class="flex-1 overflow-y-auto p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Plan Name *</label>
                        <input type="text" name="name" id="plan_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Slug (Optional)</label>
                        <input type="text" name="slug" id="plan_slug" placeholder="auto-generated if blank" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tagline</label>
                        <input type="text" name="tagline" id="plan_tagline" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Price (₹) *</label>
                        <input type="number" step="0.01" min="0" name="price" id="plan_price" required value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Billing Cycle *</label>
                        <select name="billing_cycle" id="plan_billing_cycle" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                            <option value="trial">Trial (e.g. 3-Day Free Trial)</option>
                            <option value="monthly" selected>Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="yearly">Yearly</option>
                            <option value="lifetime">Lifetime / Free Forever</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Duration (Days) *</label>
                        <input type="number" min="1" name="duration_days" id="plan_duration_days" required value="30" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Free Trial Days</label>
                        <input type="number" min="0" max="90" name="trial_days" id="plan_trial_days" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Commission Rate (%) *</label>
                        <input type="number" step="0.01" min="0" max="100" name="commission_rate" id="plan_commission_rate" required value="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Max Products (Blank = Unlimited)</label>
                        <input type="number" min="1" name="max_products" id="plan_max_products" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Max Lead Quotes / Month (Blank = Unlimited)</label>
                        <input type="number" min="1" name="max_leads_per_month" id="plan_max_leads" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Featured Product Slots</label>
                        <input type="number" min="0" name="max_featured_products" id="plan_max_featured" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Status *</label>
                        <select name="status" id="plan_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Badge Color</label>
                        <select name="badge_color" id="plan_badge_color" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                            <option value="blue">Blue</option>
                            <option value="purple">Purple</option>
                            <option value="emerald">Emerald</option>
                            <option value="amber">Amber</option>
                            <option value="gray">Gray</option>
                            <option value="red">Red</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Razorpay Plan ID (Optional)</label>
                        <input type="text" name="razorpay_plan_id" id="plan_razorpay_id" placeholder="plan_..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Sort Order</label>
                        <input type="number" min="0" name="sort_order" id="plan_sort_order" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Features (one per line)</label>
                        <textarea name="features_text" id="plan_features_text" rows="3" placeholder="Unlimited Product Listings&#10;Low 7% Commission&#10;Priority Support"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Limitations (one per line)</label>
                        <textarea name="limitations_text" id="plan_limitations_text" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 outline-none"></textarea>
                    </div>
                    <div class="md:col-span-2 flex items-center gap-2">
                        <input type="checkbox" name="is_popular" id="plan_is_popular" value="1" class="h-4 w-4 text-red-600 rounded border-gray-300">
                        <label for="plan_is_popular" class="text-sm font-medium text-gray-700">Highlight as Most Popular Plan</label>
                    </div>
                        </div>
                    </div>

                    <div class="flex-shrink-0 flex justify-end gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50">
                        <button type="button" onclick="closeModal('planModal')" class="btn-secondary">Cancel</button>
                        <button type="submit" id="planSubmitBtn" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition">
                            Save Plan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ==================== AD PACKAGE MODAL (CREATE / EDIT) ==================== --}}
    <div id="adPackageModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm overflow-y-auto p-4 sm:p-6">
        <div class="flex min-h-full items-start justify-center">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full my-auto flex flex-col max-h-[calc(100vh-3rem)] overflow-hidden">
                <div class="flex-shrink-0 flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 id="adModalTitle" class="text-lg font-bold text-gray-900">Create Advertisement Package</h3>
                    <button type="button" onclick="closeModal('adPackageModal')" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
                </div>

                <form id="adPackageForm" method="POST" action="{{ route('admin.plans.ad-packages.store') }}" class="flex-1 flex flex-col min-h-0">
                    @csrf
                    <input type="hidden" name="_method" id="adFormMethod" value="POST">

                    <div id="adFormBody" class="flex-1 overflow-y-auto p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Package Name *</label>
                        <input type="text" name="name" id="ad_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Ad Type *</label>
                        <select name="ad_type" id="ad_type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                            <option value="Featured Product">Featured Product</option>
                            <option value="Category Banner">Category Banner</option>
                            <option value="Homepage Banner">Homepage Banner</option>
                            <option value="Featured Vendor">Featured Vendor</option>
                            <option value="Search Promotion">Search Promotion</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Slug (Optional)</label>
                        <input type="text" name="slug" id="ad_slug" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Icon (Optional)</label>
                        <input type="text" name="icon" id="ad_icon" placeholder="e.g., fa-star" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Price (₹) *</label>
                        <input type="number" step="0.01" min="0" name="price" id="ad_price" required value="499" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Duration (Days) *</label>
                        <input type="number" min="1" name="duration_days" id="ad_duration_days" required value="7" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Max Concurrent Slots (Blank = Unlimited)</label>
                        <input type="number" min="1" name="max_concurrent_slots" id="ad_max_slots" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Status *</label>
                        <select name="status" id="ad_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tagline / Description</label>
                        <input type="text" name="description" id="ad_description" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Features (one per line)</label>
                        <textarea name="features_text" id="ad_features_text" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-700 outline-none"></textarea>
                    </div>
                    <div class="md:col-span-2 flex items-center gap-2">
                        <input type="checkbox" name="requires_admin_approval" id="ad_requires_approval" value="1" checked class="h-4 w-4 text-slate-700 rounded border-gray-300">
                        <label for="ad_requires_approval" class="text-sm font-medium text-gray-700">Require Admin Approval before going live</label>
                    </div>
                        </div>
                    </div>

                    <div class="flex-shrink-0 flex justify-end gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50">
                        <button type="button" onclick="closeModal('adPackageModal')" class="btn-secondary">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg transition">
                            Save Ad Package
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            const subPanel = document.getElementById('tab-panel-subscriptions');
            const adPanel = document.getElementById('tab-panel-ads');
            const subBtn = document.getElementById('tab-btn-subscriptions');
            const adBtn = document.getElementById('tab-btn-ads');

            if (tab === 'ads') {
                subPanel.classList.add('hidden');
                adPanel.classList.remove('hidden');
                adBtn.className = 'px-4 py-2 text-sm font-semibold rounded-lg transition bg-white text-gray-900 shadow-sm';
                subBtn.className = 'px-4 py-2 text-sm font-semibold rounded-lg transition text-gray-600 hover:text-gray-900';
            } else {
                adPanel.classList.add('hidden');
                subPanel.classList.remove('hidden');
                subBtn.className = 'px-4 py-2 text-sm font-semibold rounded-lg transition bg-white text-gray-900 shadow-sm';
                adBtn.className = 'px-4 py-2 text-sm font-semibold rounded-lg transition text-gray-600 hover:text-gray-900';
            }
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function openCreatePlanModal() {
            const form = document.getElementById('planForm');
            form.reset();
            form.action = "{{ route('admin.plans.subscriptions.store') }}";
            document.getElementById('planFormMethod').value = 'POST';
            document.getElementById('planModalTitle').textContent = 'Create Subscription Plan';
            document.getElementById('plan_status').value = 'active';
            if (window.syncSelect2) window.syncSelect2(form.querySelectorAll('select'));
            document.getElementById('planModal').classList.remove('hidden');
            document.getElementById('planFormBody').scrollTop = 0;
        }

        function openEditPlanModal(plan) {
            const form = document.getElementById('planForm');
            form.action = `/admin/plans/subscriptions/${plan.id}`;
            document.getElementById('planFormMethod').value = 'PUT';
            document.getElementById('planModalTitle').textContent = `Edit Plan: ${plan.name}`;

            document.getElementById('plan_name').value = plan.name ?? '';
            document.getElementById('plan_slug').value = plan.slug ?? '';
            document.getElementById('plan_tagline').value = plan.tagline ?? '';
            document.getElementById('plan_price').value = plan.price ?? 0;
            document.getElementById('plan_billing_cycle').value = plan.billing_cycle ?? 'monthly';
            document.getElementById('plan_duration_days').value = plan.duration_days ?? 30;
            document.getElementById('plan_trial_days').value = plan.trial_days ?? 0;
            document.getElementById('plan_commission_rate').value = plan.commission_rate ?? 10;
            document.getElementById('plan_max_products').value = plan.max_products ?? '';
            document.getElementById('plan_max_leads').value = plan.max_leads_per_month ?? '';
            document.getElementById('plan_max_featured').value = plan.max_featured_products ?? 0;
            document.getElementById('plan_status').value = plan.status ?? 'active';
            document.getElementById('plan_badge_color').value = plan.badge_color ?? 'blue';
            document.getElementById('plan_razorpay_id').value = plan.razorpay_plan_id ?? '';
            document.getElementById('plan_sort_order').value = plan.sort_order ?? 0;
            document.getElementById('plan_features_text').value = plan.features_text ?? '';
            document.getElementById('plan_limitations_text').value = plan.limitations_text ?? '';
            document.getElementById('plan_is_popular').checked = Boolean(plan.is_popular);

            if (window.syncSelect2) window.syncSelect2(form.querySelectorAll('select'));
            document.getElementById('planModal').classList.remove('hidden');
            document.getElementById('planFormBody').scrollTop = 0;
        }

        function openCreateAdModal() {
            const form = document.getElementById('adPackageForm');
            form.reset();
            form.action = "{{ route('admin.plans.ad-packages.store') }}";
            document.getElementById('adFormMethod').value = 'POST';
            document.getElementById('adModalTitle').textContent = 'Create Advertisement Package';
            document.getElementById('ad_requires_approval').checked = true;
            if (window.syncSelect2) window.syncSelect2(form.querySelectorAll('select'));
            document.getElementById('adPackageModal').classList.remove('hidden');
            document.getElementById('adFormBody').scrollTop = 0;
        }

        function openEditAdModal(pkg) {
            const form = document.getElementById('adPackageForm');
            form.action = `/admin/plans/ad-packages/${pkg.id}`;
            document.getElementById('adFormMethod').value = 'PUT';
            document.getElementById('adModalTitle').textContent = `Edit Ad Package: ${pkg.name}`;

            document.getElementById('ad_name').value = pkg.name ?? '';
            document.getElementById('ad_type').value = pkg.ad_type ?? 'Featured Product';
            document.getElementById('ad_slug').value = pkg.slug ?? '';
            document.getElementById('ad_icon').value = pkg.icon ?? '';
            document.getElementById('ad_price').value = pkg.price ?? 0;
            document.getElementById('ad_duration_days').value = pkg.duration_days ?? 7;
            document.getElementById('ad_max_slots').value = pkg.max_concurrent_slots ?? '';
            document.getElementById('ad_status').value = pkg.status ?? 'active';
            document.getElementById('ad_description').value = pkg.description ?? '';
            document.getElementById('ad_features_text').value = pkg.features_text ?? '';
            document.getElementById('ad_requires_approval').checked = Boolean(pkg.requires_admin_approval);

            if (window.syncSelect2) window.syncSelect2(form.querySelectorAll('select'));
            document.getElementById('adPackageModal').classList.remove('hidden');
            document.getElementById('adFormBody').scrollTop = 0;
        }
    </script>
@endsection
