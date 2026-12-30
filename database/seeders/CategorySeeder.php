<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Services\StorefrontCacheService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Furniture & Decor',
                'slug' => 'furniture-decor',
                'icon' => null,
                'image' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=600&h=600&fit=crop',
                'description' => 'Royal wedding mandaps, banquet chairs, maharaja sofas, tables, and floral stage decor.',
                'children' => [
                    ['name' => 'Wedding Mandaps & Stages', 'slug' => 'wedding-mandaps-stages', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&h=600&fit=crop', 'description' => 'Designer mandaps, backdrop trusses, and floral stage setups.'],
                    ['name' => 'Banquet Chairs & Sofas', 'slug' => 'banquet-chairs-sofas', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=600&h=600&fit=crop', 'description' => 'Chiavari gold chairs, cushioned banquet chairs, and VIP bride-groom sofas.'],
                    ['name' => 'Dining Tables & Linens', 'slug' => 'dining-tables-linens', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=600&h=600&fit=crop', 'description' => 'Round banquet tables, cocktail high tables, and satin drapes.'],
                    ['name' => 'Entrance Gates & Arches', 'slug' => 'entrance-gates-arches', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=600&h=600&fit=crop', 'description' => 'Rajwadi entry gates, floral walkways, and welcome selfie booths.'],
                ],
            ],
            [
                'name' => 'Electronics & Cameras',
                'slug' => 'electronics-cameras',
                'icon' => null,
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=600&h=600&fit=crop',
                'description' => 'Professional DSLRs, cinema cameras, wedding drones, gimbals, and P3 LED walls.',
                'children' => [
                    ['name' => 'DSLR & Mirrorless Cameras', 'slug' => 'dslr-mirrorless-cameras', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=600&h=600&fit=crop', 'description' => 'Sony, Canon, and Nikon full-frame wedding photo/video kits.'],
                    ['name' => 'Wedding Drones & Gimbals', 'slug' => 'wedding-drones-gimbals', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=600&h=600&fit=crop', 'description' => '4K aerial drones, DJI Ronin stabilizers, and crane jibs.'],
                    ['name' => 'LED Walls & Projectors', 'slug' => 'led-walls-projectors', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&h=600&fit=crop', 'description' => 'Indoor/outdoor P3 LED video walls and HD event projectors.'],
                ],
            ],
            [
                'name' => 'Event Services',
                'slug' => 'event-services',
                'icon' => null,
                'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600&h=600&fit=crop',
                'description' => 'DJ sound systems, wedding lighting, pandals, mist coolers, and live baraat entertainment.',
                'children' => [
                    ['name' => 'DJ & Sound Systems', 'slug' => 'dj-sound-systems', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600&h=600&fit=crop', 'description' => 'Line array speakers, bass subwoofers, wireless mics, and DJ consoles.'],
                    ['name' => 'Wedding Lighting & Effects', 'slug' => 'wedding-lighting-effects', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=600&h=600&fit=crop', 'description' => 'Warm fairy lights, moving head sharpy beams, cold pyros, and fog machines.'],
                    ['name' => 'Tent, Pandal & Cooling', 'slug' => 'tent-pandal-cooling', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600&h=600&fit=crop', 'description' => 'Waterproof German hangers, AC shamianas, and jumbo mist air coolers.'],
                ],
            ],
            [
                'name' => 'Fashion & Attire',
                'slug' => 'fashion-attire',
                'icon' => null,
                'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=600&h=600&fit=crop',
                'description' => 'Ladies designer sarees, festive kurtis, bridal lehengas, polki & kundan jewellery sets for Rent & Buy.',
                'children' => [
                    ['name' => 'Designer Sarees & Patola', 'slug' => 'designer-sarees', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1583391733956-6c78276477e2?w=600&h=600&fit=crop', 'description' => 'Banarasi silk, Surat zari patola, bandhani, and organza sarees for weddings & baby showers.'],
                    ['name' => 'Festive Kurtis & Anarkali Sets', 'slug' => 'kurtis-anarkali-sets', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&h=600&fit=crop', 'description' => 'Chikankari, mirror-work Garba kurtis, pastel co-ord sets, and floor-length Anarkali gowns.'],
                    ['name' => 'Bridal & Artificial Jewellery', 'slug' => 'bridal-jewellery-sets', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=600&h=600&fit=crop', 'description' => 'Polki, kundan, AD diamond, and oxidized navratri jewellery sets for Rent & Buy.'],
                    ['name' => 'Bridal Lehengas & Chaniya Choli', 'slug' => 'bridal-lehengas', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=600&h=600&fit=crop', 'description' => 'Heavy zardozi, pastel floral, and velvet wedding lehengas.'],
                    ['name' => 'Groom Sherwanis & Safas', 'slug' => 'groom-sherwanis-safas', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=600&h=600&fit=crop', 'description' => 'Royal ivory sherwanis, Bandhgala suits, and designer pagdis.'],
                ],
            ],
            [
                'name' => 'Program & Event Combos',
                'slug' => 'program-event-combos',
                'icon' => null,
                'image' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600&h=600&fit=crop',
                'description' => 'All-in-one curated rental combos for College Cultural Fests, Baby Showers, and Bridal Ceremonies.',
                'children' => [
                    ['name' => 'College Program & Youth Fest Combos', 'slug' => 'college-program-combos', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=600&h=600&fit=crop', 'description' => 'Stage truss, JBL DJ, LED wall, wireless mics, and selfie booth combo packs for campuses.'],
                    ['name' => 'Baby Shower & Naming Combos', 'slug' => 'baby-shower-combos', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&h=600&fit=crop', 'description' => 'Pastel floral jhula swing, Oh Baby neon arch, seating, and maternity saree combo.'],
                ],
            ],
            [
                'name' => 'Vehicles & Transport',
                'slug' => 'vehicles-transport',
                'icon' => null,
                'image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=600&h=600&fit=crop',
                'description' => 'Vintage baraat cars, luxury sedans, decorated ghodi-baggi, and guest coaches.',
                'children' => [
                    ['name' => 'Vintage Baraat Cars', 'slug' => 'vintage-baraat-cars', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?w=600&h=600&fit=crop', 'description' => 'Classic open-top vintage cars for royal dulha & vidaai entries.'],
                    ['name' => 'Luxury Wedding Cars', 'slug' => 'luxury-wedding-cars', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=600&h=600&fit=crop', 'description' => 'Chauffeur-driven BMW, Mercedes, and Audi bridal cars.'],
                    ['name' => 'Ghodi, Baggi & Guest Buses', 'slug' => 'ghodi-baggi-guest-buses', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=600&h=600&fit=crop', 'description' => 'Decorated Victorian buggies and AC Tempo Travellers for guests.'],
                ],
            ],
            [
                'name' => 'Catering & Hospitality',
                'slug' => 'catering-hospitality',
                'icon' => null,
                'image' => 'https://images.unsplash.com/photo-1555244162-803834f70033?w=600&h=600&fit=crop',
                'description' => 'Royal copper chafing dishes, live chaat counters, and premium banquet crockery.',
                'children' => [
                    ['name' => 'Chafing Dishes & Buffet Setup', 'slug' => 'chafing-dishes-buffet', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&h=600&fit=crop', 'description' => 'Hammered brass and copper buffet warmers with serving ladles.'],
                    ['name' => 'Live Food Stall Counters', 'slug' => 'live-food-stall-counters', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&h=600&fit=crop', 'description' => 'Themed wooden and illuminated food carts for weddings and sangeet.'],
                    ['name' => 'Dinnerware & Glassware Sets', 'slug' => 'dinnerware-glassware-sets', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&h=600&fit=crop', 'description' => 'Bone china dinner sets, mocktail glasses, and gold cutlery.'],
                ],
            ],
            [
                'name' => 'Property & Real Estate Rentals',
                'slug' => 'property-rent',
                'icon' => null,
                'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&h=600&fit=crop',
                'description' => 'Verified flats, luxury villas, wedding party plots, banquet halls, and commercial spaces for rent.',
                'children' => [
                    ['name' => 'Flats & Apartments for Rent', 'slug' => 'flats-apartments-rent', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&h=600&fit=crop', 'description' => 'Furnished & semi-furnished 2BHK, 3BHK, and 4BHK apartments on monthly rent.'],
                    ['name' => 'Villas & Farmhouses', 'slug' => 'villas-farmhouses-rent', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1613977257363-707ba9348227?w=600&h=600&fit=crop', 'description' => 'Private weekend villas, pool farmhouses, and wedding family stay bungalows.'],
                    ['name' => 'Wedding Venues & Party Plots', 'slug' => 'wedding-venues-party-plots', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600&h=600&fit=crop', 'description' => 'AC banquet halls, open wedding lawns, and reception party plots in prime localities.'],
                    ['name' => 'Commercial Shops & Warehouses', 'slug' => 'commercial-shops-warehouses', 'icon' => null, 'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&h=600&fit=crop', 'description' => 'Showrooms, boutique studios, co-working floors, and event storage godowns.'],
                ],
            ],
        ];

        foreach ($categories as $catData) {
            $children = $catData['children'] ?? [];
            unset($catData['children']);

            $parent = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                array_merge($catData, ['is_active' => true, 'parent_id' => null])
            );

            foreach ($children as $childData) {
                Category::updateOrCreate(
                    ['slug' => $childData['slug']],
                    array_merge($childData, ['is_active' => true, 'parent_id' => $parent->id])
                );
            }
        }

        StorefrontCacheService::flush();
        $this->command->info('✅ Admin Categories & Subcategories seeded!');
    }
}
