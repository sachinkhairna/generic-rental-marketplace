<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class EventController extends Controller
{
    public function index()
    {
        $events = [
            [
                'id' => 1,
                'name' => 'Grand Wedding Expo 2026',
                'category' => 'Wedding',
                'date' => '2026-11-15',
                'location' => 'Surat Exhibition Center',
                'image' => 'wedding-expo.jpg',
                'is_featured' => true,
                'price' => 0, // Free entry
                'description' => 'Meet top wedding planners, decorators, and vendors under one roof.'
            ],
            [
                'id' => 2,
                'name' => 'Navratri Garba Night',
                'category' => 'Festival',
                'date' => '2026-10-05',
                'location' => 'Ground, Vesu, Surat',
                'image' => 'garba.jpg',
                'is_featured' => true,
                'price' => 500,
                'description' => 'Experience the ultimate Garba night with live Dhol and top artists.'
            ],
            [
                'id' => 3,
                'name' => 'Corporate Tech Summit',
                'category' => 'Corporate',
                'date' => '2026-12-10',
                'location' => 'Mumbai Convention Center',
                'image' => 'tech-summit.jpg',
                'is_featured' => false,
                'price' => 1500,
                'description' => 'Network with industry leaders and explore new tech trends.'
            ],
        ];

        return view('customer.events.index', compact('events'));
    }

    public function show($id)
    {
        $event = [
            'id' => $id,
            'name' => 'Grand Wedding Expo 2026',
            'category' => 'Wedding',
            'date' => '2026-11-15',
            'time' => '10:00 AM - 8:00 PM',
            'location' => 'Surat Exhibition Center, Ring Road, Surat',
            'image' => 'wedding-expo.jpg',
            'is_featured' => true,
            'price' => 0,
            'description' => 'Meet top wedding planners, decorators, and vendors under one roof. Get exclusive discounts on bookings made during the expo.',
            'organizer' => 'EventPro India',
            'expected_footfall' => '10,000+',
            'stalls' => ['Decoration', 'Catering', 'Photography', 'Bridal Wear', 'Jewellery']
        ];

        return view('customer.events.show', compact('event'));
    }
}
