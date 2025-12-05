@extends('webview.master')
@php
    $faqs = App\Models\Question::latest()->get();
    $courses = App\Models\Course::latest()->take(6)->get();
    use App\Models\Bannar;
    $notices = Bannar::where('status', '1')->get();
    $blogs = App\Models\Blog::latest()->where('status', '1')->paginate(6);
    $setting = App\Models\Setting::first();
    $basicinfo = App\Models\Basicinfo::first();
@endphp

@section('maincontent')
    <!-- Banner -->
    <section class="banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="banner-content">
                        <h1 class="banner-title">
                            Welcome to <span class="text-warning">{{ $basicinfo->meta_tittle }}</span>
                        </h1>
                        <p class="banner-text">
                            {{ $setting->welcome_text }}
                        </p>
                        <a href="{{ route('blogs') }}" class="banner-btn">Explore Blogs <i
                                class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="banner-image text-center">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 600'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' x2='0' y1='0' y2='1'%3E%3Cstop offset='0' stop-color='%236366F1'/%3E%3Cstop offset='1' stop-color='%238B5CF6'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23a)' d='M665.7 414.8c-9.8-25.3-25.9-48.4-49.1-60.1-23.5-11.8-54.5-12.2-78.6-3.7-24.1 8.5-41.6 25.8-56.5 45.6-14.9 19.8-27.3 42.2-45.3 58.1-18.1 15.9-41.8 25.3-65.2 21.9-23.4-3.4-46.5-20.1-55.9-42.2-9.4-22.1-5.2-49.6 9.2-70.5 14.4-20.9 37.6-35.1 62.4-43.1 24.8-8 51.2-9.8 77.3-9.1 26.1.7 51.9 3.9 77.1 9.5 25.2 5.6 49.9 13.6 71.9 26.3 22 12.7 41.3 30.1 51.3 52.5 10 22.4 10.7 49.8-1.5 71.2-12.2 21.4-34.3 36.8-58.1 44.2-23.8 7.4-49.3 6.8-73.8 2.3-24.5-4.5-48-12.9-70.1-23.6'/%3E%3Cpath fill='%23fff' d='M516.9 302.2c-14.7-3.8-29.8-6.4-45.1-7.8-15.3-1.4-30.9-1.6-45.9.5-15 2.1-29.5 6.9-41.5 15.5-12 8.6-21.5 21-25.6 35.2-4.1 14.2-2.8 30.2 4.3 43.3 7.1 13.1 19.8 23.3 34.1 28.4 14.3 5.1 30.2 5.1 45.2 3.1 15-2 29.2-6.8 42.5-13.5 13.3-6.7 25.7-15.3 37.9-24.2 12.2-8.9 24.2-18.1 33.3-29.7 9.1-11.6 15.3-25.6 15.1-40.3-.2-14.7-6.8-29.1-18.5-38.2-11.7-9.1-28.5-12.9-43.8-16.7z'/%3E%3Cpath fill='%238B5CF6' d='M469.3 341.8c-10.2-2.6-20.7-4.4-31.3-5.4-10.6-1-21.4-1.2-31.9.4-10.5 1.6-20.7 4.8-28.8 10.8-8.1 6-14.2 14.6-17.8 24.5-3.6 9.9-4.7 21-3 31.5 1.7 10.5 5.9 20.3 12.4 28.2 6.5 7.9 15.2 14 25 17.7 9.8 3.7 20.7 5 31.4 4.3 10.7-.7 21.2-3.3 31.2-7.2 10-3.9 19.5-9 28.3-14.7 8.8-5.7 17-11.9 23.1-19.6 6.1-7.7 10.1-16.9 10.5-26.7.4-9.8-3.8-20.2-12.8-26.5-9-6.3-22.9-8.9-33.1-11.5z'/%3E%3C/svg%3E"
                            alt="Online Learning" class="img-fluid" width="600">
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- Blog Section -->
    <section class="courses-section py-5">
        <div class="container py-5">
            <div class="section-title">
                <h2>Our Blogs</h2>
                <p class="text-muted">Discover what makes our platform the best choice for your digital career</p>
            </div>
            <div class="row g-4">
                @foreach ($blogs as $blog)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            @if ($blog->image)
                                <img src="{{ asset('public/uploads/blogs/' . $blog->image) }}" class="card-img-top"
                                    alt="{{ $blog->title }}">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $blog->title }}</h5>
                                <p class="card-text">{{ Str::limit(strip_tags($blog->content), 100) }}</p>
                                <a href="{{ route('blog.show', $blog->id) }}" class="mt-auto btn btn-primary">Read
                                    More</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                {{ $blogs->links() }}
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Us</h2>
                <p class="text-muted">Discover what makes our platform the best choice for your digital career</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h3 class="feature-title">Job Opportunities</h3>
                        <p class="feature-text">We offer both part-time and full-time job opportunities in various digital
                            fields to
                            help you build your career.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h3 class="feature-title">Digital Services</h3>
                        <p class="feature-text">From client research to graphic design, digital marketing, and SEO - we
                            cover all
                            aspects of digital services.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="feature-title">Growth & Development</h3>
                        <p class="feature-text">We focus on your professional growth with training, mentorship, and career
                            development opportunities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="company-info">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="company-content">
                        <h2 class="company-title">About Earning Platform</h2>
                        <p class="company-text">
                            {!! nl2br($setting->about_us) !!}
                        </p>
                        <a href="{{ url('venture/about_us') }}" class="btn btn-primary">Learn More About Us</a>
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
@endsection
