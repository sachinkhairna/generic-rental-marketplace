<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Advertisement;
use App\Models\AdvertisementPackage;
use App\Models\Booking;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\City;
use App\Models\Lead;
use App\Models\LeadItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\State;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\VendorQuote;
use App\Models\VendorQuoteItem;
use App\Models\VendorSubscription;
use App\Services\StorefrontCacheService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class SuratWeddingDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure roles exist when run standalone
        foreach (['admin', 'vendor', 'customer'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Ensure Gujarat & Surat exist
        $gujarat = State::updateOrCreate(
            ['code' => 'GJ'],
            ['name' => 'Gujarat']
        );

        $surat = City::updateOrCreate(
            ['state_id' => $gujarat->id, 'name' => 'Surat'],
            ['name' => 'Surat']
        );

        $admin = User::where('role', UserRole::ADMIN->value)->first();
        $password = Hash::make('password');

        // Align default seeded test vendor & customer to Surat as well
        User::where('email', 'vendor@rental.com')->update([
            'state_id' => $gujarat->id,
            'city_id' => $surat->id,
            'latitude' => 21.1702,
            'longitude' => 72.8311,
            'status' => 'active',
        ]);

        User::where('email', 'customer@rental.com')->update([
            'state_id' => $gujarat->id,
            'city_id' => $surat->id,
            'latitude' => 21.1591,
            'longitude' => 72.7758,
            'status' => 'active',
        ]);

        // Load Categories & Subcategories by slug
        $cat = Category::pluck('id', 'slug');
        if ($cat->isEmpty()) {
            $this->call(CategorySeeder::class);
            $cat = Category::pluck('id', 'slug');
        }

        $plans = Schema::hasTable('subscription_plans')
            ? SubscriptionPlan::pluck('id', 'slug')
            : collect();

        // 1. Seed Distinct Surat Wedding Vendors
        $vendorsSpec = [
            'rajwadi' => [
                'name' => 'Rajwadi Mandap & Decor Surat',
                'email' => 'rajwadi.surat@rental.com',
                'phone' => '9825101101',
                'latitude' => 21.1418, // Vesu, Surat
                'longitude' => 72.7709,
                'plan_slug' => 'pro',
            ],
            'patel_furniture' => [
                'name' => 'Patel Event Furniture & Seating',
                'email' => 'patelfurniture.surat@rental.com',
                'phone' => '9825102202',
                'latitude' => 21.1865, // Ring Road, Surat
                'longitude' => 72.8317,
                'plan_slug' => 'basic',
            ],
            'lenscraft' => [
                'name' => 'LensCraft Studio & Drones Surat',
                'email' => 'lenscraft.surat@rental.com',
                'phone' => '9825103303',
                'latitude' => 21.1583, // Piplod, Surat
                'longitude' => 72.7764,
                'plan_slug' => 'pro',
            ],
            'beats_lights' => [
                'name' => 'Beats & Lights AV Surat',
                'email' => 'beatslights.surat@rental.com',
                'phone' => '9825104404',
                'latitude' => 21.1526, // City Light, Surat
                'longitude' => 72.7966,
                'plan_slug' => 'premium',
            ],
            'kesar_couture' => [
                'name' => 'Kesar Bridal & Groom Couture Surat',
                'email' => 'kesarcouture.surat@rental.com',
                'phone' => '9825105505',
                'latitude' => 21.1782, // Athwa Lines, Surat
                'longitude' => 72.8054,
                'plan_slug' => 'pro',
            ],
            'shahi_baraat' => [
                'name' => 'Shahi Baraat & Vintage Cars Surat',
                'email' => 'shahibaraat.surat@rental.com',
                'phone' => '9825106606',
                'latitude' => 21.1959, // Adajan, Surat
                'longitude' => 72.7933,
                'plan_slug' => '3-day-free-trial',
            ],
            'trupti_catering' => [
                'name' => 'Trupti Royal Catering Rentals Surat',
                'email' => 'trupticatering.surat@rental.com',
                'phone' => '9825107707',
                'latitude' => 21.2136, // Varachha, Surat
                'longitude' => 72.8648,
                'plan_slug' => 'basic',
            ],
            'royal_properties' => [
                'name' => 'Surat Royal Properties & Venues',
                'email' => 'royalproperties.surat@rental.com',
                'phone' => '9825108808',
                'latitude' => 21.1398, // VIP Road, Vesu, Surat
                'longitude' => 72.7685,
                'plan_slug' => 'premium',
            ],
        ];

        $vendors = [];
        foreach ($vendorsSpec as $key => $spec) {
            $planSlug = $spec['plan_slug'];
            unset($spec['plan_slug']);

            $vendor = User::updateOrCreate(
                ['email' => $spec['email']],
                array_merge($spec, [
                    'password' => $password,
                    'role' => UserRole::VENDOR,
                    'status' => 'active',
                    'state_id' => $gujarat->id,
                    'city_id' => $surat->id,
                    'email_verified_at' => now(),
                    'approved_at' => now()->subDays(15),
                    'approved_by' => $admin?->id,
                    'has_used_trial' => $planSlug === '3-day-free-trial',
                ])
            );
            $vendor->assignRole('vendor');
            $vendors[$key] = $vendor;

            if ($plans->has($planSlug) && Schema::hasTable('vendor_subscriptions')) {
                $plan = SubscriptionPlan::find($plans[$planSlug]);
                if ($plan && !VendorSubscription::where('vendor_id', $vendor->id)->exists()) {
                    $isTrial = $plan->billing_cycle === 'trial';
                    VendorSubscription::create([
                        'vendor_id' => $vendor->id,
                        'plan_id' => $plan->id,
                        'status' => $isTrial ? 'trialing' : 'active',
                        'starts_at' => now()->subDays(1),
                        'ends_at' => now()->addDays(max(3, (int) $plan->duration_days)),
                        'trial_ends_at' => $isTrial ? now()->addDays(3) : null,
                        'amount_paid' => $plan->price,
                        'discount_amount' => 0,
                        'gst_amount' => round((float) $plan->price * 0.18, 2),
                        'total_paid' => round((float) $plan->price * 1.18, 2),
                        'auto_renew' => false,
                    ]);
                }
            }
        }

        // 2. Seed Surat Wedding Customers
        $customersSpec = [
            ['name' => 'Aarav Mehta (Surat)', 'email' => 'aarav.surat@rental.com', 'phone' => '9898112233', 'loyalty_points' => 650],
            ['name' => 'Kinjal Patel (Vesu, Surat)', 'email' => 'kinjal.surat@rental.com', 'phone' => '9898223344', 'loyalty_points' => 1450],
            ['name' => 'Devansh Shah (Piplod, Surat)', 'email' => 'devansh.surat@rental.com', 'phone' => '9898334455', 'loyalty_points' => 300],
            ['name' => 'Hetvi Desai (Adajan, Surat)', 'email' => 'hetvi.surat@rental.com', 'phone' => '9898445566', 'loyalty_points' => 2200],
        ];

        $customers = [];
        foreach ($customersSpec as $custData) {
            $cust = User::updateOrCreate(
                ['email' => $custData['email']],
                array_merge($custData, [
                    'password' => $password,
                    'role' => UserRole::CUSTOMER,
                    'status' => 'active',
                    'state_id' => $gujarat->id,
                    'city_id' => $surat->id,
                    'latitude' => 21.1591,
                    'longitude' => 72.7758,
                    'email_verified_at' => now(),
                ])
            );
            $cust->assignRole('customer');
            $customers[] = $cust;
        }

        // 3. Seed Wedding Products across Different Vendors & Categories in Surat
        $productsSpec = [
            // Rajwadi Mandap & Decor Surat
            [
                'vendor_key' => 'rajwadi',
                'cat' => 'furniture-decor',
                'sub' => 'wedding-mandaps-stages',
                'name' => 'Royal Marigold & Rajwadi Wedding Mandap Setup',
                'slug' => 'royal-marigold-rajwadi-wedding-mandap-surat',
                'description' => 'Handcrafted Gujarati Rajwadi wooden pillar mandap with fresh marigold garlands, velvet drapes, havan kund platform, and 4 kalash stands. Delivered & installed anywhere in Vesu, Piplod, Dumas Road, and Surat party plots.',
                'images' => [
                    'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=900&h=650&fit=crop',
                    'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 45000.00,
                'security_deposit' => 15000.00,
                'available_quantity' => 4,
                'is_featured' => true,
            ],
            [
                'vendor_key' => 'rajwadi',
                'cat' => 'furniture-decor',
                'sub' => 'entrance-gates-arches',
                'name' => 'Grand Floral Welcome Entry Gate & Pathway Arch',
                'slug' => 'grand-floral-welcome-entry-gate-surat',
                'description' => '20ft illuminated floral entrance gate with pastel rose arches and brass diya walkway for Surat wedding venues.',
                'images' => [
                    'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 18500.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 6,
                'is_featured' => true,
            ],
            [
                'vendor_key' => 'rajwadi',
                'cat' => 'furniture-decor',
                'sub' => 'wedding-mandaps-stages',
                'name' => 'Pastel Sangeet & Mehndi Swing Stage Backdrop',
                'slug' => 'pastel-sangeet-mehndi-swing-stage-surat',
                'description' => 'Boho pastel floral jhula with macrame cushions, marigold hangings, and fairy lights ideal for Haldi & Mehndi ceremonies in Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 14000.00,
                'security_deposit' => 4000.00,
                'available_quantity' => 5,
                'is_featured' => false,
            ],

            // Patel Event Furniture & Seating
            [
                'vendor_key' => 'patel_furniture',
                'cat' => 'furniture-decor',
                'sub' => 'banquet-chairs-sofas',
                'name' => 'Gold Chiavari Banquet Chairs with Ivory Cushion',
                'slug' => 'gold-chiavari-banquet-chairs-surat',
                'description' => 'Luxury gold Chiavari wedding chairs with plush white cushions. Ideal for reception dining, phera seating, and VIP stages across Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'daily',
                'price_per_unit' => 65.00,
                'security_deposit' => 3000.00,
                'available_quantity' => 800,
                'is_featured' => true,
            ],
            [
                'vendor_key' => 'patel_furniture',
                'cat' => 'furniture-decor',
                'sub' => 'banquet-chairs-sofas',
                'name' => 'Royal Maharaja Bride & Groom Velvet Reception Sofa',
                'slug' => 'royal-maharaja-bride-groom-sofa-surat',
                'description' => 'Carved golden teakwood 3-seater stage sofa with crimson/ivory velvet upholstery and 2 matching side chairs.',
                'images' => [
                    'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 6500.00,
                'security_deposit' => 2500.00,
                'available_quantity' => 10,
                'is_featured' => false,
            ],
            [
                'vendor_key' => 'patel_furniture',
                'cat' => 'furniture-decor',
                'sub' => 'dining-tables-linens',
                'name' => '8-Seater Round Banquet Tables with Satin Overlay',
                'slug' => 'round-banquet-tables-satin-overlay-surat',
                'description' => 'Sturdy folding 6ft round banquet tables complete with crisp white tablecloths, champagne runners, and gold-ringed napkins.',
                'images' => [
                    'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'daily',
                'price_per_unit' => 450.00,
                'security_deposit' => 2000.00,
                'available_quantity' => 120,
                'is_featured' => false,
            ],

            // LensCraft Studio & Drones Surat
            [
                'vendor_key' => 'lenscraft',
                'cat' => 'electronics-cameras',
                'sub' => 'dslr-mirrorless-cameras',
                'name' => 'Sony A7 IV Wedding Cinema Kit (24-70mm + 85mm GM)',
                'slug' => 'sony-a7-iv-wedding-cinema-kit-surat',
                'description' => 'Full-frame 4K60 mirrorless wedding camera kit with Sony 24-70mm f/2.8 GM II, 85mm portrait prime, 3 batteries, and dual CFexpress cards.',
                'images' => [
                    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'daily',
                'price_per_unit' => 2800.00,
                'security_deposit' => 10000.00,
                'available_quantity' => 6,
                'is_featured' => true,
            ],
            [
                'vendor_key' => 'lenscraft',
                'cat' => 'electronics-cameras',
                'sub' => 'wedding-drones-gimbals',
                'name' => 'DJI Mavic 3 Pro 4K Wedding Aerial Drone + Operator',
                'slug' => 'dji-mavic-3-pro-wedding-drone-surat',
                'description' => 'Triple-camera Hasselblad aerial drone with licensed Surat pilot for grand baraat, varamala, and Dumas beach pre-wedding shoots.',
                'images' => [
                    'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 7500.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 4,
                'is_featured' => false,
            ],
            [
                'vendor_key' => 'lenscraft',
                'cat' => 'electronics-cameras',
                'sub' => 'wedding-drones-gimbals',
                'name' => 'DJI RS 4 Pro Gimbal & Godox SL150 Studio Light Pair',
                'slug' => 'dji-rs4-pro-gimbal-studio-light-surat',
                'description' => 'Carbon-fiber 3-axis cinema gimbal bundled with 2 continuous LED softboxes for smooth sangeet dance & bridal portraits.',
                'images' => [
                    'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'daily',
                'price_per_unit' => 1400.00,
                'security_deposit' => 4000.00,
                'available_quantity' => 8,
                'is_featured' => false,
            ],

            // Beats & Lights AV Surat
            [
                'vendor_key' => 'beats_lights',
                'cat' => 'electronics-cameras',
                'sub' => 'led-walls-projectors',
                'name' => '16x10 ft Outdoor P3 High-Brightness Wedding LED Wall',
                'slug' => '16x10-p3-outdoor-wedding-led-wall-surat',
                'description' => 'Seamless P3 SMD LED backdrop screen with NovaStar processor, live camera feed input, and truss mounting for Surat wedding lawns.',
                'images' => [
                    'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 22000.00,
                'security_deposit' => 10000.00,
                'available_quantity' => 5,
                'is_featured' => true,
            ],
            [
                'vendor_key' => 'beats_lights',
                'cat' => 'event-services',
                'sub' => 'dj-sound-systems',
                'name' => 'JBL Line Array Sangeet DJ Sound System (8000W)',
                'slug' => 'jbl-line-array-sangeet-dj-sound-surat',
                'description' => 'Concert-grade JBL dual top + 4 dual-18 bass subwoofers, Pioneer CDJ console, 4 cordless Sennheiser mics, and experienced wedding DJ.',
                'images' => [
                    'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 16500.00,
                'security_deposit' => 6000.00,
                'available_quantity' => 5,
                'is_featured' => true,
            ],
            [
                'vendor_key' => 'beats_lights',
                'cat' => 'event-services',
                'sub' => 'wedding-lighting-effects',
                'name' => 'Cold Pyro Sparklers (12 Shots) + Low Fog Varmala Combo',
                'slug' => 'cold-pyro-low-fog-varmala-combo-surat',
                'description' => 'Smokeless cold pyro fountains and dry-ice cloud-walk low fog effect for magical couple entries and varmala moments.',
                'images' => [
                    'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 9500.00,
                'security_deposit' => 2500.00,
                'available_quantity' => 15,
                'is_featured' => false,
            ],
            [
                'vendor_key' => 'beats_lights',
                'cat' => 'event-services',
                'sub' => 'tent-pandal-cooling',
                'name' => 'Jumbo Outdoor Mist Fan & Air Cooler Pack (10 Units)',
                'slug' => 'jumbo-outdoor-mist-fan-cooler-surat',
                'description' => 'High-throw 26-inch misting fans and desert air coolers to keep Surat daytime haldi and wedding mandaps comfortable.',
                'images' => [
                    'https://images.unsplash.com/photo-1527529482837-4698179dc6ce?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'daily',
                'price_per_unit' => 6500.00,
                'security_deposit' => 3000.00,
                'available_quantity' => 12,
                'is_featured' => false,
            ],

            // Kesar Bridal & Groom Couture Surat (Ladies Fashion: Saree, Kurti, Jewellery, Lehenga — Rent & Buy)
            [
                'vendor_key' => 'kesar_couture',
                'cat' => 'fashion-attire',
                'sub' => 'designer-sarees',
                'name' => 'Banarasi Katan Zari Royal Bridal Silk Saree (Rent or Buy)',
                'slug' => 'banarasi-katan-zari-bridal-silk-saree-surat',
                'description' => 'Pure Banarasi gold-zari weaving silk saree with stitched brocade designer blouse & fall-pico complete. Available to rent for receptions or buy brand new.',
                'images' => [
                    'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'weekly',
                'listing_type' => 'both',
                'price_per_unit' => 2400.00,
                'sale_price' => 11900.00,
                'security_deposit' => 3000.00,
                'available_quantity' => 10,
                'is_featured' => true,
                'combo_tag' => 'Ladies Fashion Combo',
            ],
            [
                'vendor_key' => 'kesar_couture',
                'cat' => 'fashion-attire',
                'sub' => 'designer-sarees',
                'name' => 'Pastel Organza Floral Handwork Baby Shower Saree',
                'slug' => 'pastel-organza-floral-baby-shower-saree-surat',
                'description' => 'Feather-light blush pink organza saree with pearl scallop border—perfect for Baby Shower (Godh Bharai), Haldi, and daytime functions.',
                'images' => [
                    'https://images.unsplash.com/photo-1583391733956-6c78276477e2?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'weekly',
                'listing_type' => 'both',
                'price_per_unit' => 1650.00,
                'sale_price' => 6499.00,
                'security_deposit' => 2000.00,
                'available_quantity' => 12,
                'is_featured' => true,
                'combo_tag' => 'Baby Shower',
            ],
            [
                'vendor_key' => 'kesar_couture',
                'cat' => 'fashion-attire',
                'sub' => 'kurtis-anarkali-sets',
                'name' => 'Lucknowi Chikankari Georgette Festive Kurti & Sharara Set',
                'slug' => 'lucknowi-chikankari-festive-kurti-sharara-surat',
                'description' => 'Soft pastel mint georgette kurti-sharara trio with mirror gotta-patti dupatta. Lightweight and breathable for Mehndi, Pooja, and college ethnic days.',
                'images' => [
                    'https://images.unsplash.com/photo-1583391733981-8b530b5835f8?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'weekly',
                'listing_type' => 'both',
                'price_per_unit' => 899.00,
                'sale_price' => 3499.00,
                'security_deposit' => 1000.00,
                'available_quantity' => 20,
                'is_featured' => true,
                'combo_tag' => 'Ladies Fashion Combo',
            ],
            [
                'vendor_key' => 'kesar_couture',
                'cat' => 'fashion-attire',
                'sub' => 'kurtis-anarkali-sets',
                'name' => 'Bandhani Mirror-Work Navratri Anarkali Kurti Gown',
                'slug' => 'bandhani-mirror-work-anarkali-kurti-gown-surat',
                'description' => 'Surati genuine silk-bandhani flared kurti gown with hand-mirror yoke work—available for weekly rental or outright purchase.',
                'images' => [
                    'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'weekly',
                'listing_type' => 'buy',
                'price_per_unit' => 2999.00,
                'sale_price' => 2999.00,
                'security_deposit' => 0.00,
                'available_quantity' => 18,
                'is_featured' => false,
                'combo_tag' => null,
            ],
            [
                'vendor_key' => 'kesar_couture',
                'cat' => 'fashion-attire',
                'sub' => 'bridal-lehengas',
                'name' => 'Surati Zardozi Crimson Bridal Lehenga (Double Dupatta)',
                'slug' => 'surati-zardozi-crimson-bridal-lehenga-surat',
                'description' => 'Hand-embroidered pure silk bridal lehenga with heavy can-can flare, customized blouse alteration, and veiled net dupatta. Dry-cleaned & ready at Athwa store.',
                'images' => [
                    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'weekly',
                'listing_type' => 'both',
                'price_per_unit' => 11500.00,
                'sale_price' => 38500.00,
                'security_deposit' => 8000.00,
                'available_quantity' => 8,
                'is_featured' => true,
                'combo_tag' => 'Wedding Combo',
            ],
            [
                'vendor_key' => 'kesar_couture',
                'cat' => 'fashion-attire',
                'sub' => 'groom-sherwanis-safas',
                'name' => 'Royal Ivory Chikankari Groom Sherwani + Safa & Mala',
                'slug' => 'royal-ivory-chikankari-groom-sherwani-surat',
                'description' => 'Bespoke ivory silk sherwani with embroidered stole, pleated churidar, emerald haar, mojari, and tied velvet safa.',
                'images' => [
                    'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'weekly',
                'listing_type' => 'rent',
                'price_per_unit' => 5800.00,
                'security_deposit' => 4000.00,
                'available_quantity' => 12,
                'is_featured' => false,
            ],
            [
                'vendor_key' => 'kesar_couture',
                'cat' => 'fashion-attire',
                'sub' => 'bridal-jewellery-sets',
                'name' => 'Rajputana Polki Kundan Bridal Choker & Mathapatti Set',
                'slug' => 'rajputana-polki-kundan-bridal-jewellery-surat',
                'description' => 'Complete 9-piece heritage bridal jewellery kit: choker, rani haar, jhumkas, maang tikka, passaa, nath, and hathphool.',
                'images' => [
                    'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'weekly',
                'listing_type' => 'both',
                'price_per_unit' => 2200.00,
                'sale_price' => 7800.00,
                'security_deposit' => 2500.00,
                'available_quantity' => 14,
                'is_featured' => true,
                'combo_tag' => 'Ladies Fashion Combo',
            ],
            [
                'vendor_key' => 'kesar_couture',
                'cat' => 'fashion-attire',
                'sub' => 'bridal-jewellery-sets',
                'name' => 'American Diamond Pastel Mint Cocktail Necklace & Bangle Pack',
                'slug' => 'american-diamond-pastel-cocktail-jewellery-surat',
                'description' => 'AAA Zirconia sparkling pastel-green choker set with matching drop earrings and cocktail bracelet—available for Sangeet rent or outright purchase.',
                'images' => [
                    'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'weekly',
                'listing_type' => 'both',
                'price_per_unit' => 1250.00,
                'sale_price' => 4200.00,
                'security_deposit' => 1500.00,
                'available_quantity' => 16,
                'is_featured' => true,
                'combo_tag' => 'Baby Shower',
            ],

            // Program & Celebration Rental Combos (College Program & Baby Shower)
            [
                'vendor_key' => 'beats_lights',
                'cat' => 'program-event-combos',
                'sub' => 'college-program-combos',
                'name' => 'Campus Cultural Fest & Farewell Stage + DJ + LED Combo',
                'slug' => 'college-program-fest-stage-dj-led-combo-surat',
                'description' => 'All-in-one College Program Rental Combo: 24x16 ft concert stage, 8000W JBL Line Array DJ, 12x8 P3 LED backdrop screen, 6 cordless mics & sharpy beam lights.',
                'images' => [
                    'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'listing_type' => 'rent',
                'price_per_unit' => 28500.00,
                'security_deposit' => 8000.00,
                'available_quantity' => 5,
                'is_featured' => true,
                'combo_tag' => 'College Program',
            ],
            [
                'vendor_key' => 'rajwadi',
                'cat' => 'program-event-combos',
                'sub' => 'baby-shower-combos',
                'name' => 'Dreamy Pastel Baby Shower (Godh Bharai) Jhula & Decor Combo',
                'slug' => 'pastel-baby-shower-jhula-decor-combo-surat',
                'description' => 'Complete Baby Shower Combo: floral cushioned swing jhula, "Oh Baby" neon arch, balloon garland backdrop, 40 pastel Chiavari chairs & welcome easel.',
                'images' => [
                    'https://images.unsplash.com/photo-1519741497674-611481863552?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'listing_type' => 'rent',
                'price_per_unit' => 13500.00,
                'security_deposit' => 3500.00,
                'available_quantity' => 6,
                'is_featured' => true,
                'combo_tag' => 'Baby Shower',
            ],

            // Shahi Baraat & Vintage Cars Surat
            [
                'vendor_key' => 'shahi_baraat',
                'cat' => 'vehicles-transport',
                'sub' => 'vintage-baraat-cars',
                'name' => '1935 Classic Open-Top Vintage Baraat Car (Decorated)',
                'slug' => 'classic-open-top-vintage-baraat-car-surat',
                'description' => 'Restored cream & maroon open-top vintage car with fresh floral bonnet garland and uniformed chauffeur for 6-hour Surat wedding procession.',
                'images' => [
                    'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 15000.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 3,
                'is_featured' => true,
            ],
            [
                'vendor_key' => 'shahi_baraat',
                'cat' => 'vehicles-transport',
                'sub' => 'luxury-wedding-cars',
                'name' => 'Mercedes-Benz E-Class Floral Decorated Vidaai Car',
                'slug' => 'mercedes-e-class-decorated-vidaai-car-surat',
                'description' => 'Chauffeur-driven white Mercedes-Benz E-Class with ribbon & orchid decoration for groom baraat arrival or bride vidaai in Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1549317661-bd82d8ce0db2?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'daily',
                'price_per_unit' => 12500.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 4,
                'is_featured' => false,
            ],
            [
                'vendor_key' => 'shahi_baraat',
                'cat' => 'vehicles-transport',
                'sub' => 'ghodi-baggi-guest-buses',
                'name' => 'Royal White Victorian Wedding Baggi with LED & Chhatri',
                'slug' => 'royal-white-victorian-wedding-baggi-surat',
                'description' => 'Two-horse white Cinderella baggi with warm LED trim, royal red umbrella attendants, and brass band coordination across Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 11000.00,
                'security_deposit' => 3000.00,
                'available_quantity' => 3,
                'is_featured' => false,
            ],

            // Trupti Royal Catering Rentals Surat
            [
                'vendor_key' => 'trupti_catering',
                'cat' => 'catering-hospitality',
                'sub' => 'chafing-dishes-buffet',
                'name' => 'Hammered Copper Royal Chafing Dish Buffet Set (15 Units)',
                'slug' => 'hammered-copper-royal-chafing-dish-set-surat',
                'description' => 'Hydraulic soft-close hammered copper 8L round & rectangular chafing dishes with induction/fuel warmers and brass serving spoons.',
                'images' => [
                    'https://images.unsplash.com/photo-1555244162-803834f70033?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 9000.00,
                'security_deposit' => 4000.00,
                'available_quantity' => 10,
                'is_featured' => true,
            ],
            [
                'vendor_key' => 'trupti_catering',
                'cat' => 'catering-hospitality',
                'sub' => 'live-food-stall-counters',
                'name' => 'Illuminated Wooden Live Chaat & Mocktail Counter Carts (Set of 4)',
                'slug' => 'illuminated-live-chaat-mocktail-carts-surat',
                'description' => 'Vintage teakwood food carts with overhead Edison bulbs, glass sneeze-guards, and storage shelves for Gujarati farsan & chaat stations.',
                'images' => [
                    'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 12000.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 6,
                'is_featured' => false,
            ],
            [
                'vendor_key' => 'trupti_catering',
                'cat' => 'catering-hospitality',
                'sub' => 'dinnerware-glassware-sets',
                'name' => 'Gold-Rim Bone China & Crystal Glassware Set (200 Guests)',
                'slug' => 'gold-rim-bone-china-crockery-200-surat',
                'description' => 'Complete sanitized 200-guest dinnerware package including 11" dinner plates, katoris, gold forks/spoons, and stemmed mocktail glasses.',
                'images' => [
                    'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 7500.00,
                'security_deposit' => 4000.00,
                'available_quantity' => 8,
                'is_featured' => false,
            ],

            // Surat Royal Properties & Venues (Property Rent Feature)
            [
                'vendor_key' => 'royal_properties',
                'cat' => 'property-rent',
                'sub' => 'flats-apartments-rent',
                'name' => '3 BHK Fully Furnished Sky-View Apartment — Vesu VIP Road',
                'slug' => '3bhk-furnished-apartment-vesu-surat',
                'description' => 'Spacious 1850 sq.ft 3 BHK luxury apartment with modular kitchen, 4 ACs, covered parking, clubhouse access, and 24x7 security on VIP Road, Vesu, Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=900&h=650&fit=crop',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'monthly',
                'price_per_unit' => 38000.00,
                'security_deposit' => 75000.00,
                'available_quantity' => 2,
                'is_featured' => true,
                'is_property' => true,
                'property_type' => 'Apartment / Flat',
                'bhk' => '3 BHK',
                'area_sqft' => 1850,
                'furnishing' => 'Fully Furnished',
                'property_city' => 'Surat',
                'property_locality' => 'Vesu, VIP Road',
            ],
            [
                'vendor_key' => 'royal_properties',
                'cat' => 'property-rent',
                'sub' => 'villas-farmhouses-rent',
                'name' => '4 BHK Private Pool Wedding Guest Villa — Dumas Road, Surat',
                'slug' => '4bhk-pool-villa-dumas-road-surat',
                'description' => 'Designer 4200 sq.ft private pool bungalow ideal for wedding family stay, haldi pool party, and corporate retreats near Dumas Road, Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1613977257363-707ba9348227?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'daily',
                'price_per_unit' => 18500.00,
                'security_deposit' => 15000.00,
                'available_quantity' => 1,
                'is_featured' => true,
                'is_property' => true,
                'property_type' => 'Villa / Bungalow',
                'bhk' => '4+ BHK',
                'area_sqft' => 4200,
                'furnishing' => 'Fully Furnished',
                'property_city' => 'Surat',
                'property_locality' => 'Dumas Road',
            ],
            [
                'vendor_key' => 'royal_properties',
                'cat' => 'property-rent',
                'sub' => 'wedding-venues-party-plots',
                'name' => 'Avadh Grand Lawn & AC Banquet Party Plot (800 Guests)',
                'slug' => 'avadh-grand-wedding-party-plot-surat',
                'description' => '25,000 sq.ft landscaped wedding party plot with indoor AC banquet hall, bridal dressing suites, and 200-car valet parking in Piplod, Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'event_based',
                'price_per_unit' => 85000.00,
                'security_deposit' => 25000.00,
                'available_quantity' => 1,
                'is_featured' => true,
                'is_property' => true,
                'property_type' => 'Wedding Party Plot / Venue',
                'bhk' => '500+ Guests Lawn',
                'area_sqft' => 25000,
                'furnishing' => 'Fully Furnished',
                'property_city' => 'Surat',
                'property_locality' => 'Piplod, Gaurav Path',
            ],
            [
                'vendor_key' => 'royal_properties',
                'cat' => 'property-rent',
                'sub' => 'commercial-shops-warehouses',
                'name' => 'Prime Ring Road Commercial Showroom / Studio Floor',
                'slug' => 'ring-road-commercial-showroom-surat',
                'description' => 'Road-facing 1400 sq.ft glass facade showroom ideal for textile boutiques, bridal studios, or pop-up exhibitions on Ring Road, Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1497366216548-37526070297c?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'monthly',
                'price_per_unit' => 52000.00,
                'security_deposit' => 100000.00,
                'available_quantity' => 1,
                'is_featured' => false,
                'is_property' => true,
                'property_type' => 'Commercial Shop / Office',
                'bhk' => 'Commercial Space',
                'area_sqft' => 1400,
                'furnishing' => 'Semi-Furnished',
                'property_city' => 'Surat',
                'property_locality' => 'Ring Road',
            ],
            [
                'vendor_key' => 'royal_properties',
                'cat' => 'property-rent',
                'sub' => 'flats-apartments-rent',
                'name' => '2 BHK Riverfront Semi-Furnished Family Flat — Adajan',
                'slug' => '2bhk-riverfront-flat-adajan-surat',
                'description' => 'Well-ventilated 1220 sq.ft 2 BHK flat with wardrobes, modular kitchen, and Tapi riverfront view in Adajan, Surat.',
                'images' => [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=900&h=650&fit=crop',
                ],
                'rental_type' => 'monthly',
                'price_per_unit' => 21000.00,
                'security_deposit' => 42000.00,
                'available_quantity' => 3,
                'is_featured' => false,
                'is_property' => true,
                'property_type' => 'Apartment / Flat',
                'bhk' => '2 BHK',
                'area_sqft' => 1220,
                'furnishing' => 'Semi-Furnished',
                'property_city' => 'Surat',
                'property_locality' => 'Adajan, Pal',
            ],
        ];

        $productsBySlug = [];
        foreach ($productsSpec as $item) {
            $vendor = $vendors[$item['vendor_key']];
            $categoryId = $cat[$item['cat']] ?? $cat->first();
            $subcategoryId = $cat[$item['sub']] ?? null;

            $salePrice = $item['sale_price'] ?? null;
            $originalPrice = $item['original_price'] ?? round((float) $item['price_per_unit'] * 1.28, -1);

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'vendor_id' => $vendor->id,
                    'category_id' => $categoryId,
                    'subcategory_id' => $subcategoryId,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'images' => $item['images'],
                    'rental_type' => $item['rental_type'],
                    'listing_type' => $item['listing_type'] ?? 'rent',
                    'price_per_unit' => $item['price_per_unit'],
                    'original_price' => $originalPrice,
                    'sale_price' => $salePrice,
                    'security_deposit' => $item['security_deposit'],
                    'available_quantity' => $item['available_quantity'],
                    'is_featured' => $item['is_featured'],
                    'combo_tag' => $item['combo_tag'] ?? null,
                    'is_property' => $item['is_property'] ?? false,
                    'property_type' => $item['property_type'] ?? null,
                    'bhk' => $item['bhk'] ?? null,
                    'area_sqft' => $item['area_sqft'] ?? null,
                    'furnishing' => $item['furnishing'] ?? null,
                    'property_city' => $item['property_city'] ?? null,
                    'property_locality' => $item['property_locality'] ?? null,
                    'status' => 'active',
                ]
            );

            $productsBySlug[$item['slug']] = $product;
        }

        // 4. Seed Surat Wedding Bookings & Reviews
        $mandap = $productsBySlug['royal-marigold-rajwadi-wedding-mandap-surat'] ?? null;
        $chairs = $productsBySlug['gold-chiavari-banquet-chairs-surat'] ?? null;
        $camera = $productsBySlug['sony-a7-iv-wedding-cinema-kit-surat'] ?? null;
        $dj = $productsBySlug['jbl-line-array-sangeet-dj-sound-surat'] ?? null;
        $lehenga = $productsBySlug['surati-zardozi-crimson-bridal-lehenga-surat'] ?? null;
        $car = $productsBySlug['classic-open-top-vintage-baraat-car-surat'] ?? null;

        $bookingsSpec = [
            [
                'booking_number' => 'BK-SRT-202601',
                'customer' => $customers[0],
                'product' => $mandap,
                'start_date' => now()->subDays(12)->toDateString(),
                'end_date' => now()->subDays(10)->toDateString(),
                'quantity' => 1,
                'delivery_charge' => 1500.00,
                'status' => 'completed',
                'payment_status' => 'paid',
                'payment_method' => 'Razorpay',
                'address' => 'Courtyard Wedding Lawn, VIP Road, Vesu, Surat - 395007',
                'lat' => 21.1418,
                'lng' => 72.7709,
                'review' => ['rating' => 5, 'comment' => 'Stunning marigold mandap setup at Vesu! Team finished installation 3 hours before baraat arrival.'],
            ],
            [
                'booking_number' => 'BK-SRT-202602',
                'customer' => $customers[1],
                'product' => $chairs,
                'start_date' => now()->subDays(8)->toDateString(),
                'end_date' => now()->subDays(7)->toDateString(),
                'quantity' => 400,
                'delivery_charge' => 1000.00,
                'status' => 'completed',
                'payment_status' => 'paid',
                'payment_method' => 'UPI',
                'address' => 'Avadh Utopia Banquet, Dumas Road, Surat - 395007',
                'lat' => 21.1325,
                'lng' => 72.7520,
                'review' => ['rating' => 5, 'comment' => 'All 400 gold Chiavari chairs were spotless with clean cushions. Best wedding seating vendor in Surat!'],
            ],
            [
                'booking_number' => 'BK-SRT-202603',
                'customer' => $customers[2],
                'product' => $dj,
                'start_date' => now()->addDays(5)->toDateString(),
                'end_date' => now()->addDays(6)->toDateString(),
                'quantity' => 1,
                'delivery_charge' => 800.00,
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_method' => 'Razorpay',
                'address' => 'Rangoli Party Plot, Piplod, Surat - 395007',
                'lat' => 21.1583,
                'lng' => 72.7764,
                'review' => null,
            ],
            [
                'booking_number' => 'BK-SRT-202604',
                'customer' => $customers[3],
                'product' => $lehenga,
                'start_date' => now()->addDays(10)->toDateString(),
                'end_date' => now()->addDays(14)->toDateString(),
                'quantity' => 1,
                'delivery_charge' => 0.00,
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_method' => 'Card',
                'address' => 'La Victoria Heritage Villa, Adajan, Surat - 395009',
                'lat' => 21.1959,
                'lng' => 72.7933,
                'review' => null,
            ],
            [
                'booking_number' => 'BK-SRT-202605',
                'customer' => $customers[0],
                'product' => $car,
                'start_date' => now()->addDays(15)->toDateString(),
                'end_date' => now()->addDays(15)->toDateString(),
                'quantity' => 1,
                'delivery_charge' => 500.00,
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => 'Razorpay',
                'address' => 'Athwa Gate to Canal Road Party Plot, Surat - 395001',
                'lat' => 21.1782,
                'lng' => 72.8054,
                'review' => null,
            ],
        ];

        foreach ($bookingsSpec as $b) {
            if (!$b['product']) {
                continue;
            }
            $prod = $b['product'];
            $subtotal = round((float) $prod->price_per_unit * $b['quantity'], 2);
            $platformFee = round($subtotal * 0.07, 2);
            $tax = round($subtotal * 0.18, 2);
            $total = round($subtotal + (float) $prod->security_deposit + $b['delivery_charge'] + $platformFee + $tax, 2);
            $payout = round($subtotal - $platformFee, 2);

            $booking = Booking::updateOrCreate(
                ['booking_number' => $b['booking_number']],
                [
                    'customer_id' => $b['customer']->id,
                    'vendor_id' => $prod->vendor_id,
                    'product_id' => $prod->id,
                    'rental_type' => $prod->rental_type,
                    'start_date' => $b['start_date'],
                    'end_date' => $b['end_date'],
                    'quantity' => $b['quantity'],
                    'price_per_unit' => $prod->price_per_unit,
                    'subtotal' => $subtotal,
                    'security_deposit' => $prod->security_deposit,
                    'delivery_charge' => $b['delivery_charge'],
                    'platform_fee' => $platformFee,
                    'tax_amount' => $tax,
                    'discount_amount' => 0.00,
                    'total_amount' => $total,
                    'vendor_payout' => $payout,
                    'status' => $b['status'],
                    'payment_status' => $b['payment_status'],
                    'payment_method' => $b['payment_method'],
                    'transaction_id' => 'TXN-' . str_replace('BK-', '', $b['booking_number']),
                    'paid_at' => $b['payment_status'] === 'paid' ? now()->subDays(2) : null,
                    'delivery_address' => $b['address'],
                    'delivery_latitude' => $b['lat'],
                    'delivery_longitude' => $b['lng'],
                    'scheduled_time' => $b['start_date'] . ' 09:00:00',
                    'delivery_notes' => 'Surat Wedding Event Delivery - Coordinate with venue manager on arrival.',
                ]
            );

            if ($b['review'] && Schema::hasTable('reviews')) {
                Review::updateOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'product_id' => $prod->id,
                        'customer_id' => $b['customer']->id,
                        'rating' => $b['review']['rating'],
                        'comment' => $b['review']['comment'],
                    ]
                );
            }
        }

        // Extra review for camera kit
        if ($camera && Schema::hasTable('reviews')) {
            $camBooking = Booking::updateOrCreate(
                ['booking_number' => 'BK-SRT-202606'],
                [
                    'customer_id' => $customers[2]->id,
                    'vendor_id' => $camera->vendor_id,
                    'product_id' => $camera->id,
                    'rental_type' => $camera->rental_type,
                    'start_date' => now()->subDays(5)->toDateString(),
                    'end_date' => now()->subDays(3)->toDateString(),
                    'quantity' => 1,
                    'price_per_unit' => $camera->price_per_unit,
                    'subtotal' => 5600.00,
                    'security_deposit' => $camera->security_deposit,
                    'delivery_charge' => 0.00,
                    'platform_fee' => 392.00,
                    'tax_amount' => 1008.00,
                    'discount_amount' => 0.00,
                    'total_amount' => 17000.00,
                    'vendor_payout' => 5208.00,
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'payment_method' => 'UPI',
                    'transaction_id' => 'TXN-SRT-202606',
                    'paid_at' => now()->subDays(6),
                    'delivery_address' => 'Dumas Beach Resort Road, Surat - 395007',
                    'delivery_latitude' => 21.1150,
                    'delivery_longitude' => 72.7120,
                    'scheduled_time' => now()->subDays(5)->format('Y-m-d') . ' 08:00:00',
                ]
            );

            Review::updateOrCreate(
                ['booking_id' => $camBooking->id],
                [
                    'product_id' => $camera->id,
                    'customer_id' => $customers[2]->id,
                    'rating' => 5,
                    'comment' => 'Crystal sharp 85mm GM portraits during our Dumas pre-wedding shoot! Pickup from Piplod studio was super fast.',
                ]
            );
        }

        // 5. Seed Surat Wedding Customer Leads & Vendor Quotes
        if (Schema::hasTable('leads') && Schema::hasTable('lead_items')) {
            $lead1 = Lead::updateOrCreate(
                [
                    'customer_id' => $customers[0]->id,
                    'title' => 'Grand 500-Guest Gujarati Wedding Setup at Vesu, Surat',
                ],
                [
                    'lead_type' => 'event',
                    'event_type' => 'wedding',
                    'event_date' => now()->addDays(25)->toDateString(),
                    'guest_count' => 500,
                    'location' => 'Vesu, Surat, Gujarat',
                    'pincode' => '395007',
                    'budget_min' => 75000.00,
                    'budget_max' => 125000.00,
                    'description' => 'Looking for royal Rajwadi mandap decor, 500 gold Chiavari chairs, and copper buffet chafing setup for a 2-day wedding celebration near VIP Road, Vesu, Surat.',
                    'status' => 'active',
                    'moderation_status' => 'approved',
                    'contact_name' => $customers[0]->name,
                    'contact_phone' => $customers[0]->phone,
                    'contact_email' => $customers[0]->email,
                ]
            );

            if ($lead1->items()->count() === 0) {
                $item1 = LeadItem::create([
                    'lead_id' => $lead1->id,
                    'category_id' => $cat['furniture-decor'] ?? $cat->first(),
                    'subcategory_id' => $cat['wedding-mandaps-stages'] ?? null,
                    'item_name' => 'Rajwadi Floral Mandap Setup',
                    'quantity' => 1,
                    'unit' => 'setup',
                    'specifications' => 'Marigold & rose floral pillars with velvet seating',
                    'estimated_price' => 45000.00,
                ]);

                $item2 = LeadItem::create([
                    'lead_id' => $lead1->id,
                    'category_id' => $cat['furniture-decor'] ?? $cat->first(),
                    'subcategory_id' => $cat['banquet-chairs-sofas'] ?? null,
                    'item_name' => 'Gold Chiavari Banquet Chairs',
                    'quantity' => 500,
                    'unit' => 'chairs',
                    'specifications' => 'With ivory seat cushions',
                    'estimated_price' => 32500.00,
                ]);

                if (Schema::hasTable('vendor_quotes')) {
                    $quote = VendorQuote::updateOrCreate(
                        ['lead_id' => $lead1->id, 'vendor_id' => $vendors['rajwadi']->id],
                        [
                            'total_amount' => 72000.00,
                            'proposal' => 'Complete Vesu venue delivery, night-before installation, fresh marigold florals, and teardown included.',
                            'includes' => ['Setup & Installation', 'Fresh Marigold & Roses', 'Venue Teardown'],
                            'valid_until' => now()->addDays(10)->toDateString(),
                            'status' => 'pending',
                            'match_score' => 92,
                        ]
                    );

                    if ($quote->items()->count() === 0 && Schema::hasTable('vendor_quote_items')) {
                        VendorQuoteItem::create([
                            'quote_id' => $quote->id,
                            'lead_item_id' => $item1->id,
                            'item_description' => 'Royal Marigold Mandap + Floral Entry Arch',
                            'quantity' => 1,
                            'unit_price' => 44000.00,
                            'total_price' => 44000.00,
                        ]);
                        VendorQuoteItem::create([
                            'quote_id' => $quote->id,
                            'lead_item_id' => $item2->id,
                            'item_description' => 'Cushioned Banquet Chairs (Partner Stock)',
                            'quantity' => 500,
                            'unit_price' => 56.00,
                            'total_price' => 28000.00,
                        ]);
                    }
                }
            }

            $lead2 = Lead::updateOrCreate(
                [
                    'customer_id' => $customers[1]->id,
                    'title' => 'Sangeet Night DJ, LED Wall & Cold Pyro at Dumas Road, Surat',
                ],
                [
                    'lead_type' => 'event',
                    'event_type' => 'garba',
                    'event_date' => now()->addDays(18)->toDateString(),
                    'guest_count' => 350,
                    'location' => 'Dumas Road, Piplod, Surat',
                    'pincode' => '395007',
                    'budget_min' => 35000.00,
                    'budget_max' => 55000.00,
                    'description' => 'Need 16x10 P3 LED wall, JBL Line Array DJ sound, and 12 cold pyro shots for Sangeet & Garba night on Dumas Road, Surat.',
                    'status' => 'active',
                    'moderation_status' => 'approved',
                    'contact_name' => $customers[1]->name,
                    'contact_phone' => $customers[1]->phone,
                    'contact_email' => $customers[1]->email,
                ]
            );

            if ($lead2->items()->count() === 0) {
                LeadItem::create([
                    'lead_id' => $lead2->id,
                    'category_id' => $cat['event-services'] ?? $cat->first(),
                    'subcategory_id' => $cat['dj-sound-systems'] ?? null,
                    'item_name' => 'Line Array DJ Sound + Operator',
                    'quantity' => 1,
                    'unit' => 'system',
                    'specifications' => 'Outdoor lawn setup with cordless mics',
                    'estimated_price' => 16500.00,
                ]);
                LeadItem::create([
                    'lead_id' => $lead2->id,
                    'category_id' => $cat['electronics-cameras'] ?? $cat->first(),
                    'subcategory_id' => $cat['led-walls-projectors'] ?? null,
                    'item_name' => '16x10 Outdoor LED Screen Wall',
                    'quantity' => 1,
                    'unit' => 'unit',
                    'specifications' => 'With live dance graphics & stage truss',
                    'estimated_price' => 22000.00,
                ]);
            }
        }

        // 6. Seed Festival & Seasonal Campaigns + Multi-Tier Plan-Based Advertisement Banners
        if (Schema::hasTable('campaigns')) {
            Campaign::updateOrCreate(
                ['slug' => 'surat-grand-wedding-season-2026'],
                [
                    'name' => 'Surat Grand Wedding Season Sale',
                    'banner_image' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1200&h=450&fit=crop',
                    'type' => 'Seasonal',
                    'discount_type' => 'Percentage',
                    'discount_value' => 20.00,
                    'start_date' => now()->subDays(5)->toDateString(),
                    'end_date' => now()->addDays(45)->toDateString(),
                    'target_cities' => 'Surat',
                    'description' => 'Book Rajwadi mandaps, Chiavari seating, bridal couture, party plots, and DJ setups across Surat with code EVENT20.',
                    'status' => 'active',
                ]
            );

            Campaign::updateOrCreate(
                ['slug' => 'navratri-garba-sound-lighting-fest'],
                [
                    'name' => 'Navratri Garba & Sound Dhamaka',
                    'banner_image' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=1200&h=450&fit=crop',
                    'type' => 'Festival',
                    'discount_type' => 'Percentage',
                    'discount_value' => 25.00,
                    'start_date' => now()->subDays(2)->toDateString(),
                    'end_date' => now()->addDays(35)->toDateString(),
                    'target_cities' => 'Surat',
                    'description' => 'Special festival savings on JBL Line Array DJ sound, LED walls, cold pyro sparks, and ground lighting in Surat.',
                    'status' => 'active',
                ]
            );

            Campaign::updateOrCreate(
                ['slug' => 'diwali-luxury-villa-lighting-festival'],
                [
                    'name' => 'Diwali & Festive Lighting Offer',
                    'banner_image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1200&h=450&fit=crop',
                    'type' => 'Festival',
                    'discount_type' => 'Fixed Amount',
                    'discount_value' => 500.00,
                    'start_date' => now()->subDays(1)->toDateString(),
                    'end_date' => now()->addDays(50)->toDateString(),
                    'target_cities' => 'Surat',
                    'description' => 'Celebrate Diwali & housewarmings with flat discounts on villa stays, festive decor, and catering setups.',
                    'status' => 'active',
                ]
            );
        }

        if (Schema::hasTable('advertisements') && Schema::hasTable('advertisement_packages')) {
            $heroPkg = AdvertisementPackage::where('slug', 'homepage-banner')->first() ?? AdvertisementPackage::first();
            $catPkg = AdvertisementPackage::where('slug', 'category-banner')->first() ?? $heroPkg;
            $vendorPkg = AdvertisementPackage::where('slug', 'featured-vendor')->first() ?? $heroPkg;
            $prodPkg = AdvertisementPackage::where('slug', 'featured-product')->first() ?? $heroPkg;

            if ($heroPkg) {
                Advertisement::updateOrCreate(
                    ['title' => 'Beats & Lights AV — Concert LED Walls & Wedding DJ Packages'],
                    [
                        'vendor_id' => $vendors['beats_lights']->id, // Premium Plan -> Highest priority
                        'ad_package_id' => $heroPkg->id,
                        'type' => 'Homepage Banner',
                        'target_category_id' => $cat['event-services'] ?? null,
                        'target_product_id' => $dj?->id,
                        'start_date' => now()->subDays(2)->toDateString(),
                        'end_date' => now()->addDays(30)->toDateString(),
                        'amount' => $heroPkg->price,
                        'discount_amount' => 0,
                        'gst_amount' => round((float) $heroPkg->price * 0.18, 2),
                        'total_amount' => round((float) $heroPkg->price * 1.18, 2),
                        'payment_status' => 'paid',
                        'status' => 'active',
                        'image_url' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=1200&h=450&fit=crop',
                        'views' => 2640,
                        'clicks' => 342,
                    ]
                );

                Advertisement::updateOrCreate(
                    ['title' => 'Vesu & Dumas Road Luxury Flats, Pool Villas & Party Plots'],
                    [
                        'vendor_id' => $vendors['royal_properties']->id, // Premium Plan
                        'ad_package_id' => $catPkg?->id ?? $heroPkg->id,
                        'type' => 'Category Banner',
                        'target_category_id' => $cat['property-rent'] ?? null,
                        'target_product_id' => $productsBySlug['3bhk-furnished-apartment-vesu-surat']?->id,
                        'start_date' => now()->subDays(1)->toDateString(),
                        'end_date' => now()->addDays(30)->toDateString(),
                        'amount' => $catPkg?->price ?? $heroPkg->price,
                        'discount_amount' => 0,
                        'gst_amount' => round((float) ($catPkg?->price ?? $heroPkg->price) * 0.18, 2),
                        'total_amount' => round((float) ($catPkg?->price ?? $heroPkg->price) * 1.18, 2),
                        'payment_status' => 'paid',
                        'status' => 'active',
                        'image_url' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200&h=450&fit=crop',
                        'views' => 1950,
                        'clicks' => 240,
                    ]
                );

                Advertisement::updateOrCreate(
                    ['title' => 'Surat Wedding Season Special — Mandaps, Decor & Baraat Cars'],
                    [
                        'vendor_id' => $vendors['rajwadi']->id, // Pro Plan
                        'ad_package_id' => $vendorPkg?->id ?? $heroPkg->id,
                        'type' => 'Featured Vendor',
                        'target_category_id' => $cat['furniture-decor'] ?? null,
                        'target_product_id' => $mandap?->id,
                        'start_date' => now()->subDays(2)->toDateString(),
                        'end_date' => now()->addDays(30)->toDateString(),
                        'amount' => $vendorPkg?->price ?? $heroPkg->price,
                        'discount_amount' => 0,
                        'gst_amount' => round((float) ($vendorPkg?->price ?? $heroPkg->price) * 0.18, 2),
                        'total_amount' => round((float) ($vendorPkg?->price ?? $heroPkg->price) * 1.18, 2),
                        'payment_status' => 'paid',
                        'status' => 'active',
                        'image_url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=1200&h=450&fit=crop',
                        'views' => 1840,
                        'clicks' => 215,
                    ]
                );

                Advertisement::updateOrCreate(
                    ['title' => 'LensCraft Sony A7 IV + 4K Wedding Drone Packages in Piplod'],
                    [
                        'vendor_id' => $vendors['lenscraft']->id, // Pro Plan
                        'ad_package_id' => $prodPkg?->id ?? $heroPkg->id,
                        'type' => 'Featured Product',
                        'target_category_id' => $cat['electronics-cameras'] ?? null,
                        'target_product_id' => $camera?->id,
                        'start_date' => now()->subDays(1)->toDateString(),
                        'end_date' => now()->addDays(20)->toDateString(),
                        'amount' => $prodPkg?->price ?? $heroPkg->price,
                        'discount_amount' => 0,
                        'gst_amount' => round((float) ($prodPkg?->price ?? $heroPkg->price) * 0.18, 2),
                        'total_amount' => round((float) ($prodPkg?->price ?? $heroPkg->price) * 1.18, 2),
                        'payment_status' => 'paid',
                        'status' => 'active',
                        'image_url' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1200&h=450&fit=crop',
                        'views' => 1210,
                        'clicks' => 164,
                    ]
                );
            }
        }

        StorefrontCacheService::flush();
        $this->command->info('✅ Full Surat Wedding, Property Rent, Festival Campaigns & Plan-Based Ads seeded!');
    }
}
