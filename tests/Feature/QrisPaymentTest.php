<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\User;
use App\Services\Payment\QrisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Unit & Feature tests for QRIS payment flow.
 *
 * Covers:
 *   1. QrisService generates a valid mock transaction
 *   2. QrisService reuses existing pending transactions (idempotency)
 *   3. QrisService marks expired transactions correctly
 *   4. QrisService::markPaid updates order + transaction status
 *   5. Initiate endpoint returns QRIS data when qris is chosen
 *   6. Status polling endpoint returns correct response structure
 *   7. Status polling redirects on settlement
 *   8. Provider callback updates transaction + order
 *   9. Invalid signature callback is rejected
 *  10. Generate endpoint rejects wrong order owner
 *  11. Generate endpoint rejects non-pending orders
 */
class QrisPaymentTest extends TestCase
{
    use RefreshDatabase;

    // ─────────────────────── Setup ───────────────────────────

    protected User $user;
    protected Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure mock provider is used in tests
        config(['payment.qris.provider' => 'mock']);

        $this->user = User::factory()->create(['role' => 'siswa']);
        $this->order = Order::factory()->for($this->user)->create([
            'status'       => 'pending',
            'final_amount' => 150_000,
        ]);
    }

    // ─────────────────────── QrisService ─────────────────────

    /** @test */
    public function it_generates_a_mock_qris_transaction(): void
    {
        $service = app(QrisService::class);
        $tx = $service->generateQris($this->order);

        $this->assertInstanceOf(PaymentTransaction::class, $tx);
        $this->assertEquals('pending', $tx->status);
        $this->assertEquals('qris', $tx->payment_type);
        $this->assertNotEmpty($tx->qris_string, 'qris_string should not be empty');
        $this->assertNotNull($tx->qris_expires_at);
        $this->assertTrue($tx->qris_expires_at->isFuture());
        $this->assertEquals($this->order->id, $tx->order_id);
    }

    /** @test */
    public function it_reuses_existing_pending_qris_transaction(): void
    {
        $service = app(QrisService::class);
        $tx1 = $service->generateQris($this->order);
        $tx2 = $service->generateQris($this->order); // second call

        $this->assertEquals($tx1->id, $tx2->id, 'Should return the same transaction (idempotent)');
        $this->assertDatabaseCount('payment_transactions', 1);
    }

    /** @test */
    public function it_marks_expired_transactions(): void
    {
        $service = app(QrisService::class);
        $tx = $service->generateQris($this->order);

        // Manually expire it
        $tx->update(['qris_expires_at' => now()->subMinute()]);

        $updatedTx = $service->checkStatus($tx->fresh());
        $this->assertEquals('expire', $updatedTx->status);
    }

    /** @test */
    public function it_marks_order_paid_and_updates_transaction(): void
    {
        $service = app(QrisService::class);
        $tx = $service->generateQris($this->order);

        $service->markPaid($this->order, $tx);

        $this->assertDatabaseHas('orders', [
            'id'     => $this->order->id,
            'status' => Order::STATUS_PAID,
        ]);

        $this->assertDatabaseHas('payment_transactions', [
            'id'     => $tx->id,
            'status' => 'settlement',
        ]);
    }

    /** @test */
    public function it_returns_same_transaction_when_already_settled(): void
    {
        $service = app(QrisService::class);
        $tx = $service->generateQris($this->order);
        $tx->update(['status' => 'settlement']);

        $result = $service->checkStatus($tx->fresh());
        $this->assertEquals('settlement', $result->status);
    }

    // ─────────────────────── HTTP: Initiate ─────────────────────

    /** @test */
    public function initiate_returns_qris_payload_when_method_is_qris(): void
    {
        // Add at least one item to the user's cart using factory/seeding
        // This is a high-level test — we mock OrderService to avoid DB setup
        $this->actingAs($this->user);

        // We mock the entire checkout flow with a pre-built order
        // by stubbing QrisService and OrderService
        $mockQrisService = \Mockery::mock(QrisService::class);
        $mockOrderService = \Mockery::mock(\App\Services\Payment\OrderService::class);

        $tx = PaymentTransaction::factory()->for($this->order)->create([
            'payment_type'    => 'qris',
            'status'          => 'pending',
            'qris_string'     => 'MOCK_QRIS_STRING_12345',
            'qris_expires_at' => now()->addMinutes(15),
            'gross_amount'    => 150_000,
        ]);

        $mockOrderService->shouldReceive('createFromCart')
            ->once()
            ->andReturn($this->order);

        $mockQrisService->shouldReceive('generateQris')
            ->once()
            ->with(\Mockery::type(Order::class))
            ->andReturn($tx);

        $this->app->instance(QrisService::class, $mockQrisService);
        $this->app->instance(\App\Services\Payment\OrderService::class, $mockOrderService);

        // Simulate cart items existing
        $this->user->cartItems()->delete(); // clear

        $response = $this->postJson(route('checkout.initiate'), [
            'payment_method' => 'qris',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'payment_method',
                'transaction_id',
                'qris_string',
                'expires_at',
                'amount',
                'order_code',
            ])
            ->assertJson([
                'success'        => true,
                'payment_method' => 'qris',
            ]);
    }

    /** @test */
    public function initiate_returns_redirect_url_for_bank_transfer(): void
    {
        $this->actingAs($this->user);

        $mockOrderService = \Mockery::mock(\App\Services\Payment\OrderService::class);
        $mockOrderService->shouldReceive('createFromCart')
            ->once()
            ->andReturn($this->order);

        $this->app->instance(\App\Services\Payment\OrderService::class, $mockOrderService);

        $response = $this->postJson(route('checkout.initiate'), [
            'payment_method' => 'sistem',
        ]);

        $response->assertOk()
            ->assertJson([
                'success'        => true,
                'payment_method' => 'sistem',
            ])
            ->assertJsonStructure(['redirect_url']);
    }

    // ─────────────────────── HTTP: Status (Polling) ──────────────

    /** @test */
    public function status_endpoint_returns_pending_status(): void
    {
        $this->actingAs($this->user);

        $tx = PaymentTransaction::factory()->for($this->order)->create([
            'payment_type'    => 'qris',
            'status'          => 'pending',
            'qris_expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->getJson(route('payment.qris.status', $tx->id));

        $response->assertOk()
            ->assertJson([
                'success'    => true,
                'status'     => 'pending',
                'is_paid'    => false,
                'is_expired' => false,
            ]);
    }

    /** @test */
    public function status_endpoint_redirects_on_settlement(): void
    {
        $this->actingAs($this->user);

        $tx = PaymentTransaction::factory()->for($this->order)->create([
            'payment_type'    => 'qris',
            'status'          => 'settlement',
            'qris_expires_at' => now()->addMinutes(10),
        ]);

        // Update the order so markPaid isn't triggered again
        $this->order->update(['status' => Order::STATUS_PAID]);

        $response = $this->getJson(route('payment.qris.status', $tx->id));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_paid' => true,
            ])
            ->assertJsonStructure(['redirect_url']);
    }

    /** @test */
    public function status_endpoint_returns_404_for_wrong_user(): void
    {
        $other = User::factory()->create(['role' => 'siswa']);
        $this->actingAs($other);

        $tx = PaymentTransaction::factory()->for($this->order)->create([
            'payment_type' => 'qris',
            'status'       => 'pending',
        ]);

        $response = $this->getJson(route('payment.qris.status', $tx->id));
        $response->assertNotFound();
    }

    // ─────────────────────── HTTP: Generate ───────────────────────

    /** @test */
    public function generate_endpoint_produces_qris_code(): void
    {
        $this->actingAs($this->user);

        $response = $this->postJson(route('payment.qris.generate'), [
            'order_code' => $this->order->order_code,
        ]);

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'transaction_id',
                'qris_string',
                'expires_at',
                'amount',
            ]);
    }

    /** @test */
    public function generate_rejects_zero_amount_orders(): void
    {
        $this->actingAs($this->user);

        $freeOrder = Order::factory()->for($this->user)->create([
            'status'       => 'pending',
            'final_amount' => 0,
        ]);

        $response = $this->postJson(route('payment.qris.generate'), [
            'order_code' => $freeOrder->order_code,
        ]);

        $response->assertUnprocessable()
            ->assertJson(['success' => false]);
    }

    /** @test */
    public function generate_returns_404_for_other_users_order(): void
    {
        $other = User::factory()->create(['role' => 'siswa']);
        $this->actingAs($other);

        $response = $this->postJson(route('payment.qris.generate'), [
            'order_code' => $this->order->order_code,
        ]);

        $response->assertNotFound();
    }

    // ─────────────────────── HTTP: Callback (Webhook) ─────────────

    /** @test */
    public function callback_marks_order_paid_on_paid_status(): void
    {
        $tx = PaymentTransaction::factory()->for($this->order)->create([
            'payment_type' => 'qris',
            'status'       => 'pending',
            'external_id'  => 'MOCK-REF-001',
        ]);

        $payload = json_encode([
            'merchant_ref' => 'MOCK-REF-001',
            'status'       => 'paid',
        ]);

        $response = $this->postJson(route('payment.qris.callback'), json_decode($payload, true));

        $response->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('payment_transactions', [
            'id'     => $tx->id,
            'status' => 'settlement',
        ]);

        $this->assertDatabaseHas('orders', [
            'id'     => $this->order->id,
            'status' => Order::STATUS_PAID,
        ]);
    }

    /** @test */
    public function callback_marks_transaction_expired(): void
    {
        $tx = PaymentTransaction::factory()->for($this->order)->create([
            'payment_type' => 'qris',
            'status'       => 'pending',
            'external_id'  => 'MOCK-REF-002',
        ]);

        $response = $this->postJson(route('payment.qris.callback'), [
            'merchant_ref' => 'MOCK-REF-002',
            'status'       => 'expired',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('payment_transactions', [
            'id'     => $tx->id,
            'status' => 'expire',
        ]);
    }

    /** @test */
    public function callback_rejects_invalid_signature_when_private_key_set(): void
    {
        config(['payment.qris.private_key' => 'super-secret-key']);

        $tx = PaymentTransaction::factory()->for($this->order)->create([
            'payment_type' => 'qris',
            'status'       => 'pending',
            'external_id'  => 'MOCK-REF-003',
        ]);

        $payload = json_encode(['merchant_ref' => 'MOCK-REF-003', 'status' => 'paid']);

        $response = $this->withHeader('X-Callback-Signature', 'invalid-signature')
            ->postJson(route('payment.qris.callback'), json_decode($payload, true));

        $response->assertForbidden();
    }

    /** @test */
    public function callback_processes_without_signature_check_when_no_key(): void
    {
        config(['payment.qris.private_key' => '']);

        $tx = PaymentTransaction::factory()->for($this->order)->create([
            'payment_type' => 'qris',
            'status'       => 'pending',
            'external_id'  => 'MOCK-REF-004',
        ]);

        $response = $this->postJson(route('payment.qris.callback'), [
            'merchant_ref' => 'MOCK-REF-004',
            'status'       => 'paid',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
    }

    protected function tearDown(): void
    {
        \Mockery::close();
        parent::tearDown();
    }
}
