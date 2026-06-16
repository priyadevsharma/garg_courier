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
        <style>
            .alert {
                padding: 20px;
                background-color: #179432;
                color: white !important;
                border-radius: 4px;
                margin: 20px;
                display: block
            }
            .error-alert {
                padding: 20px;
                background-color: #f44336;
                color: white !important;
                border-radius: 4px;
                margin: 20px;
                display: block
            }
            .alert p, .error-alert p{
                color:white;
            }
            .close-btn {
            color: white;
            float: right;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            }

            .close-btn:hover {
            color: black;
            }
        </style>
    </head>
<body>

    <x-header/>
    
    <!-- breadcrumb start -->
    <div class="breadcrumb-area bg-overlay-2" style="background-image:url('{{asset('website/img/banner/breadcrumb.png') }}')">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb-inner">
                        <div class="section-title mb-0">
                            <h2 class="page-title">CONTACT US</h2>
                            <ul class="page-list">
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li>Contact Us</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb end -->  

    <!-- contact area start -->
    <div class="container">
         <!-- Callout -->	
        @if (session('success'))
         <div class="alert" id="messageBox">
            <span class="close-btn" onclick="closeMessageBox()">&times;</span>
            <h5>Success</h5>
            <p>{{ session('success') }}</p>
          </div>
        @endif
        @if (session('error'))
         <div class="error-alert" id="messageBox">
            <span class="close-btn" onclick="closeMessageBox()">&times;</span>
            <h5>Error</h5>
            <p>{{ session('error') }}</p>
          </div>
        @endif
          

        <div class="contact-area mg-top-120 mb-120">
            <div class="row g-0 justify-content-center">
               
                <div class="col-lg-7">
                    <form class="contact-form text-center" action="{{ route('contactUs') }}" method="post">
                        @csrf
                        <h3>Contact Us</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="single-input-inner">
                                    <label><i class="fa fa-user"></i></label>
                                    <input type="text" placeholder="Your name" name="name" required >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-input-inner">
                                    <label><i class="fa fa-envelope"></i></label>
                                    <input type="text" placeholder="Your email" name="email" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="single-input-inner">
                                    <label><i class="fas fa-calculator"></i></label>
                                    <input type="text" placeholder=" Phone number" name="phone" required >
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="single-input-inner">
                                    <label><i class="fas fa-pencil-alt"></i></label>
                                    <textarea placeholder="Write massage" name="message" required></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-base"> SEND MESSAGE </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-5">
                    <div class="contact-information-wrap">
                        <h3>CONTACT INFORMATION</h3>
                        <div class="single-contact-info-wrap">
                            <h6>Contact Number:</h6>
                            <div class="media">
                                <div class="icon">
                                    <i class="fa fa-phone-alt"></i>
                                </div>
                                <div class="media-body">
                                    <p>+91 73409-00437</p>
                                    <p>+91 62802-38710</p>
                                </div>
                            </div>
                        </div>
                        <div class="single-contact-info-wrap">
                            <h6>Mail Address:</h6>
                            <div class="media">
                                <div class="icon" style="background: #080C24;">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <div class="media-body">
                                    <p>chetangarg25@gmail.com</p>
                                </div>
                            </div>
                        </div>
                        <div class="single-contact-info-wrap mb-0">
                            <h6>Office Location:</h6>
                            <div class="media">
                                <div class="icon" style="background: #565969;">
                                    <i class="fa fa-map-marker-alt"></i>
                                </div>
                                <div class="media-body">
                                    <p>Shop No18, New Cloth Market,</p>
                                    <p>Opp. Sher-e-Punjab Market, Patiala</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact area end -->

    <div class="contact-g-map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6112.466947861179!2d76.3958686508992!3d30.32975965256594!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391029c1baacf129%3A0x375370b66cdb4fb8!2sSher-e-punjab!5e0!3m2!1sen!2sin!4v1689493850769!5m2!1sen!2sin"  allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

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
                                <p>Weekdays - Mon-Fri:  9am-8pm</p>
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

<script src="{{ asset('website/js/vendor.js') }}"></script>
<script src="{{ asset('website/js/main.js') }}"></script>

<script>
    function closeMessageBox() {
  var messageBox = document.getElementById('messageBox');
  messageBox.style.display = 'none';
}
</script>