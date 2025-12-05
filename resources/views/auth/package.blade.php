@extends('webview.master')

@section('title', 'Package Checkout')


@php
    $setting = App\Models\Setting::first();
    $basicinfo = App\Models\Basicinfo::first();
@endphp
@if ($setting->maintain_mode == 1)
    @section('maincontent')
        <style>
            .body {
                background: linear-gradient(135deg, #1f1c2c, #928DAB);
                color: #fff;
                font-family: 'Poppins', sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                text-align: center;
            }

            .maintenance-container {
                max-width: 600px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 20px;
                padding: 50px 30px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(8px);
            }

            .maintenance-container img {
                width: 150px;
                height: auto;
                margin-bottom: 20px;
            }

            h1 {
                font-size: 2.2rem;
                font-weight: 700;
                margin-bottom: 15px;
                color: #fff;
            }

            p {
                font-size: 1rem;
                line-height: 1.6;
                color: #ddd;
                margin-bottom: 25px;
            }

            .spinner {
                width: 50px;
                height: 50px;
                border: 4px solid rgba(255, 255, 255, 0.3);
                border-top: 4px solid #fff;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 20px;
            }

            @keyframes spin {
                0% {
                    transform: rotate(0deg);
                }

                100% {
                    transform: rotate(360deg);
                }
            }

            .contact-info {
                font-size: 0.9rem;
                color: #bbb;
            }

            .contact-info a {
                color: #fff;
                text-decoration: underline;
            }

            @media (max-width: 600px) {
                .maintenance-container {
                    padding: 30px 20px;
                }

                h1 {
                    font-size: 1.8rem;
                }
            }
        </style>

        <div class="body">
            <div class="maintenance-container">
                <img src="{{ asset('images/maintenance.png') }}" alt="Maintenance Mode">
                <div class="spinner"></div>
                <h1>We’re Under Maintenance</h1>
                <p>Our website is currently undergoing scheduled maintenance.<br>
                    We’ll be back shortly. Thank you for your patience!</p>

                <div class="contact-info">
                    <p>Need immediate help? Contact us at <a
                            href="mailto:{{ $basicinfo->email }}">{{ $basicinfo->email }}</a>
                        <br>
                    </p>
                </div>
            </div>
        </div>
    @endsection
@else
    @section('maincontent')
        <style>
            .profile-image-container {
                width: 150px;
                height: 150px;
                border-radius: 50%;
                overflow: hidden;
                margin: 0 auto;
                border: 3px solid #eee;
                position: relative;
            }

            .profile-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .profile-upload-btn {
                position: absolute;
                bottom: 10px;
                right: 5px;
                background: #4e73df;
                color: white;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }

            .profile-upload-btn input {
                display: none;
            }

            .profile-card {
                border-radius: 10px;
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            }

            .profile-menu-item {
                padding: 12px 15px;
                border-bottom: 1px solid #f1f1f1;
                transition: all 0.3s;
            }

            .profile-menu-item:hover {
                background-color: #f8f9fa;
            }

            .profile-menu-item.active {
                background-color: #4e73df;
                color: white;
            }

            .profile-menu-item i {
                margin-right: 10px;
                width: 20px;
                text-align: center;
            }

            .stat-card {
                border-radius: 8px;
                padding: 20px;
                text-align: center;
                color: white;
                margin-bottom: 20px;
                transition: transform 0.3s;
            }

            .stat-card:hover {
                transform: translateY(-5px);
            }

            .stat-card i {
                font-size: 30px;
                margin-bottom: 15px;
            }

            .form-label {
                font-weight: 600;
                color: #5a5c69;
            }

            .required-field::after {
                content: "*";
                color: red;
                margin-left: 4px;
            }
        </style>
        <style>
            :root {
                --primary: #4e73df;
                --secondary: #6c757d;
                --success: #1cc88a;
                --info: #36b9cc;
                --warning: #f6c23e;
                --danger: #e74a3b;
                --light: #f8f9fc;
            }

            body {
                background-color: #f8f9fc;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .checkout-container {
                max-width: 1200px;
                margin: 0 auto;
            }

            .checkout-card {
                border-radius: 10px;
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
                border: none;
                margin-bottom: 30px;
            }

            .checkout-header {
                background: linear-gradient(135deg, var(--primary), #2a4cbf);
                color: white;
                border-radius: 10px 10px 0 0;
                padding: 20px;
            }

            .package-summary {
                background-color: white;
                border-radius: 8px;
                padding: 20px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }

            .package-icon {
                width: 60px;
                height: 60px;
                background: var(--primary);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 24px;
                margin-right: 15px;
            }

            .form-section {
                background-color: white;
                border-radius: 8px;
                padding: 25px;
                margin-bottom: 20px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }

            .section-title {
                color: var(--primary);
                border-bottom: 2px solid #f1f1f1;
                padding-bottom: 10px;
                margin-bottom: 20px;
                font-weight: 600;
            }

            .payment-method {
                border: 2px solid #e9ecef;
                border-radius: 8px;
                padding: 15px;
                margin-bottom: 15px;
                cursor: pointer;
                transition: all 0.3s;
            }

            .payment-method:hover {
                border-color: var(--primary);
                background-color: #f8f9fe;
            }

            .payment-method.selected {
                border-color: var(--primary);
                background-color: #f0f4ff;
            }

            .payment-icon {
                font-size: 24px;
                margin-right: 10px;
                color: var(--primary);
            }

            .summary-item {
                display: flex;
                justify-content: space-between;
                margin-bottom: 12px;
                padding-bottom: 12px;
                border-bottom: 1px solid #f1f1f1;
            }

            .summary-total {
                font-weight: 700;
                font-size: 1.2rem;
                color: var(--primary);
                border-top: 2px solid #f1f1f1;
                padding-top: 15px;
                margin-top: 10px;
            }

            .btn-checkout {
                background: linear-gradient(135deg, var(--primary), #2a4cbf);
                color: white;
                border: none;
                padding: 12px 30px;
                font-size: 1.1rem;
                font-weight: 600;
                border-radius: 8px;
                width: 100%;
                transition: all 0.3s;
            }

            .btn-checkout:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
            }

            .security-badge {
                background-color: #f8f9fe;
                border-radius: 8px;
                padding: 15px;
                text-align: center;
                margin-top: 20px;
            }

            .user-info-card {
                background-color: white;
                border-radius: 8px;
                padding: 20px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }

            .user-avatar {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                object-fit: cover;
                border: 3px solid var(--primary);
                margin: 0 auto 15px;
                display: block;
            }

            .info-item {
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px solid #f1f1f1;
            }

            .info-label {
                font-weight: 600;
                color: var(--dark);
            }

            .info-value {
                color: var(--secondary);
            }

            .required-field::after {
                content: "*";
                color: red;
                margin-left: 4px;
            }

            .form-control:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            }

            .form-label {
                font-weight: 600;
                color: var(--dark);
            }
        </style>

        <div class="outer-top-xs outer-bottom-xs">
            <div class="container pt-4 mt-4">

                <div class="row">

                    <div class="col-lg-12">
                        <div class="p-2 pt-0">
                            <div class="checkout-container">
                                <!-- Checkout Header -->
                                <div class="checkout-card">
                                    <div class="checkout-header text-center">
                                        <h2 class="mb-3"><i class="fas fa-shopping-cart me-2"></i>Package Checkout</h2>
                                        <p class="mb-0">Complete your purchase by providing payment information</p>
                                    </div>
                                    <h4 class="text-success p-4 text-start" style="display: flex; justify-content: center;">
                                        Package Rule And
                                        Terms</h4>
                                    <p class=" p-4 border">
                                        {!! nl2br($package->content) !!}
                                    </p>

                                    <div class="card-body p-4">
                                        <form id="packageForm">
                                            <div class="row">
                                                <!-- Left Column: User Info & Payment Details -->
                                                <div class="col-lg-8">
                                                    <!-- User Information Section -->
                                                    <div class="form-section">
                                                        <h4 class="section-title"><i
                                                                class="fas fa-user-circle me-2"></i>Your Information</h4>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label for="fullName" class="form-label required-field">Full
                                                                    Name</label>
                                                                <input type="text" class="form-control" id="fullName"
                                                                    value="{{ Auth::user()->name }}" readonly>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label for="email"
                                                                    class="form-label required-field">Email Address</label>
                                                                <input type="email" class="form-control" id="email"
                                                                    value="{{ Auth::user()->email }}" readonly>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label for="phone"
                                                                    class="form-label required-field">Phone Number</label>
                                                                <input type="tel" class="form-control" id="phone"
                                                                    value="{{ Auth::user()->phone }}"
                                                                    placeholder="Enter your phone number" required>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <!-- Payment Method Section -->
                                                    <div class="form-section">
                                                        <h4 class="section-title"><i
                                                                class="fas fa-credit-card me-2"></i>Payment Method</h4>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <div class="payment-method" data-method="bkash">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="payment-icon">
                                                                            <i class="fas fa-mobile-alt"></i>
                                                                        </div>
                                                                        <div>
                                                                            <h5 class="mb-1">bKash</h5>
                                                                            <p class="mb-0 text-muted">Pay via bKash mobile
                                                                                banking</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <p class="badge badge-danger bg-success" id="bkash">Sent
                                                                    Taka {{ $setting->bkash }} This
                                                                    Number</p>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <div class="payment-method" data-method="nagad">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="payment-icon">
                                                                            <i class="fas fa-wallet"></i>
                                                                        </div>
                                                                        <div>
                                                                            <h5 class="mb-1">Nagad</h5>
                                                                            <p class="mb-0 text-muted">Pay via Nagad mobile
                                                                                banking</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <p class="badge badge-danger bg-success" id="nagad">Sent
                                                                    Taka {{ $setting->nagad }} This
                                                                    Number</p>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <div class="payment-method" data-method="rocket">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="payment-icon">
                                                                            <i class="fas fa-rocket"></i>
                                                                        </div>
                                                                        <div>
                                                                            <h5 class="mb-1">Rocket</h5>
                                                                            <p class="mb-0 text-muted">Pay via DBBL Rocket
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <p class="badge badge-danger bg-success" id="rocket">Sent
                                                                    Taka {{ $setting->rocket }} This
                                                                    Number</p>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <div class="payment-method" data-method="bank">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="payment-icon">
                                                                            <i class="fas fa-university"></i>
                                                                        </div>
                                                                        <div>
                                                                            <h5 class="mb-1">Bank Transfer</h5>
                                                                            <p class="mb-0 text-muted">Direct bank transfer
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <p class="badge badge-danger bg-success" id="bank">Sent
                                                                    Taka {{ $setting->bank_account }}
                                                                    This
                                                                    Number</p>
                                                            </div>

                                                            @php
                                                                $user = Auth::user();
                                                                $balance = DB::table('user_transactions')
                                                                    ->where('user_id', $user->id)
                                                                    ->orWhere('referral_id', $user->id)
                                                                    ->select(
                                                                        DB::raw(
                                                                            'SUM(debit) as debit, SUM(credit) as credit',
                                                                        ),
                                                                    )
                                                                    ->first();

                                                                $balance = $balance->credit - $balance->debit;
                                                            @endphp

                                                            @if ($balance >= $package->base_price)
                                                                <div class="col-md-6 mb-3">
                                                                    <div class="payment-method" data-method="wallet">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="payment-icon">
                                                                                <i class="fa-solid fa-wallet"></i>
                                                                            </div>
                                                                            <div>
                                                                                <h5 class="mb-1">My Wallet</h5>
                                                                                <p class="mb-0 text-muted">Direct My Wallet
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <p class="badge badge-danger bg-danger">Your Wallet Have
                                                                    Insufficient Balance. Wallet is not
                                                                    Active Now
                                                                </p>
                                                            @endif

                                                        </div>

                                                        <!-- Payment Details (Dynamic based on selection) -->
                                                        <div id="paymentDetails" class="mt-4">
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3">
                                                                    <label for="transactionId"
                                                                        class="form-label required-field">Transaction
                                                                        ID</label>
                                                                    <input type="text" class="form-control"
                                                                        id="transactionId"
                                                                        placeholder="Enter transaction ID" required>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label for="senderNumber"
                                                                        class="form-label required-field">Sender
                                                                        Number</label>
                                                                    <input type="text" class="form-control"
                                                                        id="senderNumber"
                                                                        placeholder="Enter your mobile number" required>
                                                                </div>
                                                                <div class="col-12 mb-3">
                                                                    <label for="paymentNote" class="form-label">Payment
                                                                        Note (Optional)</label>
                                                                    <textarea class="form-control" id="paymentNote" rows="2"
                                                                        placeholder="Add any additional note about your payment"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right Column: Order Summary & User Info -->
                                                <div class="col-lg-4">
                                                    <!-- Package Summary -->
                                                    <div class="package-summary mb-4">
                                                        <h4 class="section-title"><i class="fas fa-box me-2"></i>Package
                                                            Details</h4>
                                                        @if (isset($package))
                                                            <div class="d-flex align-items-center mb-4">
                                                                <div class="package-icon">
                                                                    <i class="fas fa-cube"></i>
                                                                </div>
                                                                <div>
                                                                    <h5 class="mb-1">{{ $package->name }}</h5>
                                                                </div>
                                                            </div>

                                                            <div class="summary-item">
                                                                <span>Base Price:</span>
                                                                <span>৳ {{ number_format($package->base_price, 2) }}</span>
                                                            </div>
                                                            <div class="summary-item">
                                                                <span>Daily Profit:</span>
                                                                <span>৳ {{ $package->daily_profit }}</span>
                                                            </div>
                                                            <div class="summary-item">
                                                                <span>Withdraw Amount:</span>
                                                                <span>৳
                                                                    {{ number_format($package->withdraw_amount, 2) }}</span>
                                                            </div>
                                                            <div class="summary-item">
                                                                <span>Referral Bonus:</span>
                                                                <span>{{ $package->referral_bonus }}%</span>
                                                            </div>
                                                            <div class="summary-item">
                                                                <span>Task Limit:</span>
                                                                <span>{{ $package->task_limit }}</span>
                                                            </div>
                                                            <div class="summary-item summary-total">
                                                                <span>Total Amount:</span>
                                                                <span>৳ {{ number_format($package->base_price, 2) }}</span>
                                                            </div>
                                                        @else
                                                            <p class="text-danger">Package information not available.</p>
                                                        @endif
                                                    </div>


                                                    <!-- Checkout Action -->
                                                    <div class="mt-4">
                                                        <button type="submit" class="btn btn-checkout"
                                                            id="completePurchase">
                                                            <i class="fas fa-lock me-2"></i>Complete Purchase
                                                        </button>

                                                        <div class="security-badge">
                                                            <i class="fas fa-shield-alt text-success me-2"></i>
                                                            <span class="text-muted">Secure Encrypted Payment</span>
                                                        </div>

                                                        <div class="text-center mt-3">
                                                            <a href="{{ route('dashboard') }}"
                                                                class="text-decoration-none">
                                                                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Payment method selection
                const paymentMethods = document.querySelectorAll('.payment-method');
                paymentMethods.forEach(method => {
                    method.addEventListener('click', function() {
                        // Remove selected class from all methods
                        paymentMethods.forEach(m => m.classList.remove('selected'));
                        // Add selected class to clicked method
                        this.classList.add('selected');

                        // Update payment details based on selection
                        const methodType = this.getAttribute('data-method');
                        updatePaymentDetails(methodType);
                    });
                });

                // Function to update payment details based on selected method
                function updatePaymentDetails(method) {
                    const transactionIdInput = document.getElementById('transactionId');
                    const senderNumberInput = document.getElementById('senderNumber');
                    const bkash = document.getElementById('bkash');
                    const nagad = document.getElementById('nagad');
                    const rocket = document.getElementById('rocket');
                    const bank = document.getElementById('bank');

                    // Update placeholders based on payment method
                    switch (method) {
                        case 'bkash':
                            transactionIdInput.placeholder = 'Enter bKash Transaction ID';
                            senderNumberInput.placeholder = 'Your bKash Number';
                            bkash.style.display = 'block';
                            nagad.style.display = 'none';
                            rocket.style.display = 'none';
                            bank.style.display = 'none';
                            break;
                        case 'nagad':
                            transactionIdInput.placeholder = 'Enter Nagad Transaction ID';
                            senderNumberInput.placeholder = 'Your Nagad Number';
                            bkash.style.display = 'none';
                            nagad.style.display = 'block';
                            rocket.style.display = 'none';
                            bank.style.display = 'none';
                            break;
                        case 'rocket':
                            transactionIdInput.placeholder = 'Enter Rocket Transaction ID';
                            senderNumberInput.placeholder = 'Your Rocket Number';
                            bkash.style.display = 'none';
                            nagad.style.display = 'none';
                            rocket.style.display = 'block';
                            bank.style.display = 'none';
                            break;
                        case 'wallet':
                            transactionIdInput.placeholder = 'Enter a Transaction ID';
                            senderNumberInput.placeholder = 'Your Phone Number';
                            bkash.style.display = 'none';
                            nagad.style.display = 'none';
                            rocket.style.display = 'none';
                            bank.style.display = 'none';
                            break;
                        case 'bank':
                            transactionIdInput.placeholder = 'Enter Bank Transaction ID';
                            senderNumberInput.placeholder = 'Your Account Number';
                            bkash.style.display = 'none';
                            nagad.style.display = 'none';
                            rocket.style.display = 'none';
                            bank.style.display = 'block';
                            break;
                    }
                }

                // Complete purchase button handler
                document.getElementById('packageForm').addEventListener('submit', function(e) {
                    e.preventDefault(); // Prevent default form submission

                    // Validate form fields
                    const phone = document.getElementById('phone').value.trim();
                    const transactionId = document.getElementById('transactionId').value.trim();
                    const senderNumber = document.getElementById('senderNumber').value.trim();
                    const selectedPaymentMethod = document.querySelector('.payment-method.selected');
                    const paymentNote = document.getElementById('paymentNote').value.trim();
                    const submitBtn = this.querySelector('button[type="submit"]');

                    if (!phone) {
                        alert('Please enter your phone number.');
                        return;
                    }

                    if (!selectedPaymentMethod) {
                        alert('Please select a payment method.');
                        return;
                    }

                    if (!transactionId) {
                        alert('Please enter your transaction ID.');
                        return;
                    }

                    if (!senderNumber) {
                        alert('Please enter your sender number.');
                        return;
                    }

                    // Show loading state
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
                    submitBtn.disabled = true;

                    // Send AJAX request
                    $.ajax({
                        url: "{{ route('package.purchase') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            phone: phone,
                            payment_method: selectedPaymentMethod.getAttribute('data-method'),
                            transaction_id: transactionId,
                            sender_number: senderNumber,
                            payment_note: paymentNote,
                            package_id: "{{ $package->id ?? '' }}"
                        },
                        success: function(response) {
                            alert(
                                'Purchase completed successfully! Your package will be activated shortly.');
                            window.location.href = "{{ route('user.packages') }}";
                        },
                        error: function(xhr) {
                            alert(
                                'An error occurred while processing your purchase. Please try again.');
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }
                    });
                });
                // Select first payment method by default
                if (paymentMethods.length > 0) {
                    paymentMethods[0].click();
                }
            });
        </script>
    @endsection
@endif
