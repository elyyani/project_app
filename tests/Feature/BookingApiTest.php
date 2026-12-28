<?php

namespace Tests\Feature;

use Database\Seeders\CourtSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CourtSeeder::class);
    }

    public function test_web_views_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('FutsalHub Arena');
        $this->get('/login')->assertOk()->assertSee('Masuk atau Daftar Akun');
        $this->get('/profil')->assertOk()->assertSee('Riwayat Booking Saya');
        $this->get('/tiket')->assertOk()->assertSee('E-Tiket Digital');
    }

    public function test_public_courts_and_schedule_endpoints(): void
    {
        $this->getJson('/api/courts')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data');

        $today = date('Y-m-d');
        $this->getJson("/api/schedule?court_id=1&date={$today}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(16, 'data.slots');

        $this->getJson("/api/days-summary?court_id=1&dates={$today}")
            ->assertOk()
            ->assertJsonPath("data.{$today}.available", 16);
    }

    public function test_protected_endpoints_require_authentication(): void
    {
        $this->postJson('/api/locks/acquire', [])->assertUnauthorized();
        $this->postJson('/api/bookings/confirm', [])->assertUnauthorized();
        $this->getJson('/api/my-bookings')->assertUnauthorized();
    }

    public function test_full_customer_auth_lock_race_condition_and_settlement_flow(): void
    {
        // 1. Register customer A
        $regA = $this->postJson('/api/auth/register', [
            'name' => 'Ferry Spartan',
            'phone_number' => '6281234567890',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertCreated()
          ->assertJsonPath('success', true)
          ->assertJsonPath('customer.phone_number', '081234567890');

        $tokenA = $regA->json('token');

        // 2. Register customer B
        $regB = $this->postJson('/api/auth/register', [
            'name' => 'Budi Lawan',
            'phone_number' => '081987654321',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertCreated();

        $tokenB = $regB->json('token');

        $today = date('Y-m-d');

        // 3. Customer A locks slot 18:00
        $this->withToken($tokenA)->postJson('/api/locks/acquire', [
            'court_id' => 1,
            'date' => $today,
            'hour' => 18,
            'token' => 'usr_a',
        ])->assertOk()
          ->assertJsonPath('success', true)
          ->assertJsonPath('lock.totalPrice', 160000)
          ->assertJsonPath('lock.payAmount', 160000);

        // 4. Customer B attempts same slot -> 409 Race Condition
        $this->withToken($tokenB)->postJson('/api/locks/acquire', [
            'court_id' => 1,
            'date' => $today,
            'hour' => 18,
            'token' => 'usr_b',
        ])->assertStatus(409)
          ->assertJsonPath('success', false);

        // 5. Customer A confirms full payment
        $confirm = $this->withToken($tokenA)->postJson('/api/bookings/confirm', [
            'court_id' => 1,
            'date' => $today,
            'hour' => 18,
            'customer_name' => 'Ferry Spartan',
            'phone_number' => '081234567890',
            'token' => 'usr_a',
            'payment_method' => 'QRIS',
        ])->assertOk()
          ->assertJsonPath('success', true)
          ->assertJsonPath('data.status', 'SETTLED')
          ->assertJsonPath('data.paidAmount', 160000);

        $bookingCode = $confirm->json('data.bookingCode');

        // 6. Ticket & My Bookings verification
        $this->getJson("/api/tickets/{$bookingCode}")
            ->assertOk()
            ->assertJsonPath('data.booking_code', $bookingCode)
            ->assertJsonPath('data.status', 'SETTLED')
            ->assertJsonPath('data.payment_method', 'QRIS');

        $this->withToken($tokenA)->getJson('/api/my-bookings')
            ->assertOk()
            ->assertJsonCount(1, 'bookings')
            ->assertJsonPath('bookings.0.booking_code', $bookingCode);

        // 7. Login verification
        $this->postJson('/api/auth/login', [
            'phone_number' => '081234567890',
            'password' => 'secret123',
        ])->assertOk()
          ->assertJsonPath('success', true);
    }
}
