<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Paymenttype;
use Illuminate\Http\Request;
use DataTables;
use SslCommerz;

class PaymentController extends Controller
{
    public function index()
    {
        $paymenttypes = Paymenttype::where('status', 'Active')->get();
        return view('admin.content.payment.payment', ['paymenttypes' => $paymenttypes]);
    }

    public function paymentdata()
    {
        $payments = Payment::with('paymenttypes')->get();
        return Datatables::of($payments)
            ->addColumn('action', function ($payments) {
                return '<a href="#" type="button" id="editPaymentBtn" data-id="' . $payments->id . '"   class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editmainPayments" ><i class="bi bi-pencil-square"></i></a>
                <a href="#" type="button" id="deletePaymentBtn" data-id="' . $payments->id . '" class="btn btn-danger btn-sm" ><i class="bi bi-archive" ></i></a>';
            })

            ->make(true);
    }

    public function store(Request $request)
    {
        $payment = Payment::create($request->all());
        return response()->json($payment, 200);
    }


    public function edit($id)
    {
        $payment = Payment::findOrfail($id);
        return response()->json($payment, 200);
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrfail($id);
        $payment->payment_type_id = $request->payment_type_id;
        $payment->paymentNumber = $request->paymentNumber;
        $payment->save();
        return response()->json($payment, 200);
    }


    public function destroy($id)
    {
        $payment = Payment::findOrfail($id);
        $payment->delete();
        return response()->json('delete success', 200);
    }

    public function updatestatus(Request $request)
    {

        $payment = Payment::Where('id', $request->payment_id)->first();
        $payment->status = $request->status;
        $payment->save();

        return response()->json($payment, 200);
    }


    public function payment(Request $request)
    {
        $post_data = array();
        $post_data['total_amount'] = 100; // example amount
        $post_data['currency'] = "BDT";
        $post_data['tran_id'] = uniqid();

        $post_data['cus_name'] = 'Customer Name';
        $post_data['cus_email'] = 'customer@example.com';
        $post_data['cus_add1'] = 'Customer Address';
        $post_data['cus_phone'] = '017xxxxxxxx';

        $post_data['shipping_method'] = "NO";
        $post_data['product_name'] = "Demo Product";
        $post_data['product_category'] = "Ecommerce";
        $post_data['product_profile'] = "general";

        return SslCommerz::initiate($post_data, false);
    }


    public function pay(Request $request)
{
    $tran_id = uniqid(); // Unique transaction ID

    $data = [];
    $data['total_amount'] = $request->subTotal + $request->deliveryCharge;
    $data['currency'] = "BDT";
    $data['tran_id'] = $tran_id;

    // Customer info
    $data['cus_name'] = $request->customerName;
    $data['cus_email'] = 'demo@example.com'; // optional
    $data['cus_add1'] = $request->customerAddress;
    $data['cus_phone'] = $request->customerPhone;

    // Shipping and product info
    $data['shipping_method'] = "NO";
    $data['product_name'] = "Cart Products";
    $data['product_category'] = "Ecommerce";
    $data['product_profile'] = "general";

    // Optional: store order in DB before payment
    // Order::create([...]);

    return SslCommerz::initiate($data, false);
}


    public function success(Request $request)
    {
        // handle success response
        return "Payment was successful";
    }

    public function fail(Request $request)
    {
        // handle fail response
        return "Payment failed";
    }

    public function cancel(Request $request)
    {
        // handle cancel response
        return "Payment cancelled";
    }

    public function ipn(Request $request)
    {
        // handle IPN (Instant Payment Notification)
        return "IPN received";
    }

}