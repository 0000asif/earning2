<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Bkash_transaction;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Cart;
use App\Models\Order;
use App\Models\Orderproduct;
use App\Models\Payment;
use Session;

class CartController extends Controller
{
    public function addtocart(Request $request)
    {
        $pid = $request->product_id;
        $cartProduct = Product::where('id', $pid)->first();

        Cart::add([
            'id' => $request->product_id,
            'name' => $cartProduct->ProductName,
            'code' => $cartProduct->ProductSku,
            'price' => $cartProduct->ProductSalePrice,
            'qty' => $request->qty,
            'image' => $cartProduct->ViewProductImage,
            'weight' => 1,
            'options' => [
                'size' => $request->size,
                'color' => $request->color,
                'image' => $cartProduct->ViewProductImage,
            ],

        ]);

        return redirect('checkout');
        // return response()->json('success',200);
    }


    public function updatecart(Request $request)
    {
        $rowId = $request->rowId;
        Cart::update($rowId, $request->qty);

        $quentity = [
            'qty' => $request->qty,
        ];
        return response()->json($quentity, 200);
    }

    public function destroy(Request $request)
    {
        Cart::remove($request->rowId);
        $olditem = count(Cart::content());
        if ($olditem == '0') {
            Cart::destroy();
            return response()->json('empty', 200);
        }
        $cartProducts = Cart::content();
        return view('webview.content.product.cartproductmodal')->with('cartProducts', $cartProducts);
    }

    public function getcartcontent()
    {
        $cartProducts = Cart::content();
        return view('webview.content.product.cartproductmodal')->with('cartProducts', $cartProducts);
    }

    public function getcheckcartcontent()
    {
        $cartProducts = Cart::content();
        return view('webview.content.product.checkcartview')->with('cartProducts', $cartProducts);
    }

    public function cartcontent()
    {
        $cartProducts = Cart::content();
        $num = count($cartProducts);
        $am = Cart::subtotal();
        $arr = ['item' => $num, 'amount' => $am];
        return response()->json($arr, 200);
    }

    public function cart()
    {
        return view('webview.content.cart.cart');
    }

    public function loadcart()
    {
        $cartProducts = Cart::content();
        return view('webview.content.cart.summery')->with('cartProducts', $cartProducts);
    }

    public function checkout()
    {
        $cartProducts = Cart::content();
        return view('webview.content.cart.checkout')->with('cartProducts', $cartProducts);
    }

    public function orderAndPayment(Request $request)
    {
        // 1. Save Order to DB (with status 'pending')
        $order = new Order();
        $order->user_id = $request->user_id ?? null;
        $order->name = $request->customerName;
        $order->phone = $request->customerPhone;
        $order->address = $request->customerAddress;
        $order->invoice_number = uniqid('inv_');
        $order->sub_total = $request->subTotal;
        $order->delivery_charge = $request->deliveryCharge;
        $order->total_amount = $order->sub_total + $order->delivery_charge;
        $order->status = 'pending';
        $order->payment_method = $request->payment_method;
        $order->save();

        // 2. Create Payment with bKash
        $bkash = new BkashService();
        $payment = $bkash->createPayment($order->total_amount, $order->invoice_number);

        if (!empty($payment['paymentID'])) {
            // 3. Save to payments table (optional but recommended)
            Payment::create([
                'payment_gateway' => 'bkash',
                'payment_id' => $payment['paymentID'],
                'invoice_number' => $order->invoice_number,
                'amount' => $order->total_amount,
                'status' => 'initiated',
            ]);

            return response()->json(['redirect_url' => $payment['bkashURL']]);
        }

        return response()->json(['error' => 'Payment initiation failed']);
    }


    public function orderAndPay(Request $request)
    {
        $products = Cart::content();

        if (!Session::has('cart') || Cart::count() == 0) {
            return response()->json(['error' => 'Cart is empty']);
        }

        // Assign admin
        $admin = Admin::whereHas('roles', fn($q) => $q->where('name', 'user'))
            ->where('status', 'Active')
            ->inRandomOrder()
            ->first() ?? Admin::findOrFail(1);

        // 1. Save Order with 'pending' status
        $order = new Order();
        $order->user_id = $request->user_id;
        $order->store_id = 1;
        $order->invoiceID = $this->uniqueID();
        $order->subTotal = $request->subTotal;
        $order->deliveryCharge = $request->deliveryCharge;
        $order->orderDate = date('Y-m-d');
        $order->status = 'pending';
        $order->admin_id = $admin->id;
        $order->save();

        // 2. Save Customer Info
        Customer::create([
            'order_id' => $order->id,
            'customerName' => $request->customerName,
            'customerPhone' => $request->customerPhone,
            'customerAddress' => $request->customerAddress,
        ]);

        // 3. Save Ordered Products
        foreach ($products as $product) {
            Orderproduct::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'productCode' => $product->code,
                'productName' => $product->name,
                'quantity' => $product->qty,
                'productPrice' => $product->price,
                'color' => $product->options['color'] != 'undefined' ? $product->options['color'] : null,
                'size' => $product->options['size'] != 'undefined' ? $product->options['size'] : null,
            ]);
        }

        // 4. Create Payment & Redirect to bKash
        $bkash = new Bkash_transaction();
        $totalAmount = $order->subTotal + $order->deliveryCharge;
        $payment = $bkash->createPayment($totalAmount, $order->invoiceID);

        if (!empty($payment['paymentID'])) {
            // Save to payments table
            Payment::create([
                'payment_gateway' => 'bkash',
                'payment_id' => $payment['paymentID'],
                'invoice_number' => $order->invoiceID,
                'amount' => $totalAmount,
                'status' => 'initiated',
            ]);

            return response()->json(['redirect_url' => $payment['bkashURL']]);
        }

        return response()->json(['error' => 'Payment initiation failed']);
    }




    public function payment()
    {
        $cartProducts = Cart::content();
        return view('webview.content.cart.payment')->with('cartProducts', $cartProducts);
    }

    public function complete()
    {
        $id = Session::get('order_id');
        $order =  Order::with([
            'orderproducts' => function ($query) {
                $query->select('id', 'order_id', 'productName', 'quantity', 'productPrice');
            },
            'admins' => function ($query) {
                $query->select('id', 'name');
            },
        ])->join('customers', 'customers.order_id', '=', 'orders.id')
            ->select('orders.*', 'customers.order_id', 'customers.customerPhone', 'customers.customerName', 'customers.customerAddress')
            ->where('orders.id', $id)
            ->first();
        return view('webview.content.cart.complete', ['order' => $order]);
    }
}