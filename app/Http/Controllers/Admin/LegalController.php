<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LegalController extends Controller
{
    public function pages()
    {
        $pages = [
            ['id' => 1, 'title' => 'Terms & Conditions', 'slug' => 'terms-conditions', 'updated' => '2026-08-15', 'status' => 'published'],
            ['id' => 2, 'title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'updated' => '2026-08-15', 'status' => 'published'],
            ['id' => 3, 'title' => 'Refund Policy', 'slug' => 'refund-policy', 'updated' => '2026-08-10', 'status' => 'published'],
            ['id' => 4, 'title' => 'Vendor Agreement', 'slug' => 'vendor-agreement', 'updated' => '2026-08-01', 'status' => 'published'],
            ['id' => 5, 'title' => 'Advertisement Policy', 'slug' => 'advertisement-policy', 'updated' => '2026-07-28', 'status' => 'draft'],
            ['id' => 6, 'title' => 'Community Guidelines', 'slug' => 'community-guidelines', 'updated' => '2026-07-20', 'status' => 'published'],
            ['id' => 7, 'title' => 'Cookie Policy', 'slug' => 'cookie-policy', 'updated' => '2026-08-15', 'status' => 'published'],
            ['id' => 8, 'title' => 'About Us', 'slug' => 'about-us', 'updated' => '2026-06-15', 'status' => 'published'],
        ];
        return view('admin.legal.pages', compact('pages'));
    }

    public function create()
    {
        $pageTypes = ['Legal', 'Policy', 'Informational', 'Marketing', 'FAQ'];
        return view('admin.legal.create', compact('pageTypes'));
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.legal.pages')->with('success', 'Page created successfully!');
    }

    public function edit($id)
    {
        $page = [
            'id' => $id,
            'title' => 'Terms & Conditions',
            'slug' => 'terms-conditions',
            'type' => 'Legal',
            'status' => 'published',
            'meta_title' => 'Terms & Conditions - RentalPro',
            'meta_description' => 'Read our terms and conditions for using the RentalPro platform.',
            'content' => '<h2>1. Introduction</h2><p>Welcome to RentalPro. By accessing our platform, you agree to these terms...</p><h2>2. User Obligations</h2><p>Users must provide accurate information...</p>',
            'created_at' => '2026-01-15',
            'updated_at' => '2026-08-15',
            'author' => 'Admin',
            'version' => 3,
        ];
        $pageTypes = ['Legal', 'Policy', 'Informational', 'Marketing', 'FAQ'];
        return view('admin.legal.edit', compact('page', 'pageTypes'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('admin.legal.pages')->with('success', 'Page updated successfully!');
    }

    public function show($id)
    {
        dd("sdff");
        $page = [
            'id' => $id,
            'title' => 'Terms & Conditions',
            'slug' => 'terms-conditions',
            'type' => 'Legal',
            'status' => 'published',
            'meta_title' => 'Terms & Conditions - RentalPro',
            'meta_description' => 'Read our terms and conditions for using the RentalPro platform.',
            'content' => '
                <h2>1. Introduction</h2>
                <p>Welcome to <strong>RentalPro</strong> - India\'s trusted rental marketplace. By accessing or using our platform, you agree to be bound by these Terms & Conditions.</p>

                <h2>2. Definitions</h2>
                <ul>
                    <li><strong>"Platform"</strong> refers to RentalPro website and mobile application</li>
                    <li><strong>"Vendor"</strong> refers to any individual or business listing products/services</li>
                    <li><strong>"Customer"</strong> refers to any user booking products/services</li>
                    <li><strong>"Booking"</strong> refers to a confirmed rental transaction</li>
                </ul>

                <h2>3. User Obligations</h2>
                <p>All users must provide accurate and complete information during registration. You are responsible for maintaining the confidentiality of your account credentials.</p>

                <h2>4. Booking & Payment Terms</h2>
                <p>All bookings are subject to vendor availability. Platform charges a 15% commission on successful bookings. Payment must be completed at the time of booking.</p>

                <h2>5. Cancellation & Refunds</h2>
                <p>Cancellation policies vary by vendor. Please review individual vendor policies before booking. Refunds are processed within 7-10 business days.</p>

                <h2>6. Prohibited Activities</h2>
                <ul>
                    <li>Posting false or misleading listings</li>
                    <li>Circumventing platform fees</li>
                    <li>Harassing other users or vendors</li>
                    <li>Uploading inappropriate content</li>
                </ul>

                <h2>7. Limitation of Liability</h2>
                <p>RentalPro acts as an intermediary marketplace. We are not liable for disputes between vendors and customers beyond our stated policies.</p>

                <h2>8. Governing Law</h2>
                <p>These terms are governed by the laws of India. Any disputes shall be subject to the jurisdiction of Surat courts.</p>

                <p><em>Last Updated: August 15, 2026</em></p>
            ',
            'created_at' => '2026-01-15',
            'updated_at' => '2026-08-15',
            'author' => 'Admin',
            'version' => 3,
            'views' => 12450,
        ];
        return view('admin.legal.show', compact('page'));
    }
public function showPublic($slug)
    {
        // Dummy data for public pages
        $pages = [
            'terms-conditions' => [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'updated' => '2026-08-15',
                'content' => '
                    <h2>1. Introduction</h2>
                    <p>Welcome to <strong>RentalPro</strong>. By accessing our platform, you agree to these terms.</p>
                    <h2>2. User Obligations</h2>
                    <p>All users must provide accurate information during registration.</p>
                    <h2>3. Booking & Payment</h2>
                    <p>Platform charges a 15% commission on successful bookings.</p>
                '
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'updated' => '2026-08-15',
                'content' => '
                    <h2>1. Data Collection</h2>
                    <p>We collect data to improve your experience on RentalPro.</p>
                    <h2>2. Location Data</h2>
                    <p>We use latitude/longitude to show nearby vendors.</p>
                '
            ],
            'refund-policy' => [
                'title' => 'Refund & Cancellation Policy',
                'slug' => 'refund-policy',
                'updated' => '2026-08-10',
                'content' => '
                    <h2>1. Rental Cancellation</h2>
                    <p>Free cancellation up to 48 hours before the rental start date.</p>
                    <h2>2. Refund Timeline</h2>
                    <p>Refunds are processed within 5-7 business days to the original payment method.</p>
                    <h2>3. Damage Policy</h2>
                    <p>Security deposits are refunded after product inspection, minus any damage charges.</p>
                '
            ],
             'damage-policy' => [
                'title' => 'Damage & Loss Policy',
                'slug' => 'damage-policy',
                'updated' => '2026-08-10',
                'content' => '
                    <h2>1. Product Inspection</h2>
                    <p>All products are inspected before delivery and after return. We document the condition with photos.</p>

                    <h2>2. Security Deposit</h2>
                    <p>A refundable security deposit is collected at the time of booking. This is refunded within 5-7 business days after product return, subject to inspection.</p>

                    <h2>3. Damage Charges</h2>
                    <ul class="list-disc pl-6 space-y-2 mt-2">
                        <li><strong>Minor Damage:</strong> Repair costs will be deducted from the security deposit.</li>
                        <li><strong>Major Damage:</strong> Customer may be charged up to 50% of the product value.</li>
                        <li><strong>Total Loss/Theft:</strong> Customer is liable for the full product replacement value.</li>
                    </ul>

                    <h2 class="mt-4">4. Reporting Damage</h2>
                    <p>Any damage must be reported within 24 hours of delivery. Failure to report may result in full liability.</p>
                '
            ],
            'about-us' => [
                'title' => 'About Us',
                'slug' => 'about-us',
                'updated' => '2026-06-15',
                'content' => '
                    <h2>Our Mission</h2>
                    <p>To make renting simple, affordable, and trustworthy for everyone.</p>
                    <h2>Our Vision</h2>
                    <p>To be India\'s most trusted generic rental and events marketplace.</p>
                '
            ]
        ];

        $page = $pages[$slug] ?? null;

        if (!$page) {
            abort(404, 'Page not found');
        }

        return view('customer.legal.show', compact('page'));
    }
    public function destroy($id)
    {
        return redirect()->route('admin.legal.pages')->with('success', 'Page deleted successfully!');
    }
}
