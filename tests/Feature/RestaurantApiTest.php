<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Services\RazorpayService;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\MenuItemSeeder;
use Database\Seeders\RestaurantTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class RestaurantApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            AdminUserSeeder::class,
            RestaurantTableSeeder::class,
            MenuItemSeeder::class,
        ]);
    }

    public function test_spa_catch_all_returns_view_and_excludes_api_routes(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/menu?table=5')->assertStatus(200);
        $this->get('/admin/orders')->assertStatus(200);
        $this->getJson('/api/unknown-endpoint')->assertStatus(404);
    }

    public function test_public_menu_lists_items_and_validates_table(): void
    {
        $response = $this->getJson('/api/menu?table=5');

        $response->assertStatus(200)
            ->assertJsonPath('table_valid', true)
            ->assertJsonCount(18, 'items');

        $vegResponse = $this->getJson('/api/menu?is_veg=1');
        $vegResponse->assertStatus(200);
        foreach ($vegResponse->json('items') as $item) {
            $this->assertTrue($item['is_veg']);
        }
    }

    public function test_customer_can_place_counter_order_with_server_calculated_totals(): void
    {
        $item = MenuItem::first();

        $response = $this->postJson('/api/orders', [
            'table_number' => 5,
            'customer_name' => 'Aarav',
            'phone' => '9876543210',
            'notes' => 'Serve hot',
            'items' => [
                [
                    'menu_item_id' => $item->id,
                    'quantity' => 2,
                    'instructions' => 'Less spicy',
                ],
            ],
        ]);

        $expectedSubtotal = round((float) $item->price * 2, 2);
        $expectedTax = round($expectedSubtotal * 0.05, 2);
        $expectedTotal = round($expectedSubtotal + $expectedTax, 2);

        $response->assertStatus(201)
            ->assertJsonPath('order.order_number', 'ORD-1001')
            ->assertJsonPath('order.table_number', 5)
            ->assertJsonPath('order.status', 'placed')
            ->assertJsonPath('order.payment_method', 'counter')
            ->assertJsonPath('order.payment_status', 'pending');

        $this->assertEquals($expectedSubtotal, $response->json('order.subtotal'));
        $this->assertEquals($expectedTax, $response->json('order.tax'));
        $this->assertEquals($expectedTotal, $response->json('order.total'));
    }

    public function test_unavailable_menu_item_cannot_be_ordered(): void
    {
        $item = MenuItem::first();
        $item->update(['is_available' => false]);

        $this->postJson('/api/orders', [
            'table_number' => 5,
            'customer_name' => 'Aarav',
            'phone' => '9876543210',
            'items' => [
                ['menu_item_id' => $item->id, 'quantity' => 1],
            ],
        ])->assertStatus(422);
    }

    public function test_razorpay_payment_create_and_verify_flow(): void
    {
        $item = MenuItem::first();

        $mock = Mockery::mock(RazorpayService::class);
        $mock->shouldReceive('createOrder')->once()->andReturn([
            'razorpay_order_id' => 'order_test_12345',
            'amount' => (int) round((float) $item->price * 1.05 * 100),
            'amount_inr' => round((float) $item->price * 1.05, 2),
            'currency' => 'INR',
            'key' => 'rzp_test_mock',
        ]);
        $mock->shouldReceive('verifySignature')
            ->with('order_test_12345', 'pay_test_999', 'valid_sig')
            ->once()
            ->andReturn(true);
        $mock->shouldReceive('verifySignature')
            ->with('order_test_12345', 'pay_test_999', 'bad_sig')
            ->once()
            ->andReturn(false);

        $this->app->instance(RazorpayService::class, $mock);

        $payload = [
            'table_number' => 3,
            'customer_name' => 'Priya',
            'phone' => '9988776655',
            'items' => [
                ['menu_item_id' => $item->id, 'quantity' => 1],
            ],
        ];

        $createRes = $this->postJson('/api/payment/create', $payload);
        $createRes->assertStatus(200)
            ->assertJsonPath('razorpay_order_id', 'order_test_12345');

        // Invalid signature fails
        $this->postJson('/api/payment/verify', [
            'razorpay_order_id' => 'order_test_12345',
            'razorpay_payment_id' => 'pay_test_999',
            'razorpay_signature' => 'bad_sig',
        ])->assertStatus(422);

        // Valid signature creates paid order
        $verifyRes = $this->postJson('/api/payment/verify', [
            'razorpay_order_id' => 'order_test_12345',
            'razorpay_payment_id' => 'pay_test_999',
            'razorpay_signature' => 'valid_sig',
        ]);

        $verifyRes->assertStatus(201)
            ->assertJsonPath('order.payment_method', 'online')
            ->assertJsonPath('order.payment_status', 'paid')
            ->assertJsonPath('order.razorpay_payment_id', 'pay_test_999');
    }

    public function test_admin_can_authenticate_manage_orders_menu_and_tables(): void
    {
        $loginRes = $this->postJson('/api/admin/login', [
            'email' => 'admin@restaurant.com',
            'password' => 'password',
        ]);
        $loginRes->assertStatus(200)->assertJsonStructure(['token', 'user']);
        $token = $loginRes->json('token');

        $headers = ['Authorization' => "Bearer {$token}"];

        // Create an order first
        $item = MenuItem::first();
        $orderRes = $this->postJson('/api/orders', [
            'table_number' => 2,
            'customer_name' => 'Rohan',
            'phone' => '9123456789',
            'items' => [['menu_item_id' => $item->id, 'quantity' => 1]],
        ]);
        $orderId = $orderRes->json('order.id');

        // Accept order
        $this->patchJson("/api/admin/orders/{$orderId}/accept", [
            'estimated_minutes' => 20,
        ], $headers)
            ->assertStatus(200)
            ->assertJsonPath('order.status', 'accepted')
            ->assertJsonPath('order.estimated_minutes', 20);

        // Progress through Preparing -> Ready -> Served
        $this->patchJson("/api/admin/orders/{$orderId}/status", ['status' => 'preparing'], $headers)
            ->assertStatus(200)->assertJsonPath('order.status', 'preparing');

        $this->patchJson("/api/admin/orders/{$orderId}/status", ['status' => 'ready'], $headers)
            ->assertStatus(200)->assertJsonPath('order.status', 'ready');

        $this->patchJson("/api/admin/orders/{$orderId}/status", ['status' => 'served'], $headers)
            ->assertStatus(200)
            ->assertJsonPath('order.status', 'served')
            ->assertJsonPath('order.payment_status', 'paid');

        // Dashboard metrics & analytics
        $this->getJson('/api/admin/dashboard', $headers)
            ->assertStatus(200)
            ->assertJsonPath('stats.today_orders', 1)
            ->assertJsonCount(7, 'revenue_trend')
            ->assertJsonCount(1, 'top_selling_items');

        // Payments report & mark-paid
        $pendingOrder = $this->postJson('/api/orders', [
            'table_number' => 4,
            'customer_name' => 'Meera',
            'phone' => '9876501234',
            'items' => [['menu_item_id' => $item->id, 'quantity' => 1]],
        ])->json('order');

        $this->patchJson("/api/admin/orders/{$pendingOrder['id']}/mark-paid", [], $headers)
            ->assertStatus(200)
            ->assertJsonPath('order.payment_status', 'paid');

        $this->getJson('/api/admin/payments?search=Meera', $headers)
            ->assertStatus(200)
            ->assertJsonCount(1, 'transactions')
            ->assertJsonPath('summary.paid_count', 1);

        // Menu item upload & CRUD
        Storage::fake('public');
        $menuRes = $this->post('/api/admin/menu-items', [
            'name' => 'Royal Kulfi',
            'description' => 'Traditional saffron kulfi',
            'price' => 150,
            'category' => 'Desserts',
            'is_veg' => '1',
            'is_available' => '1',
            'image' => UploadedFile::fake()->image('kulfi.jpg'),
        ], $headers);
        $menuRes->assertStatus(201)->assertJsonPath('item.name', 'Royal Kulfi');

        // Bulk generate 14 tables
        $this->postJson('/api/admin/tables', ['count' => 14], $headers)
            ->assertStatus(201)
            ->assertJsonCount(14, 'tables');
        $this->assertEquals(14, RestaurantTable::count());
    }
}
