<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\ShippingCharge;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ProductDetailsAndOrderReportFieldsTest extends TestCase
{
    use DatabaseTransactions;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::first();
    }

    public function test_admin_product_create_and_edit_render_discount_and_sale_price_and_compute_prices()
    {
        $category = Category::firstOrCreate(['name' => 'Test Cat'], ['slug' => 'test-cat-' . uniqid(), 'status' => 1]);

        $createRes = $this->actingAs($this->admin)->get(route('products.create'));
        $createRes->assertOk();
        $createRes->assertSee('Discount (TK)');
        $createRes->assertSee('Discounted Sale Price');

        $code = 'ADM-' . rand(1000, 9999);
        $storeRes = $this->actingAs($this->admin)->post(route('products.store'), [
            'name' => 'Admin Discount Sync Product',
            'product_code' => $code,
            'category_id' => $category->id,
            'purchase_price' => 800,
            'old_price' => 2500,
            'discount' => 1000,
            'new_price' => '',
            'stock' => 25,
            'description' => 'Full product description',
            'short_des' => '<p>Compact highlight</p>',
            'type' => 0,
            'status' => 1,
        ]);
        $storeRes->assertOk()->assertJson(['status' => 'success']);

        $product = Product::where('product_code', $code)->first();
        $this->assertNotNull($product);
        $this->assertEquals(2500, (float) $product->old_price);
        $this->assertEquals(1500, (float) $product->new_price);

        $editRes = $this->actingAs($this->admin)->get(route('products.edit', $product->id));
        $editRes->assertOk();
        $editRes->assertSee('Discount (TK)');
        $editRes->assertSee('Discounted Sale Price');
        $editRes->assertSee('value="1000"', false);
    }

    public function test_single_product_details_page_has_compact_short_description_and_no_extra_spec_grid()
    {
        $category = Category::firstOrCreate(['name' => 'Details Cat'], ['slug' => 'details-cat-' . uniqid(), 'status' => 1]);
        $shipping = ShippingCharge::where('status', 1)->first();
        $this->assertNotNull($shipping);

        $product = Product::create([
            'name' => 'Pahari Special Tea ' . uniqid(),
            'slug' => 'pahari-special-tea-' . uniqid(),
            'product_code' => 'TEA-999',
            'category_id' => $category->id,
            'purchase_price' => 600,
            'old_price' => 1300,
            'new_price' => 1000,
            'stock' => 20,
            'short_des' => '<p>First line summary</p><p>Second line summary</p><p>Third line summary</p><p>Fourth line summary</p>',
            'description' => '<p>Detailed description</p>',
            'type' => 0,
            'status' => 1,
        ]);

        $response = $this->get(route('product', $product->slug));
        $response->assertOk();
        $response->assertSee('Product Code: TEA-999');
        $response->assertSee('id="save_amount">300<', false);
        $response->assertDontSee('tea-product-specs-grid', false);
        $response->assertSee('tea-short-des-body', false);
        $response->assertSee('shortDesToggleBtn', false);
        $response->assertSee('আরও দেখুন');
    }

    public function test_checkout_summary_shows_product_discount_for_discounted_items()
    {
        $category = Category::firstOrCreate(['name' => 'Checkout Discount Cat'], ['slug' => 'checkout-disc-' . uniqid(), 'status' => 1]);
        $product = Product::create([
            'name' => 'Royal Green Tea + Roselle Combo ' . uniqid(),
            'slug' => 'royal-roselle-combo-' . uniqid(),
            'product_code' => '1110',
            'category_id' => $category->id,
            'purchase_price' => 600,
            'old_price' => 1300,
            'new_price' => 1000,
            'stock' => 20,
            'description' => 'Combo',
            'type' => 0,
            'status' => 1,
        ]);

        $this->get('/add-to-cart/' . $product->id . '/1')->assertOk();

        $checkoutRes = $this->get(route('customer.checkout'));
        $checkoutRes->assertOk();
        $checkoutRes->assertSee('রেগুলার মূল্য');
        $checkoutRes->assertSee('1,300');
        $checkoutRes->assertSee('প্রোডাক্ট ডিসকাউন্ট');
        $checkoutRes->assertSee('300');
        $checkoutRes->assertSee('সাবটোটাল');
        $checkoutRes->assertSee('1,000');
        $checkoutRes->assertSee('ডিসকাউন্ট পাচ্ছেন!');
    }

    public function test_order_report_web_excel_and_print_include_four_new_columns_and_accurate_totals()
    {
        $category = Category::firstOrCreate(['name' => 'Report Cat'], ['slug' => 'report-cat-' . uniqid(), 'status' => 1]);
        $product = Product::create([
            'name' => 'Wholesale Rosella ' . uniqid(),
            'slug' => 'wholesale-rosella-' . uniqid(),
            'product_code' => 'CODE-777',
            'category_id' => $category->id,
            'purchase_price' => 1200,
            'old_price' => 2500,
            'new_price' => 2500,
            'stock' => 50,
            'description' => 'Desc',
            'type' => 0,
            'status' => 1,
        ]);

        // Single-item order: itemTotal = 2 * 2500 = 5000, discount = 1000 => discounted = 4000, delivery = 130, grand = 4130, profit = 4000 - 2400 = 1600
        $orderSingle = new Order();
        $orderSingle->invoice_id = 'RPT-' . rand(100000, 999999);
        $orderSingle->amount = 4130;
        $orderSingle->discount = 1000;
        $orderSingle->shipping_charge = 130;
        $orderSingle->customer_id = 1;
        $orderSingle->order_status = 6;
        $orderSingle->save();

        $saveDetail = function (int $orderId, int $productId, string $name, float $purchase, float $sale, int $qty) {
            $detail = new OrderDetails();
            $detail->order_id = $orderId;
            $detail->product_id = $productId;
            $detail->product_name = $name;
            $detail->purchase_price = $purchase;
            $detail->sale_price = $sale;
            $detail->qty = $qty;
            $detail->save();
            return $detail;
        };

        $saveDetail($orderSingle->id, $product->id, $product->name, 1200, 2500, 2);

        $webRes = $this->actingAs($this->admin)->get(route('admin.order_report', ['keyword' => 'CODE-777']));
        $webRes->assertOk();
        $webRes->assertSee('Product Code');
        $webRes->assertSee('CODE-777');
        $webRes->assertSee('Discounted Sale Price');
        $webRes->assertSee('Delivery Fee');
        $webRes->assertSee('Grand Total');
        $webRes->assertSee('৳1,000.00');
        $webRes->assertSee('৳4,000.00');
        $webRes->assertSee('৳130.00');
        $webRes->assertSee('৳4,130.00');
        $webRes->assertSee('৳1,600.00');

        $excelRes = $this->actingAs($this->admin)->get(route('admin.order_report', [
            'keyword' => 'CODE-777',
            'export' => 'excel',
        ]));
        $excelRes->assertOk();
        $excelRes->assertSee('<th>Product Code</th>', false);
        $excelRes->assertSee('<th>Discount</th>', false);
        $excelRes->assertSee('<th>Discounted Sale Price</th>', false);
        $excelRes->assertSee('<th>Delivery Fee</th>', false);
        $excelRes->assertSee('<th>Grand Total</th>', false);
        $excelRes->assertSee('CODE-777');
        $excelRes->assertSee('4000.00');
        $excelRes->assertSee('130.00');
        $excelRes->assertSee('4130.00');

        $printRes = $this->actingAs($this->admin)->get(route('admin.order_report', [
            'keyword' => 'CODE-777',
            'print' => 1,
        ]));
        $printRes->assertOk();
        $printRes->assertSee('Product Code');
        $printRes->assertSee('Discounted Sale Price');
        $printRes->assertSee('Delivery Fee');
        $printRes->assertSee('Grand Total');

        // Multi-item order: item1 = 600, item2 = 400, discount = 100 (60/40 split), delivery = 120 (counted once)
        $orderMulti = new Order();
        $orderMulti->invoice_id = 'RPTM-' . rand(100000, 999999);
        $orderMulti->amount = 1020;
        $orderMulti->discount = 100;
        $orderMulti->shipping_charge = 120;
        $orderMulti->customer_id = 1;
        $orderMulti->order_status = 6;
        $orderMulti->save();

        $saveDetail($orderMulti->id, $product->id, 'Multi Item A', 300, 600, 1);
        $saveDetail($orderMulti->id, $product->id, 'Multi Item B', 200, 400, 1);

        $multiRes = $this->actingAs($this->admin)->get(route('admin.order_report', ['keyword' => $orderMulti->invoice_id]));
        $multiRes->assertOk();
        $rows = $multiRes->viewData('orders');
        $this->assertCount(2, $rows);
        $this->assertEquals(100.0, round($rows->sum('report_discount'), 2));
        $this->assertEquals(900.0, round($rows->sum('report_discounted_sale'), 2));
        $this->assertEquals(120.0, round($rows->sum('report_delivery_fee'), 2));
        $this->assertEquals(1020.0, round($rows->sum('report_grand_total'), 2));
    }
}
