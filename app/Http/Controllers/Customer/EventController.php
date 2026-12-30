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
                'name' => 'Grand Wedding, Bridal Saree & Jewellery Expo 2026',
                'category' => 'Wedding',
                'date' => '2026-11-15',
                'location' => 'Surat Exhibition Center',
                'image' => 'wedding-expo.jpg',
                'is_featured' => true,
                'price' => 0,
                'description' => 'Meet Surat bridal couture designers, Banarasi saree stylists, kundan jewellers, and royal mandap planners under one roof.'
            ],
            [
                'id' => 2,
                'name' => 'Campus Fest & College Cultural Program Package',
                'category' => 'Corporate',
                'date' => '2026-10-18',
                'location' => 'Vesu & Athwa Campus Zone, Surat',
                'image' => 'college-fest.jpg',
                'is_featured' => true,
                'price' => 0,
                'description' => 'Ready-to-book concert DJ line-arrays, LED walls, stage lighting, and wireless mics curated for College Annual & Youth Fests.'
            ],
            [
                'id' => 3,
                'name' => 'Pastel Baby Shower (Godh Bharai) Theme Showcase',
                'category' => 'Birthday',
                'date' => '2026-10-25',
                'location' => 'Piplod & VIP Road, Surat',
                'image' => 'baby-shower.jpg',
                'is_featured' => true,
                'price' => 0,
                'description' => 'Floral jhula swings, Oh Baby neon backdrops, pastel drapes, and Silk Maternity Saree + Polki Jewellery styling.'
            ],
            [
                'id' => 4,
                'name' => 'Navratri Garba Night & Fashion Rental Gala',
                'category' => 'Festival',
                'date' => '2026-10-05',
                'location' => 'Ground, Vesu, Surat',
                'image' => 'garba.jpg',
                'is_featured' => true,
                'price' => 500,
                'description' => 'Chaniya choli, oxidized & kundan jewellery rentals, live Dhol, and festival sound lighting combos.'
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
