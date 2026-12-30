<?php

namespace Tests\Feature\Customer;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Lead;
use App\Models\LeadItem;
use App\Models\Product;
use App\Models\VendorQuote;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_event_calendar(): void
    {
        $this->get(route('customer.calendar.index'))
            ->assertRedirect(route('login'));
    }

    public function test_calendar_shows_lead_lifecycle_quotes_booking_checkmark_and_suggested_missing_items(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();

        $furnitureCat = Category::factory()->create([
            'name' => 'Furniture & Decor',
            'slug' => 'furniture-decor',
            'is_active' => true,
        ]);

        $cameraCat = Category::factory()->create([
            'name' => 'Cameras & Drones',
            'slug' => 'cameras-drones',
            'is_active' => true,
        ]);

        $droneProduct = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cameraCat->id,
            'name' => 'Wedding Cinema Drone Kit',
            'slug' => 'wedding-cinema-drone-kit',
            'status' => 'active',
        ]);

        $chairsProduct = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $furnitureCat->id,
            'name' => 'Royal Chiavari Chairs',
            'slug' => 'royal-chiavari-chairs',
            'status' => 'active',
        ]);

        $eventDate = Carbon::now()->addDays(20)->startOfDay();

        // 1. Lead submitted -> appears on calendar with pending stage + suggested missing items
        $lead = Lead::factory()->create([
            'customer_id' => $customer->id,
            'title' => 'Surat Royal Wedding',
            'lead_type' => 'event',
            'event_type' => 'wedding',
            'event_date' => $eventDate->toDateString(),
            'location' => 'Surat',
            'moderation_status' => 'pending',
            'status' => 'pending',
        ]);

        LeadItem::factory()->create([
            'lead_id' => $lead->id,
            'category_id' => $furnitureCat->id,
            'item_name' => 'Banquet Chairs & Sofa',
            'quantity' => 150,
        ]);

        $monthParam = $eventDate->format('Y-m');

        $this->actingAs($customer)
            ->get(route('customer.calendar.index', ['month' => $monthParam]))
            ->assertStatus(200)
            ->assertSee('My Event Calendar')
            ->assertSee('Surat Royal Wedding')
            ->assertSee('Lead Submitted (Pending Verification)')
            ->assertSee('Suggested Missing Items')
            ->assertSee('Photography & Drones')
            ->assertSee($droneProduct->name);

        // 2. Vendor submits a quote -> calendar status updates to "1 Quote Received"
        $lead->update(['moderation_status' => 'approved', 'status' => 'active']);
        $quote = VendorQuote::factory()->create([
            'lead_id' => $lead->id,
            'vendor_id' => $vendor->id,
            'status' => 'pending',
            'total_amount' => 18500,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.calendar.index', ['month' => $monthParam]))
            ->assertStatus(200)
            ->assertSee('1 Quote Received')
            ->assertSee('2. Quotes (1)')
            ->assertSee('Open Quotes');

        // 3. Matching Booking confirmed -> calendar shows checkmark + Bookings Confirmed
        Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $chairsProduct->id,
            'start_date' => $eventDate->toDateString(),
            'end_date' => $eventDate->copy()->addDay()->toDateString(),
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        // Also accept the quote
        $quote->update(['status' => 'accepted']);
        $lead->update(['status' => 'closed']);

        $this->actingAs($customer)
            ->get(route('customer.calendar.index', ['month' => $monthParam]))
            ->assertStatus(200)
            ->assertSee('Bookings Confirmed')
            ->assertSee('✓')
            ->assertSee($chairsProduct->name);
    }

    public function test_standalone_bookings_and_navigation_switchers_show_on_calendar(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $category = Category::factory()->create(['is_active' => true]);

        $saree = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Patola Silk Saree',
            'status' => 'active',
        ]);

        $bookingDate = Carbon::now()->addDays(10)->startOfDay();
        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $saree->id,
            'booking_number' => 'BK-CALTEST',
            'start_date' => $bookingDate->toDateString(),
            'end_date' => $bookingDate->copy()->addDays(2)->toDateString(),
            'status' => 'confirmed',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.calendar.index', ['month' => $bookingDate->format('Y-m')]))
            ->assertStatus(200)
            ->assertSee('Patola Silk Saree')
            ->assertSee($booking->booking_number)
            ->assertSee('Booking Confirmed')
            ->assertSee('✓');

        // Verify List View / Calendar View switchers exist on Leads & Dashboard pages
        $this->actingAs($customer)
            ->get(route('customer.leads.index'))
            ->assertStatus(200)
            ->assertSee('Calendar View')
            ->assertSee(route('customer.calendar.index'));

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertStatus(200)
            ->assertSee('Event Calendar View');
    }

    public function test_customer_can_open_and_submit_requirement_modal_directly_from_calendar(): void
    {
        $customer = $this->createCustomer();
        $cat = Category::factory()->create(['is_active' => true]);
        $targetDate = Carbon::now()->addDays(25)->startOfDay();
        $targetMonth = $targetDate->format('Y-m');

        // Calendar renders direct modal form triggers and the shared quickPostModal
        $this->actingAs($customer)
            ->get(route('customer.calendar.index', ['month' => $targetMonth]))
            ->assertStatus(200)
            ->assertSee('openQuickPostModal')
            ->assertSee('quickPostForm')
            ->assertSee('+ Add event');

        // Wrong math answer returns 422 JSON cleanly (not an HTML redirect)
        $this->actingAs($customer)
            ->withSession(['math_num1' => 4, 'math_num2' => 5])
            ->postJson(route('customer.leads.store'), [
                'title' => 'Mehendi Decor Requirement',
                'lead_type' => 'event',
                'event_type' => 'wedding',
                'event_date' => $targetDate->toDateString(),
                'location' => 'Surat, Gujarat',
                'description' => 'Need yellow floral backdrop and gadda seating for 80 guests.',
                'contact_name' => 'Kiran Shah',
                'contact_phone' => '9876543210',
                'math_answer' => 99,
                'items' => [
                    [
                        'category_id' => $cat->id,
                        'item_name' => 'Mehendi Decor',
                        'quantity' => 1,
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        // Valid submission returns JSON redirecting back to the clicked event's calendar month
        $this->actingAs($customer)
            ->withSession(['math_num1' => 4, 'math_num2' => 5])
            ->postJson(route('customer.leads.store'), [
                'title' => 'Mehendi Decor Requirement',
                'lead_type' => 'event',
                'event_type' => 'wedding',
                'event_date' => $targetDate->toDateString(),
                'location' => 'Surat, Gujarat',
                'description' => 'Need yellow floral backdrop and gadda seating for 80 guests.',
                'contact_name' => 'Kiran Shah',
                'contact_phone' => '9876543210',
                'math_answer' => 9,
                'items' => [
                    [
                        'category_id' => $cat->id,
                        'item_name' => 'Mehendi Decor',
                        'quantity' => 1,
                    ],
                ],
            ])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'redirect_url' => route('customer.calendar.index', ['month' => $targetMonth]),
            ]);

        $this->actingAs($customer)
            ->get(route('customer.calendar.index', ['month' => $targetMonth]))
            ->assertStatus(200)
            ->assertSee('Mehendi Decor Requirement');
    }
}
