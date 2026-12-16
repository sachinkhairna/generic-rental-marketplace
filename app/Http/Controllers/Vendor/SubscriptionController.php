<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        // Current vendor subscription (dummy)
        $currentPlan = [
            'name' => 'Basic',
            'price' => 499,
            'expires_at' => now()->addDays(5)->format('d M Y'),
            'days_remaining' => 5,
            'features' => ['10 Product Listings', 'Basic Analytics', 'Standard Support'],
        ];

        // All available plans
        $plans = [
            [
                'id' => 'free',
                'name' => 'Free',
                'price' => 0,
                'period' => 'forever',
                'tagline' => 'Get started with basics',
                'features' => [
                    '5 Product Listings',
                    'Basic Profile',
                    'Community Support',
                    'Standard Search Visibility',
                ],
                'limitations' => [
                    'No Analytics',
                    'No Featured Placement',
                    'No Campaign Tools',
                ],
                'color' => 'gray',
                'popular' => false,
            ],
            [
                'id' => 'basic',
                'name' => 'Basic',
                'price' => 499,
                'period' => 'month',
                'tagline' => 'Perfect for small vendors',
                'features' => [
                    '25 Product Listings',
                    'Basic Analytics Dashboard',
                    'Better Search Visibility',
                    'Email Support',
                    'Standard Booking Tools',
                ],
                'limitations' => [
                    'No Featured Placement',
                    'No Campaign Tools',
                ],
                'color' => 'blue',
                'popular' => false,
            ],
            [
                'id' => 'pro',
                'name' => 'Pro',
                'price' => 999,
                'period' => 'month',
                'tagline' => 'Most popular for growing businesses',
                'features' => [
                    'Unlimited Product Listings',
                    'Advanced Analytics & Reports',
                    'Featured Product Placement',
                    'Campaign Creation Tools',
                    'Priority Email Support',
                    'Lead Generation (50/month)',
                    'Custom Business Profile',
                ],
                'limitations' => [],
                'color' => 'purple',
                'popular' => true,
            ],
            [
                'id' => 'premium',
                'name' => 'Premium',
                'price' => 1999,
                'period' => 'month',
                'tagline' => 'For established businesses',
                'features' => [
                    'Everything in Pro',
                    'Homepage Banner Placement',
                    'Unlimited Lead Generation',
                    'AI Price Suggestions',
                    'Dedicated Account Manager',
                    'API Access',
                    'Vendor SaaS Mini ERP',
                    'Priority Phone Support',
                    'Custom Campaign Packages',
                ],
                'limitations' => [],
                'color' => 'amber',
                'popular' => false,
            ],
        ];

        return view('vendor.subscription.index', compact('currentPlan', 'plans'));
    }

    public function checkout($planId)
    {
        $plans = [
            'free' => ['name' => 'Free', 'price' => 0],
            'basic' => ['name' => 'Basic', 'price' => 499],
            'pro' => ['name' => 'Pro', 'price' => 999],
            'premium' => ['name' => 'Premium', 'price' => 1999],
        ];

        if (!isset($plans[$planId])) {
            abort(404, 'Plan not found');
        }

        $plan = $plans[$planId];

        return view('vendor.subscription.checkout', compact('plan', 'planId'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|in:free,basic,pro,premium',
            'payment_method' => 'required|in:card,upi,netbanking',
        ]);

        // In real implementation: Process payment via Razorpay/Stripe
        // For now, redirect to success
        return redirect()->route('vendor.subscription.success', [
            'plan' => $request->plan_id,
        ]);
    }

    public function success(Request $request)
    {
        $planId = $request->get('plan', 'pro');
        $plans = [
            'free' => ['name' => 'Free', 'price' => 0],
            'basic' => ['name' => 'Basic', 'price' => 499],
            'pro' => ['name' => 'Pro', 'price' => 999],
            'premium' => ['name' => 'Premium', 'price' => 1999],
        ];

        $plan = $plans[$planId] ?? $plans['pro'];

        return view('vendor.subscription.success', compact('plan', 'planId'));
    }

    public function cancel()
    {
        return redirect()->route('vendor.subscription.index')
            ->with('info', 'Subscription upgrade was cancelled.');
    }
}