@extends('layouts.master')

@section('content')


<!-- product section -->
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3><span class="orange-text">اقسام</span> الموقع</h3>
                    <p>متعه التسوق عبر فروعنا</p>
                </div>
            </div>
        </div>

        <div class="row">

            @foreach ($categories as $item)

            <div class="col-lg-4 col-md-6 text-center">
                <div class="single-product-item">
                    <div class="product-image">
                        <a href="/products/{{ $item ->id }}">
                            <img src="{{ url($item->imagepath)}}"
                                style="max-height: 250px!important;min-height: 250px !important" alt=""></a>
                    </div>
                    <h3>{{ $item->name }}</h3>
                    <p>{{ $item->description }}
                    <p>
                </div>
            </div>

            @endforeach


            <!-- end product section -->

            <!-- cart banner section -->
            <section class="cart-banner pt-100 pb-100">
                <div class="container">
                    <div class="row clearfix">
                        <!--Image Column-->
                        <div class="image-column col-lg-6">
                            <div class="image">
                                <div class="price-box">
                                    <div class="inner-price">
                                        <span class="price">
                                            <strong>30%</strong> <br> off per kg
                                        </span>
                                    </div>
                                </div>
                                <img src="assets/img/a.jpg" alt="">
                            </div>
                        </div>
                        <!--Content Column-->
                        <div class="content-column col-lg-6">
                            <h3><span class="orange-text">Deal</span> of the month</h3>
                            <h4>Hikan Strwaberry</h4>
                            <div class="text">Quisquam minus maiores repudiandae nobis, minima saepe id, fugit ullam similique! Beatae, minima quisquam molestias facere ea. Perspiciatis unde omnis iste natus error sit voluptatem accusant</div>
                            <!--Countdown Timer-->
                            <div class="time-counter">
                                <div class="time-countdown clearfix" data-countdown="2020/2/01">
                                    <div class="counter-column">
                                        <div class="inner"><span class="count">00</span>Days</div>
                                    </div>
                                    <div class="counter-column">
                                        <div class="inner"><span class="count">00</span>Hours</div>
                                    </div>
                                    <div class="counter-column">
                                        <div class="inner"><span class="count">00</span>Mins</div>
                                    </div>
                                    <div class="counter-column">
                                        <div class="inner"><span class="count">00</span>Secs</div>
                                    </div>
                                </div>
                            </div>
                            <a href="cart.html" class="cart-btn mt-3"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                        </div>
                    </div>
                </div>
            </section>
            <!-- end cart banner section -->



            @endsection
