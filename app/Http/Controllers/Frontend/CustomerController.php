<?php

namespace App\Http\Controllers\Frontend;

use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CouponUser;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Intervention\Image\Facades\Image;
use App\Models\Customer;
use App\Models\District;
use App\Models\Order;
use App\Models\ShippingCharge;
use App\Models\OrderDetails;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\Review;
use App\Models\PaymentGateway;
use App\Models\SmsGateway;
use App\Models\GeneralSetting;
use App\Models\Product;
use App\Models\Productsize;
use Session;
use Hash;
use Auth;
use Carbon\Carbon;
use Cart;
use Mail;
use Str;
use DB;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class CustomerController extends Controller
{
    function __construct()
    {
        $this->middleware('customer', ['except' => ['register', 'store', 'verify', 'resendotp', 'account_verify', 'login', 'signin', 'logout', 'checkout', 'forgot_password', 'forgot_verify', 'forgot_reset', 'forgot_store', 'forgot_resend', 'order_save', 'landingpageorder_save', 'order_success', 'order_track', 'order_track_result', 'review']]);
    }

    public function review(Request $request)
    {
        $rules = [
            'product_id'     => 'required|exists:products,id',
            'ratting'        => 'required|integer|min:1|max:5',
            'review'         => 'required|string',
            'name'           => 'nullable|string|max:191',
            'email'          => 'nullable|string|max:191',
            'reviewer_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];

        foreach (['image', 'review_images', 'attachment'] as $field) {
            if (is_array($request->file($field))) {
                $rules[$field] = 'nullable|array';
                $rules[$field . '.*'] = 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048';
            } else {
                $rules[$field] = 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048';
            }
        }

        $this->validate($request, $rules);

        $review = new Review();
        if (Auth::guard('customer')->check()) {
            $user = Auth::guard('customer')->user();
            $review->name        = $request->name ?: ($user->name ?: 'Customer');
            $review->email       = $request->email ?: ($user->email ?: ($user->phone ?: 'N/A'));
            $review->customer_id = $user->id;
        } else {
            $review->name        = $request->name ?: 'Customer';
            $review->email       = $request->email ?: 'N/A';
            $review->customer_id = null;
        }

        $review->product_id  = $request->product_id;
        $review->review      = $request->review;
        $review->ratting     = $request->ratting;

        $imagePath = 'public/uploads/review/';
        if (!File::isDirectory(base_path($imagePath)) && !File::isDirectory(public_path('uploads/review'))) {
            File::makeDirectory(public_path('uploads/review'), 0777, true, true);
        }

        if ($request->hasFile('reviewer_image')) {
            $reviewerImg = $request->file('reviewer_image');
            $reviewerImgName = 'reviewer_' . time() . '_' . uniqid() . '.' . $reviewerImg->getClientOriginalExtension();
            $reviewerImg->move($imagePath, $reviewerImgName);
            if (Schema::hasColumn('reviews', 'reviewer_image')) {
                $review->reviewer_image = $imagePath . $reviewerImgName;
            }
        }

        $attachmentFiles = [];
        foreach (['image', 'review_images', 'attachment'] as $field) {
            if ($request->hasFile($field)) {
                $uploaded = $request->file($field);
                if (is_array($uploaded)) {
                    foreach ($uploaded as $file) {
                        if ($file) {
                            $attachmentFiles[] = $file;
                        }
                    }
                } elseif ($uploaded) {
                    $attachmentFiles[] = $uploaded;
                }
            }
        }

        if (count($attachmentFiles) > 0) {
            $storedPaths = [];
            foreach ($attachmentFiles as $idx => $file) {
                $fileName = 'review_' . time() . '_' . uniqid() . '_' . $idx . '.' . $file->getClientOriginalExtension();
                $file->move($imagePath, $fileName);
                $storedPaths[] = $imagePath . $fileName;
            }
            $review->image = $storedPaths[0];
            if (Schema::hasColumn('reviews', 'review_images')) {
                $review->review_images = json_encode($storedPaths);
            }
        }

        $review->status      = 'active';
        $review->save();

        Toastr::success('Thanks, your review has been submitted successfully!', 'Success!');
        return redirect()->back();
    }

    public function login()
    {
        return view('frontEnd.layouts.customer.login');
    }

    public function signin(Request $request)
    {
        $auth_check = Customer::where('phone', $request->phone)->first();
        if ($auth_check) {
            if (Auth::guard('customer')->attempt(['phone' => $request->phone, 'password' => $request->password])) {
                Toastr::success('You are login successfully', 'success!');
                if (Cart::instance('shopping')->count() > 0) {
                    return redirect()->route('customer.checkout');
                }
                return redirect()->intended('customer/account');
            }
            Toastr::error('message', 'Opps! your phone or password wrong');
            return redirect()->back();
        } else {
            Toastr::error('message', 'Sorry! You have no account');
            return redirect()->back();
        }
    }

    public function register()
    {
        return view('frontEnd.layouts.customer.register');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name'    => 'required',
            'phone'    => 'required|unique:customers',
            'password' => 'required|min:6'
        ]);

        $last_id = Customer::orderBy('id', 'desc')->first();
        $last_id = $last_id ? $last_id->id + 1 : 1;
        $store              = new Customer();
        $store->name        = $request->name;
        $store->slug        = strtolower(Str::slug($request->name . '-' . $last_id));
        $store->phone       = $request->phone;
        $store->email       = $request->email;
        $store->password    = bcrypt($request->password);
        $store->verify      = 1;
        $store->status      = 'active';
        $store->save();

        Toastr::success('Success', 'Account Create Successfully');
        return redirect()->route('customer.login');
    }
    public function verify()
    {
        return view('frontEnd.layouts.customer.verify');
    }
    public function resendotp(Request $request)
    {
        $customer_info = Customer::where('phone', session::get('verify_phone'))->first();
        $customer_info->verify = rand(1111, 9999);
        $customer_info->save();
        $site_setting = GeneralSetting::where('status', 1)->first();
        $sms_gateway = SmsGateway::where('status', 1)->first();
        if ($sms_gateway) {
            $url = "$sms_gateway->url";
            $data = [
                "api_key" => "$sms_gateway->api_key",
                "contacts" => $customer_info->phone,
                "type" => 'text',
                "senderid" => "$sms_gateway->serderid",
                "msg" => "Dear $customer_info->name!\r\nYour account verify OTP is $customer_info->verify \r\nThank you for using $site_setting->name"
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
        }
        Toastr::success('Success', 'Resend code send successfully');
        return redirect()->back();
    }
    public function account_verify(Request $request)
    {
        $this->validate($request, [
            'otp' => 'required',
        ]);
        $customer_info = Customer::where('phone', session::get('verify_phone'))->first();
        if ($customer_info->verify != $request->otp) {
            Toastr::error('Success', 'Your OTP not match');
            return redirect()->back();
        }

        $customer_info->verify = 1;
        $customer_info->status = 'active';
        $customer_info->save();
        Auth::guard('customer')->loginUsingId($customer_info->id);
        return redirect()->route('customer.account');
    }
    public function forgot_password()
    {
        return view('frontEnd.layouts.customer.forgot_password');
    }

    public function forgot_verify(Request $request)
    {
        $customer_info = Customer::where('phone', $request->phone)->first();
        if (!$customer_info) {
            Toastr::error('Your phone number not found');
            return back();
        }
        $customer_info->forgot = rand(1111, 9999);
        $customer_info->save();
        $site_setting = GeneralSetting::where('status', 1)->first();
        $sms_gateway = SmsGateway::where(['status' => 1, 'forget_pass' => 1])->first();
        if ($sms_gateway) {
            $url = "$sms_gateway->url";
            $data = [
                "api_key" => "$sms_gateway->api_key",
                "contacts" => $customer_info->phone,
                "type" => 'text',
                "senderid" => "$sms_gateway->serderid",
                "msg" => "Dear $customer_info->name!\r\nYour forgot password verify OTP is $customer_info->forgot \r\nThank you for using $site_setting->name"
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
        }

        session::put('verify_phone', $request->phone);
        Toastr::success('Your account register successfully');
        return redirect()->route('customer.forgot.reset');
    }

    public function forgot_resend(Request $request)
    {
        $customer_info = Customer::where('phone', session::get('verify_phone'))->first();
        $customer_info->forgot = rand(1111, 9999);
        $customer_info->save();
        $site_setting = GeneralSetting::where('status', 1)->first();
        $sms_gateway = SmsGateway::where(['status' => 1])->first();
        if ($sms_gateway) {
            $url = "$sms_gateway->url";
            $data = [
                "api_key" => "$sms_gateway->api_key",
                "contacts" => $customer_info->phone,
                "type" => 'text',
                "senderid" => "$sms_gateway->serderid",
                "msg" => "Dear $customer_info->name!\r\nYour forgot password verify OTP is $customer_info->forgot \r\nThank you for using $site_setting->name"
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
        }

        Toastr::success('Success', 'Resend code send successfully');
        return redirect()->back();
    }
    public function forgot_reset()
    {
        if (!Session::get('verify_phone')) {
            Toastr::error('Something wrong please try again');
            return redirect()->route('customer.forgot.password');
        };
        return view('frontEnd.layouts.customer.forgot_reset');
    }
    public function forgot_store(Request $request)
    {

        $customer_info = Customer::where('phone', session::get('verify_phone'))->first();

        if ($customer_info->forgot != $request->otp) {
            Toastr::error('Success', 'Your OTP not match');
            return redirect()->back();
        }

        $customer_info->forgot = 1;
        $customer_info->password = bcrypt($request->password);
        $customer_info->save();
        if (Auth::guard('customer')->attempt(['phone' => $customer_info->phone, 'password' => $request->password])) {
            Session::forget('verify_phone');
            Toastr::success('You are login successfully', 'success!');
            return redirect()->intended('customer/account');
        }
    }
    public function account()
    {
        return view('frontEnd.layouts.customer.account');
    }
    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        Toastr::success('You are logout successfully', 'success!');
        return redirect()->route('customer.login');
    }
    public function checkout()
    {
        $customer = Customer::where('id', Auth::guard('customer')->id())->first();
        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $select_charge = ShippingCharge::where('status', 1)->first();
        $bkash_gateway = PaymentGateway::where(['status' => 1, 'type' => 'bkash'])->first();
        $shurjopay_gateway = PaymentGateway::where(['status' => 1, 'type' => 'shurjopay'])->first();
        $cities = District::select('district')->distinct()->pluck('district');
        $orderToken = Str::uuid()->toString();
        Session::put('shipping', $select_charge ? $select_charge->amount : 0);
        return view('frontEnd.layouts.customer.checkout', compact(
            'customer',
            'shippingcharge',
            'bkash_gateway',
            'shurjopay_gateway',
            'cities',
            'orderToken'
        ));
    }

    public function order_save(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'area' => 'required',
        ]);

        $orderToken = trim((string) $request->input('order_token', ''));

        $result = $this->runWithOrderDeduplication(
            $orderToken,
            function () use ($request) {
                if (Cart::instance('shopping')->count() <= 0) {
                    Toastr::error('Your shopping empty', 'Failed!');
                    return redirect()->back();
                }

                return $this->buildCheckoutOrderFingerprint($request);
            },
            function () use ($request) {
                $subtotal = (float) str_replace(',', '', Cart::instance('shopping')->subtotal());
                $discount = (float) (Session::get('discount') ?? $request->discount ?? 0);
                $couponId = $request->couponId ?? Session::get('coupon_id');
                if ($couponId && $discount <= 0) {
                    $appliedCoupon = Coupon::find($couponId);
                    if ($appliedCoupon && $appliedCoupon->count > 0 && Carbon::parse($appliedCoupon->validity)->endOfDay()->isFuture()) {
                        if ($appliedCoupon->coupon_type == 2) {
                            $discount = round(($subtotal / 100) * $appliedCoupon->amount);
                        } else {
                            $discount = round(min($appliedCoupon->amount, $subtotal));
                        }
                    }
                }
                if ($discount > $subtotal) {
                    $discount = $subtotal;
                }

                $shipping_area = ShippingCharge::where('id', $request->area)->first();
                $shippingfee = $shipping_area ? $shipping_area->amount : (Session::get('shipping') ? Session::get('shipping') : 0);
                $customer_id = $this->resolveOrCreateOrderCustomerId($request);

                // order data save
                $order = new Order();
                $order->invoice_id = rand(11111, 99999);
                $order->amount = ($subtotal + $shippingfee) - $discount;
                $order->discount = $discount ? $discount : 0;
                $order->shipping_charge = $shippingfee;
                $order->paid_partial_payment_amount = $request->paid_partial_payment_amount;
                $order->customer_id = $customer_id;
                $order->order_status = 1;
                $order->note = $request->note;
                $order->city = $request->city;
                $order->postal_code = $request->postal_code;
                $order->save();

                // shipping data save
                $shipping = new Shipping();
                $shipping->order_id = $order->id;
                $shipping->customer_id = $customer_id;
                $shipping->name = $request->name;
                $shipping->phone = $request->phone;
                $shipping->address = $request->address;
                $shipping->area = $shipping_area ? $shipping_area->name : '';
                $shipping->postal_code = $request->postal_code;
                $shipping->save();

                // payment data save
                $payment = new Payment();
                $payment->order_id = $order->id;
                $payment->customer_id = $customer_id;
                $payment->payment_method = $request->payment_method ?: 'Cash On Delivery';
                $payment->amount = $order->amount;
                $payment->payment_status = 'pending';
                $payment->save();

                // order details data save
                foreach (Cart::instance('shopping')->content() as $cart) {
                    $item_color = $cart->options->product_color ? $cart->options->product_color : $request->product_color;
                    $item_size = $cart->options->product_size ? $cart->options->product_size : $request->product_size;

                    $order_details = new OrderDetails();
                    $order_details->order_id = $order->id;
                    $order_details->product_id = $cart->id;
                    $order_details->product_name = $cart->name;
                    $order_details->purchase_price = $cart->options->purchase_price ?? 0;
                    $order_details->product_color = $item_color;
                    $order_details->product_size = $item_size;
                    $order_details->sale_price = $cart->price;
                    $order_details->qty = $cart->qty;
                    $order_details->save();

                    if (!empty($item_size)) {
                        Productsize::where('product_id', $cart->id)->where('size', $item_size)->decrement('quantity', $cart->qty);
                    }
                    Product::where('id', $cart->id)->decrement('stock', $cart->qty);
                }

                if ($couponId) {
                    $coupon = Coupon::find($couponId);
                    if ($coupon) {
                        CouponUser::create([
                            'customer_id' => $customer_id,
                            'coupon_id' => $coupon->id,
                            'created_at' => Carbon::now(),
                        ]);

                        if ($coupon->count > 0) {
                            $coupon->decrement('count', 1);
                        }
                    }
                }

                return $order;
            }
        );

        if ($result instanceof RedirectResponse) {
            return $result;
        }

        $order = $result['order'];
        if ($result['created']) {
            Toastr::success('Thanks, Your order place successfully', 'Success!');
            $this->sendOrderSmsNotification($request);
        }

        return $this->redirectAfterCheckoutOrder($order, $request);
    }

    public function landingpageorder_save(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $orderToken = trim((string) $request->input('order_token', ''));

        $result = $this->runWithOrderDeduplication(
            $orderToken,
            function () use ($request) {
                $product = Product::find($request->product_id);
                if (!$product) {
                    Toastr::error('Product not found', 'Failed!');
                    return redirect()->back();
                }

                return $this->buildLandingOrderFingerprint($request);
            },
            function () use ($request) {
                $product = Product::find($request->product_id);
                if (!$product) {
                    Toastr::error('Product not found', 'Failed!');
                    return redirect()->back();
                }

                $subtotal = (float) $request->subtotal;
                $shippingfee = (float) $request->shipping;
                $shipping_area = ShippingCharge::where('amount', $shippingfee)->first();
                $customer_id = $this->resolveOrCreateOrderCustomerId($request);

                // order data save
                $order = new Order();
                $order->invoice_id = rand(11111, 99999);
                $order->amount = $subtotal + $shippingfee;
                $order->discount = 0;
                $order->shipping_charge = $shippingfee;
                $order->customer_id = $customer_id;
                $order->order_status = 1;
                $order->postal_code = $request->postal_code;
                $order->save();

                // shipping data save
                $shipping = new Shipping();
                $shipping->order_id = $order->id;
                $shipping->customer_id = $customer_id;
                $shipping->name = $request->name;
                $shipping->phone = $request->phone;
                $shipping->address = $request->address;
                $shipping->area = $shipping_area ? $shipping_area->name : '';
                $shipping->postal_code = $request->postal_code;
                $shipping->save();

                // payment data save
                $payment = new Payment();
                $payment->order_id = $order->id;
                $payment->customer_id = $customer_id;
                $payment->payment_method = 'Cash On Delivery';
                $payment->amount = $order->amount;
                $payment->payment_status = 'pending';
                $payment->save();

                $qty = max(1, (int) ($request->quantity ?: 1));
                $unitSalePrice = $request->product_price ?: (($qty > 0 && $subtotal) ? ($subtotal / $qty) : ($product->new_price ?? 0));
                $order_details = new OrderDetails();
                $order_details->order_id = $order->id;
                $order_details->product_id = $product->id;
                $order_details->product_name = $product->name;
                $order_details->purchase_price = $product->purchase_price ?: 0;
                $order_details->product_color = $request->color;
                $order_details->product_size = $request->package;
                $order_details->sale_price = $unitSalePrice;
                $order_details->qty = $qty;
                $order_details->save();

                if (!empty($request->package)) {
                    Productsize::where('product_id', $product->id)->where('size', $request->package)->decrement('quantity', $qty);
                }
                Product::where('id', $product->id)->decrement('stock', $qty);

                return $order;
            }
        );

        if ($result instanceof RedirectResponse) {
            return $result;
        }

        $order = $result['order'];
        if ($result['created']) {
            Toastr::success('Thanks, Your order place successfully', 'Success!');
        }

        return redirect('customer/order-success/' . $order->id);
    }

    /**
     * Execute order creation with cache-backed token and payload deduplication locks.
     */
    private function runWithOrderDeduplication(string $orderToken, callable $buildFingerprint, callable $createOrder)
    {
        $tokenCacheKey = $orderToken !== '' ? $this->orderTokenCacheKey($orderToken) : null;

        if ($tokenCacheKey && ($existingOrder = $this->findCachedOrder($tokenCacheKey))) {
            $this->clearCheckoutSessionState();
            return ['order' => $existingOrder, 'created' => false];
        }

        $executeLocked = function () use ($tokenCacheKey, $buildFingerprint, $createOrder) {
            if ($tokenCacheKey && ($existingOrder = $this->findCachedOrder($tokenCacheKey))) {
                $this->clearCheckoutSessionState();
                return ['order' => $existingOrder, 'created' => false];
            }

            $fingerprint = $buildFingerprint();
            if ($fingerprint instanceof RedirectResponse) {
                return $fingerprint;
            }

            $fpCacheKey = 'order_recent_fp_' . $fingerprint;
            $fpLockKey = 'order_lock_fp_' . $fingerprint;

            return Cache::lock($fpLockKey, 15)->block(10, function () use ($tokenCacheKey, $fpCacheKey, $createOrder) {
                if ($existingOrder = $this->findCachedOrder($fpCacheKey)) {
                    if ($tokenCacheKey) {
                        Cache::put($tokenCacheKey, $existingOrder->id, now()->addMinutes(15));
                    }
                    $this->clearCheckoutSessionState();
                    return ['order' => $existingOrder, 'created' => false];
                }

                $order = DB::transaction(function () use ($createOrder) {
                    return $createOrder();
                });

                if ($order instanceof RedirectResponse) {
                    return $order;
                }

                Cache::put($fpCacheKey, $order->id, now()->addSeconds(15));
                if ($tokenCacheKey) {
                    Cache::put($tokenCacheKey, $order->id, now()->addMinutes(15));
                }
                $this->clearCheckoutSessionState();

                return ['order' => $order, 'created' => true];
            });
        };

        try {
            if ($tokenCacheKey) {
                return Cache::lock('order_lock_token_' . sha1($orderToken), 15)->block(10, $executeLocked);
            }
            return $executeLocked();
        } catch (LockTimeoutException $e) {
            if ($tokenCacheKey && ($existingOrder = $this->findCachedOrder($tokenCacheKey))) {
                $this->clearCheckoutSessionState();
                return ['order' => $existingOrder, 'created' => false];
            }
            Toastr::warning('আপনার অর্ডারটি প্রসেস হচ্ছে, অনুগ্রহ করে একটু অপেক্ষা করুন।', 'Notice');
            return redirect()->back();
        }
    }

    /**
     * Build the cache key for a rendered form order token.
     */
    private function orderTokenCacheKey(string $token): string
    {
        return 'order_submit_token_' . sha1($token);
    }

    /**
     * Fetch a previously persisted order referenced by a cache key.
     */
    private function findCachedOrder(string $cacheKey): ?Order
    {
        $orderId = Cache::get($cacheKey);
        return $orderId ? Order::find($orderId) : null;
    }

    /**
     * Clear cart and applied coupon state after an order is persisted.
     */
    private function clearCheckoutSessionState(): void
    {
        Cart::instance('shopping')->destroy();
        Session::forget(['discount', 'coupon_id', 'coupon_code']);
    }

    /**
     * Normalize phone numbers for consistent duplicate detection across formats.
     */
    private function normalizeOrderPhone(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if (str_starts_with($digits, '88') && strlen($digits) === 13) {
            $digits = substr($digits, 2);
        }
        return $digits;
    }

    /**
     * Build a deterministic fingerprint for the current checkout cart submission.
     */
    private function buildCheckoutOrderFingerprint(Request $request): string
    {
        $cartItems = [];
        foreach (Cart::instance('shopping')->content() as $cart) {
            $cartItems[] = implode(':', [
                $cart->id,
                $cart->qty,
                $cart->price,
                (string) ($cart->options->product_size ?? ''),
                (string) ($cart->options->product_color ?? ''),
            ]);
        }
        sort($cartItems);

        return sha1(json_encode([
            'checkout',
            $this->normalizeOrderPhone($request->phone),
            trim((string) $request->address),
            (string) $request->area,
            (string) ($request->payment_method ?? ''),
            $cartItems,
        ]));
    }

    /**
     * Build a deterministic fingerprint for a campaign landing page order submission.
     */
    private function buildLandingOrderFingerprint(Request $request): string
    {
        return sha1(json_encode([
            'landing',
            $this->normalizeOrderPhone($request->phone),
            trim((string) $request->address),
            (string) $request->product_id,
            (string) max(1, (int) ($request->quantity ?: 1)),
            (string) $request->package,
            (string) $request->color,
            (string) $request->subtotal,
            (string) $request->shipping,
        ]));
    }

    /**
     * Resolve the logged-in customer or match/create a guest customer by phone.
     */
    private function resolveOrCreateOrderCustomerId(Request $request): int
    {
        if (Auth::guard('customer')->user()) {
            return (int) Auth::guard('customer')->user()->id;
        }

        $exits_customer = Customer::where('phone', $request->phone)->select('phone', 'id')->first();
        if ($exits_customer) {
            return (int) $exits_customer->id;
        }

        $password = rand(111111, 999999);
        $store = new Customer();
        $store->name = $request->name;
        $store->slug = $request->name;
        $store->phone = $request->phone;
        $store->password = bcrypt($password);
        $store->verify = 1;
        $store->status = 'active';
        $store->save();

        return (int) $store->id;
    }

    /**
     * Send an SMS order confirmation with bounded cURL timeouts outside unit tests.
     */
    private function sendOrderSmsNotification(Request $request): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $site_setting = GeneralSetting::where('status', 1)->first();
        $sms_gateway = SmsGateway::where(['status' => 1, 'order' => '1'])->first();
        if (!$sms_gateway) {
            return;
        }

        $siteName = $site_setting ? $site_setting->name : config('app.name');
        $url = "$sms_gateway->url";
        $data = [
            "api_key" => "$sms_gateway->api_key",
            "contacts" => $request->phone,
            "type" => 'text',
            "senderid" => "$sms_gateway->serderid",
            "msg" => "Dear $request->name!\r\nYour order has been successfully placed. check your customer panel on our website to know more about your order. Thank you for using $siteName"
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_exec($ch);
        curl_close($ch);
    }

    /**
     * Redirect the customer to the configured payment gateway or order confirmation page.
     */
    private function redirectAfterCheckoutOrder(Order $order, Request $request)
    {
        if ($request->payment_method == 'bkash') {
            $payment_amount = $request->paid_partial_payment_amount ?: $order->amount;
            return redirect()->route('bkash-create-payment', [
                'order_id' => $order->id,
                'amount' => $payment_amount,
                'invoice_id' => $order->invoice_id,
            ]);
        }

        if ($request->payment_method == 'shurjopay') {
            $info = [
                'currency' => "BDT",
                'amount' => $order->amount,
                'order_id' => uniqid(),
                'discsount_amount' => 0,
                'disc_percent' => 0,
                'client_ip' => $request->ip(),
                'customer_name' => $request->name,
                'customer_phone' => $request->phone,
                'email' => "customer@gmail.com",
                'customer_address' => $request->address,
                'customer_city' => $request->area,
                'customer_state' => $request->area,
                'customer_postcode' => "1212",
                'customer_country' => "BD",
                'value1' => $order->id,
            ];
            $shurjopay_service = new ShurjopayController();
            return $shurjopay_service->checkout($info);
        }

        return redirect('customer/order-success/' . $order->id);
    }

    public function orders()
    {
        $orders = Order::where('customer_id', Auth::guard('customer')->user()->id)->with('status')->latest()->get();
        return view('frontEnd.layouts.customer.orders', compact('orders'));
    }
    public function order_success($id)
    {
        $order = Order::where('id', $id)->firstOrFail();
        return view('frontEnd.layouts.customer.order_success', compact('order'));
    }
    public function invoice(Request $request)
    {
        $order = Order::where(['id' => $request->id, 'customer_id' => Auth::guard('customer')->user()->id])->with('orderdetails', 'payment', 'shipping', 'customer')->firstOrFail();
        return view('frontEnd.layouts.customer.invoice', compact('order'));
    }
    public function order_note(Request $request)
    {
        $order = Order::where(['id' => $request->id, 'customer_id' => Auth::guard('customer')->user()->id])->firstOrFail();
        return view('frontEnd.layouts.customer.order_note', compact('order'));
    }
    public function profile_edit(Request $request)
    {
        $profile_edit = Customer::where(['id' => Auth::guard('customer')->user()->id])->firstOrFail();
        $districts = District::distinct()->select('district')->get();
        $areas = District::where(['district' => $profile_edit->district])->select('area_name', 'id')->get();
        return view('frontEnd.layouts.customer.profile_edit', compact('profile_edit', 'districts', 'areas'));
    }
    public function profile_update(Request $request)
    {
        $update_data = Customer::where(['id' => Auth::guard('customer')->user()->id])->firstOrFail();

        $image = $request->file('image');
        if ($image) {
            // image with intervention
            $name =  time() . '-' . $image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(Str::slug($name));
            $uploadpath = 'public/uploads/customer/';
            $imageUrl = $uploadpath . $name;
            $img = Image::make($image->getRealPath());
            $img->encode('webp', 90);
            $width = 120;
            $height = 120;
            $img->resize($width, $height);
            $img->save($imageUrl);
        } else {
            $imageUrl = $update_data->image;
        }

        $update_data->name        =   $request->name;
        $update_data->phone       =   $request->phone;
        $update_data->email       =   $request->email;
        $update_data->address     =   $request->address;
        $update_data->district    =   $request->district;
        $update_data->area        =   $request->area;
        $update_data->image       =   $imageUrl;
        $update_data->save();

        Toastr::success('Your profile update successfully', 'Success!');
        return redirect()->route('customer.account');
    }

    public function order_track()
    {
        return view('frontEnd.layouts.customer.order_track');
    }

    public function order_track_result(Request $request)
    {
        $bengaliDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $phone = $request->phone ? str_replace($bengaliDigits, $englishDigits, trim((string)$request->phone)) : null;
        $invoice_id = $request->invoice_id ? str_replace($bengaliDigits, $englishDigits, trim((string)$request->invoice_id)) : null;

        if ($invoice_id) {
            $invoice_id = ltrim($invoice_id, '#');
        }

        $phoneVariants = [];
        if ($phone) {
            $digitsOnly = preg_replace('/[^0-9]/', '', $phone);
            if (str_starts_with($digitsOnly, '88') && strlen($digitsOnly) === 13) {
                $digitsOnly = substr($digitsOnly, 2);
            }
            if (strlen($digitsOnly) === 10 && str_starts_with($digitsOnly, '1')) {
                $digitsOnly = '0' . $digitsOnly;
            }
            $phoneVariants = array_unique(array_filter([
                $phone,
                $digitsOnly,
                '+88' . $digitsOnly,
                '88' . $digitsOnly,
            ]));
        }

        $query = DB::table('orders')
            ->leftJoin('shippings', 'orders.id', '=', 'shippings.order_id')
            ->select('orders.*', 'shippings.name as shipping_name', 'shippings.phone as shipping_phone', 'shippings.address as shipping_address', 'shippings.area as shipping_area')
            ->orderBy('orders.id', 'desc');

        if (!empty($phoneVariants) && $invoice_id) {
            $query->where('orders.invoice_id', $invoice_id)
                  ->whereIn('shippings.phone', $phoneVariants);
        } elseif (!empty($phoneVariants)) {
            $query->whereIn('shippings.phone', $phoneVariants);
        } elseif ($invoice_id) {
            $query->where('orders.invoice_id', $invoice_id);
        } else {
            Toastr::warning('অনুগ্রহ করে মোবাইল নম্বর অথবা ইনভয়েস নম্বর লিখুন।', 'তথ্য দিন');
            return redirect()->route('customer.order_track')->with('error', 'অনুগ্রহ করে মোবাইল নম্বর অথবা ইনভয়েস নম্বর লিখুন।');
        }

        $order = $query->get();

        if ($order->count() == 0) {
            Toastr::error('আপনার তথ্যের সাথে মিল রেখে কোনো অর্ডার পাওয়া যায়নি। সঠিক মোবাইল বা ইনভয়েস নম্বর দিয়ে আবার চেষ্টা করুন।', 'অর্ডার পাওয়া যায়নি');
            return redirect()->route('customer.order_track')->with('error', 'আপনার তথ্যের সাথে মিল রেখে কোনো অর্ডার পাওয়া যায়নি। সঠিক মোবাইল বা ইনভয়েস নম্বর দিয়ে আবার চেষ্টা করুন।');
        }

        return view('frontEnd.layouts.customer.tracking_result', compact('order'));
    }


    public function change_pass()
    {
        return view('frontEnd.layouts.customer.change_password');
    }

    public function password_update(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required_with:new_password|same:new_password|'
        ]);

        $customer = Customer::find(Auth::guard('customer')->user()->id);
        $hashPass = $customer->password;

        if (Hash::check($request->old_password, $hashPass)) {

            $customer->fill([
                'password' => Hash::make($request->new_password)
            ])->save();

            Toastr::success('Success', 'Password changed successfully!');
            return redirect()->route('customer.account');
        } else {
            Toastr::error('Failed', 'Old password not match!');
            return redirect()->back();
        }
    }
}
