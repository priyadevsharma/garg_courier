<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel=icon href="{{ asset('website/img/favicon.png') }}" sizes="20x20" type="image/png">
    <link rel="stylesheet" href="{{ asset('website/css/vendor.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/responsive.css') }}">
</head>
<body>

	<x-header/>
    
    <!-- banner start -->
    <div class="banner-area banner-area-1">
        <div class="banner-slider owl-carousel">
            <div class="item" style="background: url({{ asset('website/img/banner/1.png') }}) ">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7 col-md-8">
                            <div class="banner-inner style-white">
                                <h1 class="b-animate-2 title">Fast and Reliable Courier Services</h1>
                                <p class="b-animate-3 content">Delivering your packages quickly and reliably, ensuring prompt and efficient delivery</p>
                                <div class="btn-wrap">
                                    <a class="btn btn-base b-animate-4" href="{{route('home')}}#services"> Explore The Services</a>
                                    <a class="btn btn-white b-animate-4" href="{{ route('contact') }}">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item" style="background: url({{ asset('website/img/banner/2.png') }}) ">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7 col-md-8">
                            <div class="banner-inner style-white">
                                <h1 class="b-animate-2 title">Delivering Your Packages with Speed and Precision</h1>
                                <p class="b-animate-3 content">Ensuring swift and accurate delivery of your parcels with utmost care and precision</p>
                                <div class="btn-wrap">
                                    <a class="btn btn-base b-animate-4" href="{{route('home')}}#services"> Explore The Services</a>
                                    <a class="btn btn-white b-animate-4" href="{{ route('contact') }}">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- banner end -->  

    <!-- feature area start -->
    <div class="container" id="features">
        <div class="feature-area mb-60">
            <div class="row">
                <div class="col-lg-4">
                    <div class="section-title mb-0">
                        <h4 class="subtitle">FEATURES</h4>
                        <h2 class="title">WHAT WE OFFER</h2>
                    </div>
                </div>
                <div class="col-lg-6 align-self-center">
                    <div class="section-title">
                        <p class="content left-line">At Garg Courier, we take pride in offering a wide range of reliable, efficient, and flexible courier services to meet your unique shipping needs. Trust us to deliver your packages with care, speed, and professionalism, and experience the convenience of a trusted logistics partner.
						</p>
                    </div>
                </div>
            </div>
            <div class="feature-slider owl-carousel">
                <div class="item">
                    <div class="feature-wrap bg-pink">
                        <div class="icon">
                            <img src="{{ asset('website/img/icon/feature-1.png') }}" alt="img">
                        </div>
                        <h5>Wide Range of Services</h5>
                        <p>We offer a comprehensive range of courier services to cater to all your shipping needs. Whether it's domestic or international delivery, express shipping, same-day delivery, or specialized logistics solutions, we have you covered.</p>
                    </div>
                </div>
                <div class="item">
                    <div class="feature-wrap bg-ash">
                        <div class="icon">
                            <img src="{{ asset('website/img/icon/feature-2.png') }}" alt="img">
                        </div>
                        <h5>Reliable Package Delivery</h5>
                        <p>Our top priority is ensuring the safe and reliable delivery of your packages. With our meticulous handling and secure transportation, you can trust us to deliver your shipments intact and on time.</p>
                    </div>
                </div>
                <div class="item">
                    <div class="feature-wrap bg-sky">
                        <div class="icon">
                            <img src="{{ asset('website/img/icon/feature-3.png') }}" alt="img">
                        </div>
                        <h5>Fast and Efficient Service</h5>
                        <p>We understand the importance of timely delivery. Our streamlined processes and dedicated team ensure that your packages are swiftly processed, dispatched, and delivered, providing you with peace of mind.
						</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- feature area end -->

    <!-- about area start -->
    <div class="about-area pd-bottom-120" id="aboutUs">
        <div class="container">
            <div class="about-area-inner">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about-thumb-wrap">
                            <img class="img-1" src="{{ asset('website/img/about/shape.png') }}" alt="img">
                            <img class="img-2" src="{{ asset('website/img/about/1.png') }}" alt="img">
                            <img class="img-3" src="{{ asset('website/img/about/2.png') }}" alt="img">
                            <div class="exprience-wrap">
                                <img src="{{ asset('website/img/about/shape-3.png') }}" alt="img">
                                <div class="details">
                                    <h1>22</h1>
                                    <p>YEARS EXPERIENCE</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 align-self-center">
                        <div class="about-inner-wrap">  
                            <div class="section-title mb-0">
                                <h4 class="subtitle">ABOUT US</h4>
                                <h2 class="title">We Make E-commerce
									Shipping Easy</h2>
                                <p class="content left-line">Competently Simple Solutions with High Impact</p>
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12 col-md-6">
                                        <ul class="list-inner-wrap mb-mb-0 mb-3 mb-lg-3 mb-xl-0">
                                            <li><img src="{{ asset('website/img/icon/check.png') }}" alt="img">Extensive Network</li>
                                            <li><img src="{{ asset('website/img/icon/check.png') }}" alt="img">Secure Handling</li>
                                            <li><img src="{{ asset('website/img/icon/check.png') }}" alt="img">Experienced Professionals</li>
                                            <li><img src="{{ asset('website/img/icon/check.png') }}" alt="img">Reliability and Timeliness</li>
                                        </ul>
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-6 align-self-center">
                                        <div class="thumb"><img src="{{ asset('website/img/about/3.png') }}" alt="img"></div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about area end -->

    <!-- service area start -->
    <div class="service-area pd-top-115 pd-bottom-90 pb-lg-0" style="background: url({{ asset('website/img/service/bg.png') }}) " id="services">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title text-center">
                        <h4 class="subtitle style-2">SERVICES</h4>
                        <h2 class="title">OUR SERVICE FOR YOU</h2>
                        <p>Quickly optimize cooperative models for long-term high-impact ROI. Dynamically drive innovative e-commerce and distributed paradigms.</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-wrap">
                        <div class="thumb">
                            <img src="{{ asset('website/img/service/1.png') }}" alt="img">
                            <div class="icon">
                                <img src="{{ asset('website/img/service/service-icon-1.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5>SEA TRANSPORTATION</h5>
                            <p>Intrinsicly exploit e-business imperative with emerging human capital.</p>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-wrap">
                        <div class="thumb">
                            <img src="{{ asset('website/img/service/2.png') }}" alt="img">
                            <div class="icon">
                                <img src="{{ asset('website/img/service/service-icon-2.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5>AIR TRANSPORTATION</h5>
                            <p>Intrinsicly exploit e-business imperative with emerging human capital.</p>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-wrap">
                        <div class="thumb">
                            <img src="{{ asset('website/img/service/3.png') }}" alt="img">
                            <div class="icon">
                                <img src="{{ asset('website/img/service/service-icon-3.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="details">
                            <h5>WAREHOUSING</h5>
                            <p>Intrinsicly exploit e-business imperative with emerging human capital.</p>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- service area end -->

    <!--wcu-area start-->
    <div class="wcu-area bg-overlay " style="background: url({{ asset('website/img/wcu/bg.png') }}) " id="whyUs">
        <img class="img-1" src="{{ asset('website/img/wcu/1.png') }}" alt="img">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-6 order-lg-2">
                    <div class="video-thumb-wrap">
                        <img src="{{ asset('website/img/wcu/video.png') }}" alt="img">
                        <a class="video-play-btn" href="https://www.youtube.com/embed/Wimkqo8gDZ0" data-effect="mfp-zoom-in"><i class="fa fa-play"></i></a>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6 order-lg-1">
                    <div class="section-title style-white mb-0">
                        <h4 class="subtitle style-2">WHY CHOOSE US</h4>
                        <h2 class="title">WHY CHOOSE FOR US</h2>
                    </div>
                    <div class="single-wcu-wrap">
                        <div class="icon">
                            <img src="{{ asset('website/img/wcu/icon-1.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h6>Fast and Efficient Deliveries</h6>
                            <p>Time is of the essence, and we value your urgency. Our streamlined processes and dedicated team ensure fast and efficient deliveries, ensuring your packages reach their destinations within the desired timeframe.</p>
                        </div>
                    </div>
                    <div class="single-wcu-wrap">
                        <div class="icon">
                            <img src="{{ asset('website/img/wcu/icon-2.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h6>Global Reach</h6>
                            <p>We offer extensive global coverage, allowing you to send your packages to destinations worldwide.</p>
                        </div>
                    </div>
                    <div class="single-wcu-wrap">
                        <div class="icon">
                            <img src="{{ asset('website/img/wcu/icon-3.png') }}" alt="img">
                        </div>
                        <div class="details">
                            <h6>Commitment to Security</h6>
                            <p>We prioritize the security of your packages. Our strict security measures and protocols ensure that your shipments are handled with care, protecting them from loss, damage, or tampering.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--wcu-area end-->

    

    <!-- footer area start -->
    <footer class="footer-area" id="contactUs">
        <div class="footer-top" style="background-image: url({{ asset('website/img/footer/bg.png') }}) ">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="single-footer-top">
                            <div class="icon">
                                <img src="{{ asset('website/img/icon/map-marker.png') }}" alt="img">
                            </div>
                            <div class="details">
                                <h6>OFFICE ADDRESS:</h6>
                                <p>Shop No18, New Cloth Market,</p>
                                <p>Opp. Sher-e-Punjab Market, Patiala</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-footer-top">
                            <div class="icon">
                                <img src="{{ asset('website/img/icon/phone.png') }}" alt="img">
                            </div>
                            <div class="details">
                                <h6>CONTACT US:</h6>
                                <p>chetangarg25@gmail.com</p>
                                <p>+91 73409-00437, +91 62802-38710</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-footer-top after-none">
                            <div class="icon">
                                <img src="{{ asset('website/img/icon/clock.png') }}" alt="img">
                            </div>
                            <div class="details">
                                <h6>WORKING HOURS:</h6>
                                <p>Weekdays - Mon-Fri:  10am-8pm</p>
                                <p>Weekend - Sun:  Closed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      
    </footer>
    <!-- footer area end -->

    <!-- footer-bottom area start -->
    <div class="footer-bottom-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 text-lg-start text-center">
                    <div class="copyright-area text-center">
                        <p>© Copyright @php date("Y") @endphp  By <a href="#"> Garg Couriers </a>, All right reserved.</p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- footer-bottom area end -->

    <!-- back to top area start -->
    <div class="back-to-top">
        <span class="back-top"><i class="fa fa-angle-up"></i></span>
    </div>
    <!-- back to top area end -->
	
</body>
</html>
<script>
	var leftArrow = `<img src="{{ asset('website/img/icon/left-arrow.png')}}">`;
	var rightArrow = `<img src="{{ asset('website/img/icon/right-arrow.png')}}">`;
</script>
<script src="{{ asset('website/js/vendor.js') }}"></script>
<script src="{{ asset('website/js/main.js') }}"></script>