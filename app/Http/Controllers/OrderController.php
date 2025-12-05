<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Orderproduct;
use App\Models\Comment;
use App\Models\Product;
use DB;
use App\Models\Admin;
use Cart;
use Session;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class OrderController extends Controller
{

    public function pressorder(Request $request)
    {
        $products = Cart::content();

        if (!Session::has('cart')) {
            return redirect('/empty-cart');
        } elseif (Cart::count() == 0) {
            return redirect('/empty-cart');
        } else {
            $admin = Admin::whereHas('roles', function ($q) {
                $q->where('name', 'user');
            })->where('status', 'Active')->inRandomOrder()->first();

            $order = new Order();
            $order->user_id = $request->user_id;
            $order->store_id = 1;
            $order->invoiceID = $this->uniqueID();
            $order->subTotal = $request->subTotal;
            $order->deliveryCharge = $request->deliveryCharge;
            $order->orderDate = date('Y-m-d');
            $order->customerNote = '';
            if (isset($admin)) {
                $order->admin_id = $admin->id;
            } else {
                $admin = Admin::findOrfail(1);
                $order->admin_id = $admin->id;
            }
            $result = $order->save();
            if ($result) {
                $customer = new Customer();
                $customer->order_id = $order->id;
                $customer->division = $request->division;
                $customer->district  = $request->district;
                $customer->upazila = $request->upazila;
                $customer->customerName = $request->customerName;
                $customer->customerPhone = $request->customerPhone;
                $customer->customerAddress = $request->customerAddress;
                $customer->save();
                foreach ($products as $product) {
                    $orderProducts = new Orderproduct();
                    $orderProducts->order_id = $order->id;
                    $orderProducts->product_id = $product->id;
                    $orderProducts->productCode = $product->code ?? rand(0000, 9999);
                    if ($product->options['color'] == 'undefined') {
                    } else {
                        $orderProducts->color = $product->options['color'];
                    }

                    if ($product->options['size'] == 'undefined') {
                    } else {
                        $orderProducts->size = $product->options['size'];
                    }

                    $orderProducts->productName = $product->name;
                    $orderProducts->quantity = $product->qty;
                    $orderProducts->productPrice = $product->price;
                    $orderProducts->save();
                }

                $notification = new Comment();
                $notification->order_id = $order->id;
                $notification->comment =  $order->invoiceID . ' Order Has Been Created for ' . $admin->name;
                $notification->admin_id = $order->admin_id;
                $notification->save();
                Cart::destroy();
                // Session::put('ordersubtotal', $request->subTotal);
                // Session::put('orderdeliverycharge', $request->deliveryCharge);
                // Session::put('order_id', $order->id);
                if ($request->payment_type == 1) {
                    // Store order details in session
                    Session::put('order_id', $order->id);
                    Session::put('invoiceID', $order->invoiceID);

                    // Redirect to Aamarpay
                    // return $this->initiateAamarpayPayment($order, $request);
                    $amn = $order->subTotal + $order->deliveryCharge;
                    $this->paynow($request, $amn, $order->id);
                } else {
                    toastr()->success("Your order successfully done", "Congratulations");
                    return redirect('/order-received');
                }
            } else {
                Customer::where('order_id', '=', $order->id)->delete();
                Orderproduct::where('order_id', '=', $order->id)->delete();
                Comment::where('order_id', '=', $order->id)->delete();
                Order::where('id', '=', $order->id)->delete();
                $response['status'] = 'failed';
                $response['message'] = 'Unsuccessful to press order';
            }
        }
    }

    // private function initiateAamarpayPayment($order, $request)
    // {
    //     $paymentData = [
    //         'store_id'      => env('AAMARPAY_STORE_ID'),
    //         'signature_key' => env('AAMARPAY_SIGNATURE_KEY'),
    //         'amount'        => $order->subTotal + $order->deliveryCharge,
    //         'currency'      => 'BDT',
    //         'tran_id'       => $order->invoiceID,
    //         'success_url'   => route('payment.success'),
    //         'fail_url'      => route('payment.fail'),
    //         'cancel_url'    => route('payment.cancel'),
    //         'cus_name'      => $request->customerName ?? 'Test User',
    //         'cus_email'     => 'test@example.com',
    //         'cus_phone'     => $request->customerPhone ?? '01700000000',
    //         'desc'          => 'Order payment',
    //         'type'          => 'json'
    //     ];

    //     $response = Http::withHeaders([
    //         'Content-Type' => 'application/json'
    //     ])->post('https://sandbox.aamarpay.com/jsonpost.php', $paymentData);
    //     //  https: //secure.aamarpay.com (for live)



    //     $decoded = json_decode($response->body(), true);



    //     if (isset($decoded['payment_url'])) {
    //         return redirect()->away($decoded['payment_url']);
    //     }

    //     \Log::error('Aamarpay error', [
    //         'response' => $response->body(),
    //         'data_sent' => $paymentData
    //     ]);

    //     return redirect()->back()->with('error', 'Payment could not be initiated. Please try again.');
    // }

    public function paynow($request, $amn, $id)
    {
        // if(setting('amode')=='2' ){
        $url = 'https://secure.aamarpay.com/request.php';
        // }else{
        // $url = 'https://sandbox.aamarpay.com/request.php';
        // }

        $fields = array(
            'store_id' => env('AAMARPAY_STORE_ID'), //store id will be aamarpay,  contact integration@aamarpay.com for test/live id
            'amount' => $amn, //transaction amount
            'payment_type' => 'VISA', //no need to change
            'currency' => 'BDT',  //currenct will be USD/BDT
            'tran_id' => rand(1111111, 9999999), //transaction id must be unique from your end
            'cus_name' =>  $request->customerName ?? 'Test User',  //customer name
            'cus_email' =>  'test@gmail.com', //customer email address
            'cus_add1' => $request->address,  //customer address
            'cus_add2' => $request->address, //customer address
            'cus_city' =>  $request->city,  //customer city
            'cus_state' =>  $request->city,  //state
            'cus_postcode' => $request->postcode, //postcode or zipcode
            'cus_country' => 'Bangladesh',  //country
            'cus_phone' => $request->customerPhone, //customer phone number
            'cus_fax' => 'Not¬Applicable',  //fax
            'ship_name' => $request->customerName ?? 'Test User', //ship name
            'ship_add1' => $request->address,  //ship address
            'ship_add2' => $request->address,
            'ship_city' => $request->district,
            'ship_state' => $request->district,
            'ship_postcode' => '1212',
            'ship_country' => 'Bangladesh',
            'desc' => 'Product Purches',
            'success_url' => route('success'), //your success route
            'fail_url' => route('fail'), //your fail route
            'cancel_url' => 'http://localhost/foldername/cancel.php', //your cancel url
            'opt_a' => $id,  //optional paramter
            'opt_b' => '',
            'opt_c' => '',
            'opt_d' => '',
            'signature_key' => env('AAMARPAY_SIGNATURE_KEY')
        ); //signature key will provided aamarpay, contact integration@aamarpay.com for test/live signature key

        $fields_string = http_build_query($fields);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        curl_setopt($ch, CURLOPT_URL, $url);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $url_forward = str_replace('"', '', stripslashes(curl_exec($ch)));
        curl_close($ch);

        $this->redirect_to_merchant($url_forward);
    }

    function redirect_to_merchant($url)
    {

?>
        <html xmlns="http://www.w3.org/1999/xhtml">

        <head>
            <script type="text/javascript">
                function closethisasap() {
                    document.forms["redirectpost"].submit();
                }
            </script>
        </head>

        <body onLoad="closethisasap();">
            <?php
            // if(setting('amode')=='2' ){
            $base = 'https://secure.aamarpay.com/';
            // }else{
            // $base = 'https://sandbox.aamarpay.com/';
            // }
            ?>
            <form name="redirectpost" method="post" action="<?php echo $base . $url; ?>"></form>

        </body>

        </html>
<?php

    }

    public function success(Request $request)
    {
        $order_id = $request->opt_a;
        $order = Order::find($order_id);
        $order->payment_status = 'paid';
        // $order->pay_date=date('m/d/y');
        $order->transaction_id = $request->tran_id;
        $order->save();

        toastr()->success("Your order successfully done", "Congratulations");
        return redirect('/order-received');
    }

    public function fail(Request $request)
    {
        toastr()->success("Your order  Placed But Payment fail", "Warning");
        return redirect('/checkout');
    }
    // private function initiateAamarpayPayment($order, $request)
    // {
    //     $paymentData = [
    //         'store_id'      => env('AAMARPAY_STORE_ID'),
    //         'signature_key' => env('AAMARPAY_SIGNATURE_KEY'),
    //         'amount'        => $order->subTotal + $order->deliveryCharge,
    //         'currency'      => 'BDT',
    //         'tran_id'       => $order->invoiceID,
    //         'success_url'   => route('payment.success'),
    //         'fail_url'      => route('payment.fail'),
    //         'cancel_url'    => route('payment.cancel'),
    //         'cus_name'      => $request->customerName,
    //         'cus_email'     => 'test@example.com', // Aamarpay requires this
    //         'cus_phone'     => $request->customerPhone,
    //         'desc'          => 'Order payment',
    //         'type'          => 'json'
    //     ];

    //     $response = Http::asForm()->post('https://sandbox.aamarpay.com/jsonpost.php', $paymentData);

    //     if (isset($response['payment_url'])) {
    //         return redirect()->away($response['payment_url']);
    //     }

    //     return redirect()->back()->with('error', 'Payment could not be initiated. Please try again.');
    // }



    public function paymentSuccess(Request $request)
    {
        \Log::info('Aamarpay Success Callback', $request->all());

        // Transaction ID from Aamarpay (you can also use 'mer_txnid' or 'opt_a' if set)
        $invoiceID = $request->input('mer_txnid'); // This is your Order's invoiceID
        $payAmount = $request->input('amount'); // Paid amount from Aamarpay

        $order = Order::where('invoiceID', $invoiceID)->first();

        if ($order) {
            $order->payment_status = 'Paid';
            $order->payment_type_id = 'Aamarpay';
            $order->paymentAmount = $payAmount;
            $order->save();

            toastr()->success('Payment Successful', 'Thank you!');
            // return view('payment.success', compact('order'));
            return redirect('/order-received');
        }

        return redirect('/')->with('error', 'Order not found.');
    }


    public function paymentFail(Request $request)
    {
        toastr()->error('Payment Failed');
        return redirect('/checkout');
    }

    public function paymentCancel(Request $request)
    {
        toastr()->warning('Payment Cancelled');
        return redirect('/checkout');
    }




    // public function pressorder(Request $request)
    // {
    //     $products = Cart::content();

    //     if (!Session::has('cart') || Cart::count() == 0) {
    //         return redirect('/empty-cart');
    //     }

    //     $admin = Admin::whereHas('roles', function ($q) {
    //         $q->where('name', 'user');
    //     })
    //     ->where('status', 'Active')
    //     ->inRandomOrder()
    //     ->first();

    //     // Fallback to admin with ID 1 if none found
    //     if (!$admin) {
    //         $admin = Admin::findOrFail(1);
    //     }


    //     $order = new Order();
    //     $order->user_id = $request->user_id;
    //     $order->store_id = 1;
    //     $order->invoiceID = $this->uniqueID();
    //     $order->subTotal = $request->subTotal;
    //     $order->deliveryCharge = $request->deliveryCharge;
    //     $order->orderDate = date('Y-m-d');
    //     $order->customerNote = '';

    //     $order->admin_id = $admin ? $admin->id : Admin::findOrFail(1)->id;

    //     if ($order->save()) {

    //         $customer = new Customer();
    //         $customer->order_id = $order->id;
    //         $customer->customerName = $request->customerName;
    //         $customer->customerPhone = $request->customerPhone;
    //         $customer->customerAddress = $request->customerAddress;
    //         $customer->save();

    //         foreach ($products as $product) {
    //             $orderProduct = new Orderproduct();
    //             $orderProduct->order_id = $order->id;
    //             $orderProduct->product_id = $product->id;
    //             $orderProduct->productCode = $product->code;

    //             if ($product->options['color'] != 'undefined') {
    //                 $orderProduct->color = $product->options['color'];
    //             }

    //             if ($product->options['size'] != 'undefined') {
    //                 $orderProduct->size = $product->options['size'];
    //             }

    //             $orderProduct->productName = $product->name;
    //             $orderProduct->quantity = $product->qty;
    //             $orderProduct->productPrice = $product->price;
    //             $orderProduct->save();
    //         }

    //         $notification = new Comment();
    //         $notification->order_id = $order->id;
    //         $notification->comment = $order->invoiceID . ' Order Has Been Created for ' . $admin->name;
    //         $notification->admin_id = $order->admin_id;
    //         $notification->save();


    //         $orderId = $order->invoiceID;
    //         $totalAmount = $order->subTotal + $order->deliveryCharge;

    //         // 🔐 Sandbox credentials (from SSLCommerz dev portal)
    //         $store_id = env('SSLCZ_STORE_ID', 'your_store_id');
    //         $store_passwd = env('SSLCZ_STORE_PASSWORD', 'your_store_password');
    //         $is_live = env('SSLCZ_IS_SANDBOX', false) === false ? true : false;


    //         $ssl_url = $is_live
    // ? "https://securepay.sslcommerz.com/gwprocess/v4/api.php"
    // : "https://sandbox.sslcommerz.com/gwprocess/v4/api.php";


    //         $post_data = [
    //             'store_id' => $store_id,
    //             'store_passwd' => $store_passwd,
    //             'total_amount' => $totalAmount,
    //             'currency' => "BDT",
    //             'tran_id' => $orderId,
    //             'success_url' => route('ssl.success'),
    //             'fail_url' => route('ssl.fail'),
    //             'cancel_url' => route('ssl.cancel'),
    //             'cus_name' => $request->customerName,
    //             'cus_email' => 'demo@example.com',
    //             'cus_add1' => $request->customerAddress,
    //             'cus_phone' => $request->customerPhone,
    //             'shipping_method' => "NO",
    //             'cus_city'=>"Sirajganj",
    //             'cus_country'=>"bangladesh",
    //             'product_name' => "Cart Products",
    //             'product_category' => "Ecommerce",
    //             'product_profile' => "general"
    //         ];
    //         // $response = Http::asForm()->post($ssl_url, $post_data);

    //         // // Step A: Check if request failed
    //         // if ($response->failed()) {
    //         //     Log::error('SSLCommerz HTTP failed', [
    //         //         'status' => $response->status(),
    //         //         'body' => $response->body(),
    //         //     ]);
    //         //     dd('SSL HTTP error – check logs');
    //         // }

    //         // // Step B: Dump the JSON response
    //         // $result = $response->json();
    //         // dd('SSLCommerz response', $result);

    //         $response = Http::asForm()->post($ssl_url, $post_data);

    //         $result = $response->json();

    //         if (isset($result['GatewayPageURL'])) {
    //             return redirect($result['GatewayPageURL']);
    //         } else {
    //             return redirect()->back()->with('error', 'SSLCommerz payment initialization failed.');
    //         }
    //     }
    // }

    // public function sslSuccess(Request $request)
    // {
    //     if ($request->status === 'VALID') {
    //         $order = Order::where('invoiceID', $request->tran_id)->first();

    //         if ($order) {
    //             $order->payment_status = 'Paid';
    //             $order->transaction_id = $request->val_id;
    //             $order->save();

    //             // ✅ Restore post-payment logic here
    //             Cart::destroy();
    //             Session::put('ordersubtotal', $order->subTotal);
    //             Session::put('orderdeliverycharge', $order->deliveryCharge);
    //             Session::put('order_id', $order->id);

    //             toastr()->success('Payment successful!', 'Order Confirmed', [
    //                 'positionClass' => 'toast-top-center'
    //             ]);

    //             return redirect('order-received');
    //         }
    //     }

    //     return redirect()->back()->with('error', 'Payment verification failed.');
    // }


    // public function sslFail(Request $request)
    // {
    //     toastr()->error('Payment failed.');
    //     return redirect('/checkout');
    // }

    // public function sslCancel(Request $request)
    // {
    //     toastr()->warning('Payment cancelled.');
    //     return redirect('/checkout');
    // }



    public function uniqueID()
    {
        $lastOrder = Order::latest('id')->first();
        if ($lastOrder) {
            $orderID = $lastOrder->id + 1;
        } else {
            $orderID = 1;
        }

        return 'BG77' . $orderID;
    }

    public function updatepaymentmethood(Request $request)
    {
        $order = Order::where('id', $request->order_id)->first();
        $order->Payment = $request->payment_option;
        $order->update();
        Session::put('successfulor', 'successfulor');
        return redirect('order/complete');
    }

    public function getorder()
    {
        $from = date('Y-m-d' . ' 00:00:00', time()); //need a space after dates.
        $to = date('Y-m-d' . ' 24:60:60', time());


        $now = Carbon::now();
        $yesterday = Carbon::now()->subDays(5);

        $orders = DB::table('orders')->orderBy('id', 'DESC')->whereBetween('created_at', [$yesterday, $now])->take(200)->get();

        $orders->map(function ($order) {
            $order->products = DB::table('orderproducts')
                ->leftjoin('products', 'orderproducts.product_id', '=', 'products.id')
                ->where('orderproducts.order_id', $order->id)->select('products.*', 'orderproducts.*')->get();
            return $order;
        });

        $orders->map(function ($order) {
            $order->customers = DB::table('customers')->where('customers.order_id', $order->id)->select('customers.id', 'customers.order_id', 'customers.customerName', 'customers.customerPhone', 'customers.customerAddress')->get();
            return $order;
        });

        return response()->json($orders, 201);
    }

    public function getproduct()
    {
        $products = Product::select('id', 'ProductName', 'ProductSlug', 'ProductSku', 'ProductRegularPrice', 'ProductSalePrice', 'ProductImage', 'ViewProductImage', 'status')->where('status', 'Active')->get();
        $response = [
            'status' => 's',
            'products' => $products,
        ];
        return $products;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function destroy(Order $order)
    {
        //
    }
}
