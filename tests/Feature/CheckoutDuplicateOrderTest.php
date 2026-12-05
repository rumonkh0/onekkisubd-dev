<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingCharge;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Tests\TestCase;

class CheckoutDuplicateOrderTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_checkout_page_renders_order_token_and_removes_timeout_resubmit()
    {
        $product = Product::where('status', 1)->first();
        $this->assertNotNull($product);

        $this->get('/add-to-cart/' . $product->id . '/1')->assertOk();

        $response = $this->get(route('customer.checkout'));
        $response->assertOk();
        $response->assertSee('name="order_token"', false);
        $response->assertDontSee('HTMLFormElement.prototype.submit.call', false);
        $response->assertSee('checkoutOrderSubmitting = true', false);
    }

    public function test_checkout_order_save_destroys_cart_and_prevents_duplicate_with_same_token()
    {
        $product = Product::where('status', 1)->first();
        $shipping = ShippingCharge::where('status', 1)->first();
        $this->assertNotNull($product);
        $this->assertNotNull($shipping);

        $initialStock = (int) $product->stock;
        $initialOrderCount = Order::count();

        $this->get('/add-to-cart/' . $product->id . '/1')->assertOk();

        $orderToken = Str::uuid()->toString();
        $payload = [
            'order_token' => $orderToken,
            'name' => 'Test Duplicate Guard',
            'phone' => '01711000099',
            'city' => 'Dhaka',
            'address' => 'House 10, Road 5, Dhaka',
            'area' => $shipping->id,
            'payment_method' => 'Cash On Delivery',
        ];

        $firstResponse = $this->post(route('customer.ordersave'), $payload);
        $firstResponse->assertRedirect();

        $this->assertEquals($initialOrderCount + 1, Order::count());
        $createdOrder = Order::latest('id')->first();
        $firstResponse->assertRedirect('customer/order-success/' . $createdOrder->id);

        $product->refresh();
        $this->assertEquals($initialStock - 1, (int) $product->stock);

        // Cart should now be empty after order placement
        $this->get(route('cart.count'))->assertSee('0');

        // Replaying the exact same form submission with the same order_token must not create a second order
        $secondResponse = $this->post(route('customer.ordersave'), $payload);
        $secondResponse->assertRedirect('customer/order-success/' . $createdOrder->id);

        $this->assertEquals($initialOrderCount + 1, Order::count());
        $product->refresh();
        $this->assertEquals($initialStock - 1, (int) $product->stock);
    }

    public function test_checkout_order_save_deduplicates_rapid_identical_submissions_with_different_tokens()
    {
        $product = Product::where('status', 1)->first();
        $shipping = ShippingCharge::where('status', 1)->first();
        $this->assertNotNull($product);
        $this->assertNotNull($shipping);

        $initialStock = (int) $product->stock;
        $initialOrderCount = Order::count();

        $this->get('/add-to-cart/' . $product->id . '/1')->assertOk();

        $basePayload = [
            'name' => 'Rapid Double Tap',
            'phone' => '01711000088',
            'city' => 'Jashore',
            'address' => 'Road 4, Arifabad Housing',
            'area' => $shipping->id,
            'payment_method' => 'Cash On Delivery',
        ];

        $firstResponse = $this->post(route('customer.ordersave'), array_merge($basePayload, [
            'order_token' => Str::uuid()->toString(),
        ]));
        $firstResponse->assertRedirect();

        $createdOrder = Order::latest('id')->first();
        $this->assertEquals($initialOrderCount + 1, Order::count());

        // Simulate a concurrent/second tab that still had the cart loaded and submitted an identical payload
        $this->get('/add-to-cart/' . $product->id . '/1')->assertOk();

        $secondResponse = $this->post(route('customer.ordersave'), array_merge($basePayload, [
            'order_token' => Str::uuid()->toString(),
        ]));
        $secondResponse->assertRedirect('customer/order-success/' . $createdOrder->id);

        $this->assertEquals($initialOrderCount + 1, Order::count());
        $product->refresh();
        $this->assertEquals($initialStock - 1, (int) $product->stock);
    }

    public function test_landingpage_order_save_prevents_duplicate_orders_and_renders_guard()
    {
        $product = Product::where('status', 1)->first();
        $shipping = ShippingCharge::where('status', 1)->first();
        $this->assertNotNull($product);
        $this->assertNotNull($shipping);

        $campaign = Campaign::where('status', 1)->first();
        if ($campaign) {
            $campaignPage = $this->get(route('campaign', $campaign->slug));
            $campaignPage->assertOk();
            $campaignPage->assertSee('name="order_token"', false);
            $campaignPage->assertSee('campaignSubmitting = true', false);
        }

        $initialStock = (int) $product->stock;
        $initialOrderCount = Order::count();

        $orderToken = Str::uuid()->toString();
        $payload = [
            'order_token' => $orderToken,
            'name' => 'Campaign Buyer',
            'phone' => '01711000077',
            'address' => 'Holding 12, Mirpur, Dhaka',
            'shipping' => $shipping->amount,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_price' => $product->new_price,
            'subtotal' => $product->new_price,
            'quantity' => 1,
            'color' => 'General',
            'package' => '',
        ];

        $firstResponse = $this->post(route('landingpage.ordersave'), $payload);
        $firstResponse->assertRedirect();

        $createdOrder = Order::latest('id')->first();
        $firstResponse->assertRedirect('customer/order-success/' . $createdOrder->id);
        $this->assertEquals($initialOrderCount + 1, Order::count());

        // Same token replay
        $secondResponse = $this->post(route('landingpage.ordersave'), $payload);
        $secondResponse->assertRedirect('customer/order-success/' . $createdOrder->id);
        $this->assertEquals($initialOrderCount + 1, Order::count());

        // Different token rapid duplicate
        $thirdResponse = $this->post(route('landingpage.ordersave'), array_merge($payload, [
            'order_token' => Str::uuid()->toString(),
        ]));
        $thirdResponse->assertRedirect('customer/order-success/' . $createdOrder->id);
        $this->assertEquals($initialOrderCount + 1, Order::count());

        $product->refresh();
        $this->assertEquals($initialStock - 1, (int) $product->stock);
    }
}
