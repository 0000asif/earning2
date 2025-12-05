@extends('webview.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }}-{{ $title }}
@endsection

<div class="body-content outer-top-xs">
    <div class="breadcrumb pt-2">
        <div class="container">
            <div class="row">
                <div class="breadcrumb-inner p-0">
                    <ul class="list-inline list-unstyled mb-0">
                        <li><a href="#"
                                style="text-transform: capitalize !important;color: #888;padding-right: 12px;font-size: 12px;">Home
                                > {{ $title }}
                            </a></li>
                    </ul>
                </div>
                <!-- /.breadcrumb-inner -->
            </div>
        </div>
        <!-- /.container -->
    </div>
</div>
@if (request()->segment(count(request()->segments())) == 'about_us')
    @php
        $setting = App\Models\Setting::first();
        $basicinfo = App\Models\Basicinfo::first();
    @endphp
    <section class="company-info">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="company-content">
                        <h2 class="company-title">About {{ $basicinfo->meta_tittle }}</h2>
                        <p class="company-text">
                            {!! nl2br($setting->about_us) !!}
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="company-image">
                        <img src="{{ asset('public/uploads/settings/' . $setting->image) }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

<div class="container">
    <div class="row mt-4">
        <div class="col-12 p-0">
            <div class="body-content outer-top-xs p-4 mb-4"
                style="background: white !important; border: 1px solid #e9e9e9;">
                @if (request()->segment(count(request()->segments())) == 'contact_us')
                    @php
                        $basicinfo = App\Models\Basicinfo::first();
                    @endphp

                    <div class="body-content">
                        <div class="container">
                            <div class="contact-page py-5">
                                <div class="container">
                                    <div class="row g-4">
                                        <!-- Map -->
                                        <div class="col-12">
                                            <div class="contact-map mb-4">
                                                <iframe height="450"
                                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.0080692193424!2d80.29172299999996!3d13.098675000000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a526f446a1c3187%3A0x298011b0b0d14d47!2sTransvelo!5e0!3m2!1sen!2sin!4v1412844527190"
                                                    style="border:0; width: 100%;" allowfullscreen loading="lazy"
                                                    referrerpolicy="no-referrer-when-downgrade">
                                                </iframe>
                                            </div>
                                        </div>

                                        <!-- Contact Form and Info -->
                                        <div class="col-lg-9">
                                            <div class="contact-form p-4 bg-light rounded shadow-sm">
                                                <h4 class="mb-4">Contact Form</h4>
                                                <form method="POST" action="#">
                                                    @csrf
                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label">Your Name *</label>
                                                            <input type="text" name="name" class="form-control"
                                                                required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Email Address *</label>
                                                            <input type="email" name="email" class="form-control"
                                                                required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Title *</label>
                                                            <input type="text" name="subject" class="form-control"
                                                                required>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label">Your Comments *</label>
                                                            <textarea name="message" class="form-control" rows="5" required></textarea>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-danger w-100">Send
                                                                Message</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Contact Info -->
                                        <div class="col-lg-3">
                                            <div class="contact-info p-4 bg-white rounded shadow-sm h-100">
                                                <h4 class="mb-3">Information</h4>
                                                <p class="mb-2">
                                                    <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                                    {{ $basicinfo->address }}
                                                </p>
                                                <p class="mb-2">
                                                    <i class="fas fa-phone-alt me-2 text-danger"></i> +88
                                                    {{ $basicinfo->phone_one }}<br>
                                                    <i class="fas fa-phone-alt me-2 text-danger"></i> +88
                                                    {{ $basicinfo->phone_two }}
                                                </p>
                                                <p class="mb-0">
                                                    <i class="fas fa-envelope me-2 text-danger"></i>
                                                    <a href="mailto:{{ $basicinfo->email }}">{{ $basicinfo->email }}</a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- /.row -->
                        </div>
                    </div>
                @else
                    {!! $value->value !!}
                @endif
            </div>
        </div>
    </div>
</div>
</div>

<style>
    .breadcrumb {
        padding: 5px 0;
        border-bottom: 1px solid #e9e9e9;
        background-color: #fafafa;
    }
</style>
@endsection
