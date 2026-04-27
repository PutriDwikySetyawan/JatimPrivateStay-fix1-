<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Property;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReviewFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_review_completed_booking_after_checkout(): void
    {
        Carbon::setTestNow('2026-04-24 10:00:00');

        $customer = $this->createUser('customer@example.com', 'customer');
        $property = $this->createProperty();
        $booking = Booking::create([
            'user_id' => $customer->id,
            'property_id' => $property->id,
            'check_in' => '2026-04-20',
            'check_out' => '2026-04-23',
            'subtotal' => 500000,
            'total_price' => 550000,
            'total_payment' => 550000,
            'service_fee' => 50000,
            'owner_income' => 500000,
            'payment_method' => 'bank_bca',
            'status' => Booking::STATUS_COMPLETED,
        ]);

        $response = $this->actingAs($customer)->post(route('review.store'), [
            'booking_id' => $booking->id,
            'rating' => 5,
            'comment' => 'Tempatnya bersih dan nyaman.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'booking_id' => $booking->id,
            'property_id' => $property->id,
            'user_id' => $customer->id,
            'rating' => 5,
        ]);

        $property->refresh();
        $this->assertSame(1, $property->rating_count);
        $this->assertEquals(5.0, (float) $property->rating_avg);

        Carbon::setTestNow();
    }

    public function test_customer_cannot_submit_double_review_for_same_booking(): void
    {
        Carbon::setTestNow('2026-04-24 10:00:00');

        $customer = $this->createUser('customer2@example.com', 'customer');
        $property = $this->createProperty();
        $booking = Booking::create([
            'user_id' => $customer->id,
            'property_id' => $property->id,
            'check_in' => '2026-04-20',
            'check_out' => '2026-04-23',
            'subtotal' => 500000,
            'total_price' => 550000,
            'total_payment' => 550000,
            'service_fee' => 50000,
            'owner_income' => 500000,
            'payment_method' => 'bank_bca',
            'status' => Booking::STATUS_COMPLETED,
        ]);

        Review::create([
            'user_id' => $customer->id,
            'property_id' => $property->id,
            'booking_id' => $booking->id,
            'rating' => 4,
            'comment' => 'Sudah pernah direview.',
        ]);

        $response = $this->from(route('customer.booking.history'))
            ->actingAs($customer)
            ->post(route('review.store'), [
                'booking_id' => $booking->id,
                'rating' => 5,
                'comment' => 'Mencoba review lagi.',
            ]);

        $response->assertRedirect(route('customer.booking.history'));
        $response->assertSessionHasErrors('review');
        $this->assertSame(1, Review::count());

        Carbon::setTestNow();
    }

    public function test_customer_cannot_review_booking_that_is_not_completed(): void
    {
        Carbon::setTestNow('2026-04-24 10:00:00');

        $customer = $this->createUser('customer3@example.com', 'customer');
        $property = $this->createProperty();
        $booking = Booking::create([
            'user_id' => $customer->id,
            'property_id' => $property->id,
            'check_in' => '2026-04-25',
            'check_out' => '2026-04-26',
            'subtotal' => 500000,
            'total_price' => 550000,
            'total_payment' => 550000,
            'service_fee' => 50000,
            'owner_income' => 500000,
            'payment_method' => 'bank_bca',
            'status' => Booking::STATUS_APPROVED,
        ]);

        $response = $this->actingAs($customer)->post(route('review.store'), [
            'booking_id' => $booking->id,
            'rating' => 3,
            'comment' => 'Belum selesai.',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('reviews', 0);

        Carbon::setTestNow();
    }

    private function createUser(string $email, string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => 'approved',
        ]);
    }

    private function createProperty(): Property
    {
        $owner = $this->createUser(fake()->unique()->safeEmail(), 'owner');

        return Property::create([
            'owner_id' => $owner->id,
            'name' => 'Villa Test',
            'description' => 'Properti untuk pengujian review.',
            'property_type' => 'villa',
            'address' => 'Jl. Mawar No. 1',
            'city' => 'Malang',
            'province' => 'Jawa Timur',
            'postal_code' => '65111',
            'maps_link' => 'https://maps.google.com/?q=-7.9666,112.6326',
            'price_per_night' => 500000,
            'guest_capacity' => 4,
            'room_count' => 2,
            'bed_count' => 2,
            'bath_count' => 1,
            'facilities' => ['Wifi'],
            'rules' => 'Tidak merokok',
            'status' => 'approved',
        ]);
    }
}
