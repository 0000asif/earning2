@extends('admin.master')


@section('maincontent')
@section('subcss')
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.0-alpha1/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/jquery-datatables-checkboxes@1.2.13/css/dataTables.checkboxes.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection
<?php
use App\Models\Admin;
$admin = Admin::where('email', Auth::guard('admin')->user()->email)->first();
$users = Admin::whereHas('roles', function ($q) {
    $q->where('name', 'user');
})
    ->where('status', 'Active')
    ->inRandomOrder()
    ->get();
?>

<style>
    .card-box {
        background-color: #ffffff !important;
        padding: 1.5rem;
        -webkit-box-shadow: 0 1px 4px 0 rgb(0 0 0 / 10%);
        box-shadow: 0 1px 4px 0 rgb(0 0 0 / 10%);
        margin-bottom: 24px;
        border-radius: 0.25rem;
    }
</style>
<main id="main" class="main">

    <div class="pagetitle row">
        <div class="col-6">
            <h1><a href="{{ url('/admindashboard') }}">Dashboard</a></h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/admindashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Orders</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->

    <div class="row">

        @if ($admin->hasrole('user'))
            <div class="col-md-6 col-xl-2">
                <a href="{{ url('order/complain') }}">
                    <div class="widget-rounded-circle card-box order pt-1 pb-1">
                        <div class="row">
                            <div class="col-12">
                                <div class="float-left">
                                    <h3 class="text-dark mt-1 mb-0">
                                        <span id="allss">{{ App\Models\Order::get()->count() }}</span>
                                    </h3>
                                    <p class="text-muted mb-1 text-truncate">All Orders</p>
                                </div>
                            </div>
                        </div> <!-- end row-->
                    </div> <!-- end widget-rounded-circle-->
                </a>
            </div> <!-- end col-->
        @else
        @endif


        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    @if ($order->is_sent_to_courier != 1)
                        <form action="{{ route('courier.sendsteedfast') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                            <!-- Hidden Fields (needed for courier API) -->
                            <input type="hidden" name="invoice" value="{{ $order->invoiceID }}">
                            <input type="hidden" name="recipient_name" value="{{ $customer->customerName }}">
                            <input type="hidden" name="recipient_phone" value="{{ $customer->customerPhone }}">
                            <input type="hidden" name="recipient_address"
                                value="{{ $customer->customerAddress . ', ' . $customer->division . ', ' . $customer->district . ', ' . $customer->upazila }}">
                            <input type="hidden" name="cod_amount"
                                value="{{ $order->payment_status == 'paid' ? '0.00' : number_format($order->deliveryCharge + $order->subTotal, 2, '.', '') }}">

                            <input type="hidden" name="note" value="N/A">

                            <div class="card">
                                <div class="card-header">
                                    <strong>Product Info</strong>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Color</th>
                                                <th>Size</th>
                                                <th>Code</th>
                                                <th>Product Name</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->products as $product)
                                                <tr>
                                                    <td>
                                                        <input type="text" class="form-control"
                                                            value="{{ $product->color }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control"
                                                            value="{{ $product->size }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control"
                                                            value="{{ $product->productCode }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control"
                                                            value="{{ $product->productName }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control"
                                                            value="{{ $product->quantity }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control"
                                                            value="{{ $product->productPrice }}" readonly>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <div class="row mt-4">
                                        <div class="col-md-6 offset-md-3">
                                            <div class="form-group">
                                                <label>Sub Total</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $order->subTotal }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label>Delivery</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $order->deliveryCharge }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label>Discount</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $order->discountCharge }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label>Payment</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $order->paymentAmount }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label>Total</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $order->deliveryCharge + $order->subTotal }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-block btn-primary">
                                        <i class="fa fa-save"></i> Send to Courier
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="card">
                            <div class="card-body text-center">
                                <button class="btn btn-info btn-sm" disabled>Couriered Already</button>
                            </div>
                        </div>
                    @endif



                </div>
            </div>
        </div>
    </div>
</main>


@endsection
