@extends('front.layouts.template')

@section('title', 'Pricing')
@section('page_title', 'Pricing & Plans')
@section('meta_description', 'Choose the right plan for your waste management needs. Affordable pricing for individuals and businesses.')

@section('breadcrumb_items')
    <li>Pricing</li>
@endsection

@section('content')
    @include('front.layouts.partials.breadcrumb')

    <!-- Start Pricing Table Area -->
    <section id="pricing" class="pricing-table section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h3 class="wow zoomIn" data-wow-delay=".2s">pricing</h3>
                        <h2 class="wow fadeInUp" data-wow-delay=".4s">Pricing & Plans</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Choose the plan that works best for you. All plans include our core features with varying levels of support and capabilities.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".4s">
                    <!-- Single Table -->
                    <div class="single-table">
                        <!-- Table Head -->
                        <div class="table-head">
                            <h4 class="title">Individual</h4>
                            <p class="sub-title">Perfect for personal use</p>
                            <div class="price">
                                <h2 class="amount">Free</h2>
                            </div>
                        </div>
                        <!-- End Table Head -->
                        <!-- Start Table Content -->
                        <div class="table-content">
                            <!-- Table List -->
                            <ul class="table-list">
                                <li>Post up to 5 listings/month</li>
                                <li>Basic category access</li>
                                <li>Email support</li>
                                <li class="disable">Priority listing</li>
                                <li class="disable">Advanced analytics</li>
                            </ul>
                            <!-- End Table List -->
                        </div>
                        <!-- End Table Content -->
                        <div class="button">
                            <a href="{{ route('register') }}" class="btn">Get Started <i class="lni lni-arrow-right"></i></a>
                        </div>
                        <p class="no-card">No credit card required</p>
                    </div>
                    <!-- End Single Table-->
                </div>
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".6s">
                    <!-- Single Table -->
                    <div class="single-table middle">
                        <span class="popular">Most Popular</span>
                        <!-- Table Head -->
                        <div class="table-head">
                            <h4 class="title">Business</h4>
                            <p class="sub-title">For small businesses</p>
                            <div class="price">
                                <h2 class="amount"><span class="currency">$</span>49<span class="duration">/month</span></h2>
                            </div>
                        </div>
                        <!-- End Table Head -->
                        <!-- Start Table Content -->
                        <div class="table-content">
                            <!-- Table List -->
                            <ul class="table-list">
                                <li>Unlimited listings</li>
                                <li>All categories access</li>
                                <li>Priority support</li>
                                <li>Priority listing placement</li>
                                <li class="disable">Dedicated account manager</li>
                            </ul>
                            <!-- End Table List -->
                        </div>
                        <!-- End Table Content -->
                        <div class="button">
                            <a href="{{ route('register') }}" class="btn btn-alt">Start free trial <i class="lni lni-arrow-right"></i></a>
                        </div>
                        <p class="no-card">No credit card required</p>
                    </div>
                    <!-- End Single Table-->
                </div>
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".8s">
                    <!-- Single Table -->
                    <div class="single-table">
                        <!-- Table Head -->
                        <div class="table-head">
                            <h4 class="title">Enterprise</h4>
                            <p class="sub-title">For large organizations</p>
                            <div class="price">
                                <h2 class="amount"><span class="currency">$</span>199<span class="duration">/month</span></h2>
                            </div>
                        </div>
                        <!-- End Table Head -->
                        <!-- Start Table Content -->
                        <div class="table-content">
                            <!-- Table List -->
                            <ul class="table-list">
                                <li>Unlimited everything</li>
                                <li>All categories access</li>
                                <li>24/7 Premium support</li>
                                <li>Featured listings</li>
                                <li>Dedicated account manager</li>
                            </ul>
                            <!-- End Table List -->
                        </div>
                        <!-- End Table Content -->
                        <div class="button">
                            <a href="{{ route('contact') }}" class="btn">Contact Us <i class="lni lni-arrow-right"></i></a>
                        </div>
                        <p class="no-card">Custom solutions available</p>
                    </div>
                    <!-- End Single Table-->
                </div>
            </div>
        </div>
    </section>
    <!--/ End Pricing Table Area -->
@endsection
