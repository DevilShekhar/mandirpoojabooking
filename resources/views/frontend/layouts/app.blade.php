
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>@yield('title', 'Computer Hardware')</title>
    <meta name="keywords" content="@yield('meta_keywords', 'computer hardware, computer parts')">
    <meta name="description" content="@yield('meta_description', 'Computer Hardware')">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/frontend/assets/images/favicon.png') }}">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/material-design-iconic-font.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/fontawesome-stars.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/venobox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/helper.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/style-all-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/responsive.css') }}">

    <script src="{{ asset('assets/frontend/assets/js/vendor/modernizr-2.8.3.min.js') }}"></script>
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @stack('styles')

    <style>
        /* =========================================
           HEADER SEARCH
        ========================================= */

        .search-input-wrapper {
            position: relative;
            flex: 1;
        }

        .product-search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #ddd;
            z-index: 9999;
            display: none;
            max-height: 400px;
            overflow-y: auto;
        }

        .product-search-item {
            display: block;
            padding: 12px 15px;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #eee;
            background: #fff;
        }

        .product-search-item:hover {
            background: #f5f5f5;
            color: #333;
        }

        .product-search-item .product-name {
            font-size: 14px;
            font-weight: 500;
            display: block;
        }

        .product-search-item .product-sku {
            font-size: 12px;
            color: #999;
            display: block;
            margin-top: 3px;
        }

        .search-no-result {
            padding: 15px;
            color: #777;
            text-align: center;
        }

        .puja-search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #ddd;
            z-index: 99999;
            display: none;
            max-height: 350px;
            overflow-y: auto;
        }

        .puja-search-item {
            display: block;
            padding: 12px 15px;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #eee;
        }

        .puja-search-item:hover {
            background: #f5f5f5;
            color: #ea0505;
            text-decoration: none;
        }

        .puja-search-item .puja-name {
            display: block;
            font-size: 14px;
            font-weight: 500;
        }

        .header-middle.pl-sm-0.pr-sm-0.pl-xs-0.pr-xs-0 {
            background: #200a2e;
        }

        /* =========================================
           HEADER TOP BUTTONS
        ========================================= */

        .ht-menu li a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 16px;
            margin: 0 4px;
            border-radius: 8px;
            color: #fff !important;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.3s ease;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.12);
        }

        .ht-menu li a i {
            font-size: 15px;
        }

        /* Sign In */
        .ht-menu li:nth-child(1) a {
            background: linear-gradient(135deg, #396afc, #2948ff);
        }

        .ht-menu li:nth-child(1) a:hover {
            background: linear-gradient(135deg, #2451d8, #1d35db);
            transform: translateY(-3px);
        }

        /* Registration */
        .ht-menu li:nth-child(2) a {
            background: linear-gradient(135deg, #8e2de2, #4a00e0);
        }

        .ht-menu li:nth-child(2) a:hover {
            background: linear-gradient(135deg, #7020ba, #3800b0);
            transform: translateY(-3px);
        }

        /* Temple Registration */
        .ht-menu li:nth-child(3) a {
            background: linear-gradient(135deg, #f7971e, #ffd200);
            color: #333 !important;
        }

        .ht-menu li:nth-child(3) a:hover {
            background: linear-gradient(135deg, #e8870c, #edbd00);
            transform: translateY(-3px);
        }

        /* Logout */
        .ht-menu li a[href*="logout"] {
            background: linear-gradient(135deg, #eb3349, #f45c43);
        }

        .ht-menu li a[href*="logout"]:hover {
            background: linear-gradient(135deg, #c81e35, #dc4435);
            transform: translateY(-3px);
        }

        /* =========================================
           MAIN NAVIGATION - ACTIVE AND HOVER
        ========================================= */

        .header-bottom {
            background: linear-gradient(
                90deg,
                #D29A80 0%,
                #FEF0DC 18%,
                #FFFFFF 50%,
                #FEF0DC 82%,
                #D29A80 100%
            );
        }

        .hb-menu nav > ul {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            padding: 5px;
        }

        .hb-menu nav > ul > li {
            display: inline-block;
            position: relative;
            padding-right: 0;
            background: transparent;
            border-radius: 25px;
            transition: all 0.3s ease-in-out;
        }

        .hb-menu nav > ul > li > a {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 7px 22px;
            color: #400C3C;
            font-weight: 600;
            transition: all 0.3s ease-in-out;
        }

        .hb-menu nav > ul > li > a i {
            color: inherit;
            transition: all 0.3s ease-in-out;
        }

        /* Hover */
        .hb-menu nav > ul > li:hover {
            background: #D29A80;
        }

        .hb-menu nav > ul > li:hover > a,
        .hb-menu nav > ul > li:hover > a i {
            color: #FFFFFF !important;
        }

        /* Active Menu */
        .hb-menu nav > ul > li.active {
            background: #400C3C !important;
        }

        .hb-menu nav > ul > li.active > a,
        .hb-menu nav > ul > li.active > a i {
            color: #e4a12c  !important;
        }

        /* Active Menu Hover */
        .hb-menu nav > ul > li.active:hover {
            background: #501333 !important;
        }

        /* Dropdown */
        .hb-menu nav > ul > li .hb-dropdown {
            background: #FFFFFF;
            border-top: 3px solid #400C3C;
            min-width: 220px;
            z-index: 9999;
        }

        .hb-menu nav > ul > li .hb-dropdown li a {
            display: block;
            padding: 10px 15px;
            color: #400C3C;
            transition: all 0.3s ease;
        }

        .hb-menu nav > ul > li .hb-dropdown li a:hover {
            background: #D29A80;
            color: #FFFFFF !important;
        }

        /* Dropdown parent active */
        .hb-menu nav > ul > li.dropdown-holder.active > a {
            color: #FFFFFF !important;
        }

        /* =========================================
           WHATSAPP FLOATING BUTTON
        ========================================= */

        .whatsapp-float {
            position: fixed;
            width: 58px;
            height: 58px;
            bottom: 90px;
            right: 25px;
            background: #25D366;
            color: #fff !important;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            text-decoration: none !important;
            z-index: 99999;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            transition: all 0.3s ease;
        }

        .whatsapp-float:hover {
            background: #20b957;
            color: #fff !important;
            transform: scale(1.08);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.30);
        }

        .whatsapp-float i {
            line-height: 1;
        }

        @media (max-width: 767px) {
            .whatsapp-float {
                width: 52px;
                height: 52px;
                bottom: 18px;
                right: 18px;
                font-size: 27px;
            }
        }
        li.linkedin {
            background: #007bff;
        }
    </style>
</head>

<body>
    <div class="body-wrapper">

        <!-- =========================================
             HEADER
        ========================================= -->

        <header>

            <!-- HEADER MIDDLE -->
            <div class="header-middle pl-sm-0 pr-sm-0 pl-xs-0 pr-xs-0">
                <div class="container">
                    <div class="row">

                        <!-- LOGO -->
                        <div class="col-lg-3">
                            <div class="header-top-left logo pb-sm-30 pb-xs-30">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('assets/frontend/assets/images/menu/logo/allsanatan.png') }}"
                                         alt="All Sanatan Logo">
                                </a>
                            </div>
                        </div>

                        <!-- PUJA SEARCH -->
                        <div class="col-lg-4 pl-0 ml-sm-15 ml-xs-15 p-4">
                            <form action="{{ route('frontend.puja') }}"
                                  method="GET"
                                  class="hm-searchbox"
                                  id="pujaSearchForm">

                                <select name="temple_id"
                                        id="headerTempleSelect"
                                        class="nice-select select-search-category">

                                    <option value="">All Temples</option>

                                    @foreach($headerTemples as $temple)
                                        <option value="{{ $temple->slug }}">
                                            {{ $temple->name }}
                                        </option>
                                    @endforeach

                                </select>

                                <div class="search-input-wrapper">
                                    <input type="text"
                                           name="search"
                                           id="headerPujaSearch"
                                           placeholder="Search Puja..."
                                           autocomplete="off">

                                    <div id="headerPujaResults" class="product-search-results">

                                        @foreach($headerPujas as $puja)
                                            <a href="{{ route('frontend.puja.show', $puja->slug) }}"
                                               class="product-search-item header-puja-item"
                                               data-temple-id="{{ $puja->temple_id }}">

                                                <span class="product-name">
                                                    {{ $puja->name }}
                                                </span>

                                            </a>
                                        @endforeach

                                    </div>
                                </div>

                                <button class="li-btn" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>

                            </form>
                        </div>

                        <!-- HEADER RIGHT BUTTONS -->
                        <div class="col-lg-5">
                            <div class="header-top-right">

                                <ul class="ht-menu">

                                    @auth
                                        <li>
                                            <a href="{{ route('logout') }}"
                                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                                                <i class="fa fa-sign-out" aria-hidden="true"></i>
                                                Logout
                                            </a>

                                            <form id="logout-form"
                                                  action="{{ route('logout') }}"
                                                  method="POST"
                                                  class="d-none">
                                                @csrf
                                            </form>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ route('login') }}">
                                                <i class="fa fa-sign-in" aria-hidden="true"></i>
                                                Sign In
                                            </a>
                                        </li>

                                        <li>
                                            <a href="{{ route('customer.register') }}">
                                                <i class="fa fa-user-plus"></i>
                                                Registration
                                            </a>
                                        </li>

                                        <li>
                                            <a href="{{ route('temple.register') }}">
                                                <i class="fa fa-registered" aria-hidden="true"></i>
                                                Temple Registration
                                            </a>
                                        </li>
                                    @endauth

                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- =========================================
                 DESKTOP NAVIGATION
            ========================================= -->

            <div class="header-bottom mb-0 header-sticky stick d-none d-lg-block d-xl-block">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">

                            <div class="hb-menu">
                                <nav>
                                    <ul>

                                        <!-- HOME -->
                                        <li class="{{ request()->routeIs('frontend.home') ? 'active' : '' }}">
                                            <a href="{{ route('frontend.home') }}">
                                                <i class="fa fa-home" aria-hidden="true"></i>
                                                Home
                                            </a>
                                        </li>

                                        <!-- OUR TEMPLES -->
                                        <li class="{{ request()->routeIs('frontend.our-temples*') ? 'active' : '' }}">
                                            <a href="{{ route('frontend.our-temples') }}">
                                                <i class="fa fa-university" aria-hidden="true"></i>
                                                Our Temples
                                            </a>
                                        </li>

                                        <!-- PUJA -->
                                        <li class="{{ request()->routeIs('frontend.puja*') ? 'active' : '' }}">
                                            <a href="{{ route('frontend.puja') }}">
                                                <i class="fa fa-leaf" aria-hidden="true"></i>
                                                Puja & Rituals
                                            </a>
                                        </li>

                                        <!-- ONLINE PUJA -->
                                        <li class="{{ request()->routeIs('frontend.online-puja.*') ? 'active' : '' }}">
                                            <a href="{{ route('frontend.online-puja.index') }}">
                                                <i class="fa fa-pray" aria-hidden="true"></i>
                                                Online Puja
                                            </a>
                                        </li>

                                        <!-- DARSHAN AND TICKET -->
                                        <li class="{{ request()->routeIs('tickit-booking.*') ? 'active' : '' }}">
                                            <a href="{{ route('tickit-booking.tickitfillter') }}">
                                                <i class="fa fa-ticket" aria-hidden="true"></i>
                                                Darshan & Ticket
                                            </a>
                                        </li>

                                        <!-- NEWS -->
                                        <!-- <li class="{{ request()->routeIs('frontend.news*') ? 'active' : '' }}">
                                            <a href="{{ route('frontend.news') }}">
                                                <i class="fa fa-newspaper-o" aria-hidden="true"></i>
                                                News
                                            </a>
                                        </li> -->

                                        <!-- FESTIVAL AND EVENTS -->
                                        <li class="dropdown-holder {{ request()->routeIs('frontend.sanatanevents*') ? 'active' : '' }}">

                                            <a href="{{ route('frontend.sanatanevents') }}">
                                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                                Festival & Events
                                            </a>

                                            <ul class="hb-dropdown">

                                                @forelse($headerSanatanEvents as $event)
                                                    <li>
                                                        <a href="{{ route('frontend.sanatanevents.type', ['typeSlug' => \Illuminate\Support\Str::slug($event->program_type)]) }}">
                                                            {{ $event->program_type }}
                                                        </a>
                                                    </li>
                                                @empty
                                                    <li>
                                                        <a href="{{ route('frontend.sanatanevents') }}">
                                                            All Events
                                                        </a>
                                                    </li>
                                                @endforelse

                                            </ul>
                                        </li>

                                        <!-- MY BOOKINGS -->
                                        @auth
                                            <li class="dropdown-holder {{ request()->is('ticket-cart*', 'sanatan-event-bookings*', 'booking-puja-order*', 'my-online-pujabooking*') || request()->routeIs('admin.my-tickit-booking') ? 'active' : '' }}">

                                                <a href="javascript:void(0)">
                                                    <i class="fa fa-book" aria-hidden="true"></i>
                                                    My Bookings
                                                </a>

                                                <ul class="hb-dropdown">

                                                    <li>
                                                        <a href="{{ url('/ticket-cart') }}">
                                                            Ticket Cart
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ url('/sanatan-event-bookings') }}">
                                                            Sanatan Event Bookings
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ url('/booking-puja-order') }}">
                                                            Puja Bookings
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ url('/my-online-pujabooking') }}">
                                                            Online Puja Bookings
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ route('admin.my-tickit-booking') }}">
                                                            My Ticket Bookings
                                                        </a>
                                                    </li>

                                                </ul>
                                            </li>
                                        @endauth

                                    </ul>
                                </nav>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- MOBILE MENU -->
            <div class="mobile-menu-area d-lg-none d-xl-none col-12">
                <div class="container">
                    <div class="row">
                        <div class="mobile-menu"></div>
                    </div>
                </div>
            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main>
            @yield('content')
        </main>

        <!-- =========================================
             FOOTER
        ========================================= -->

        <div class="footer">

            <!-- FOOTER SHIPPING -->
            <div class="footer-static-top">
                <div class="container">

                    <div class="footer-shipping pt-60 pb-55 pb-xs-25">
                        <div class="row">

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-sm-55 pb-xs-55">
                                <div class="li-shipping-inner-box">
                                    <div class="shipping-icon">
                                        <img src="{{ asset('assets/frontend/assets/images/shipping-icon/1.png') }}"
                                             alt="Shipping Icon">
                                    </div>
                                    <div class="shipping-text">
                                        <h2>Free Delivery</h2>
                                        <p>And free returns. See checkout for delivery dates.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-sm-55 pb-xs-55">
                                <div class="li-shipping-inner-box">
                                    <div class="shipping-icon">
                                        <img src="{{ asset('assets/frontend/assets/images/shipping-icon/2.png') }}"
                                             alt="Shipping Icon">
                                    </div>
                                    <div class="shipping-text">
                                        <h2>Safe Payment</h2>
                                        <p>Pay with the world's most popular and secure payment methods.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-xs-30">
                                <div class="li-shipping-inner-box">
                                    <div class="shipping-icon">
                                        <img src="{{ asset('assets/frontend/assets/images/shipping-icon/3.png') }}"
                                             alt="Shipping Icon">
                                    </div>
                                    <div class="shipping-text">
                                        <h2>Shop with Confidence</h2>
                                        <p>Our Buyer Protection covers your purchase from click to delivery.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-xs-30">
                                <div class="li-shipping-inner-box">
                                    <div class="shipping-icon">
                                        <img src="{{ asset('assets/frontend/assets/images/shipping-icon/4.png') }}"
                                             alt="Shipping Icon">
                                    </div>
                                    <div class="shipping-text">
                                        <h2>24/7 Help Center</h2>
                                        <p>Have a question? Call a Specialist or chat online.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <!-- FOOTER MIDDLE -->
            <div class="footer-static-middle">
                <div class="container">
                    <div class="footer-logo-wrap pt-50 pb-35">
                        <div class="row">

                            <!-- FOOTER ABOUT -->
                            <div class="col-lg-6 col-md-6">
                                <div class="footer-logo">
                                    <img src="{{ asset('assets/frontend/assets/images/menu/logo/logo.jpeg') }}"
                                         alt="Footer Logo">

                                    <p class="info">
                                        Your trusted destination for online puja and temple booking.
                                        Explore sacred temples across India, book divine rituals and
                                        special pujas online, and participate in spiritual ceremonies
                                        from anywhere. Experience a seamless way to connect with
                                        traditions, seek blessings, and bring peace, happiness, and
                                        prosperity to your family.
                                    </p>
                                </div>

                                <ul class="des">
                                    <li>
                                        <span>Address: </span>
                                        6688 Princess Road, London, Greater London BAS 23JK, UK
                                    </li>
                                    <li>
                                        <span>Phone: </span>
                                        <a href="#">(+123) 123 321 345</a>
                                    </li>
                                    <li>
                                        <span>Email: </span>
                                        <a href="mailto:info@yourdomain.com">info@yourdomain.com</a>
                                    </li>
                                </ul>
                            </div>

                            <!-- QUICK LINKS -->
                            <div class="col-lg-2 col-md-3 col-sm-6">
                                <div class="footer-block">
                                    <h3 class="footer-block-title">Quick Links</h3>

                                    <ul>
                                        <li>
                                            <a href="{{ route('frontend.home') }}">Home</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('frontend.about-us') }}">About Us</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('frontend.puja') }}">Puja</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('frontend.online-puja.index') }}">Online Puja</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('frontend.our-temples') }}">Temples</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('frontend.sanatanevents') }}">Sanatan Events</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('tickit-booking.tickitfillter') }}">Ticket Booking</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('frontend.news') }}">News</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- SOCIAL LINKS -->
                            <div class="col-lg-4">
                                <div class="footer-block mb-10">
                                    <h3 class="footer-block-title">Follow Us</h3>

                                   <ul class="social-link">
                                        <li class="facebook">
                                            <a href="https://www.facebook.com/" target="_blank"
                                            rel="noopener noreferrer" title="Facebook">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                        </li>

                                        <li class="instagram">
                                            <a href="https://www.instagram.com/" target="_blank"
                                            rel="noopener noreferrer" title="Instagram">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </li>

                                        <li class="youtube">
                                            <a href="https://www.youtube.com/" target="_blank"
                                            rel="noopener noreferrer" title="YouTube">
                                                <i class="fa-brands fa-youtube"></i>
                                            </a>
                                        </li>

                                        <li class="twitter">
                                            <a href="https://x.com/" target="_blank"
                                            rel="noopener noreferrer" title="X">
                                                <i class="fa-brands fa-x-twitter"></i>
                                            </a>
                                        </li>

                                        <li class="linkedin">
                                            <a href="https://www.linkedin.com/" target="_blank"
                                            rel="noopener noreferrer" title="LinkedIn">
                                                <i class="fa-brands fa-linkedin-in"></i>
                                            </a>
                                        </li>
                                        <!-- Google Plus -->
                                        <li class="google-plus">
                                            <a href="https://plus.google.com/" target="_blank"
                                            rel="noopener noreferrer" title="Google Plus">
                                                <i class="fa-brands fa-google-plus-g"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <br>

                                <div class="footer-block mt-10">
                                    <h3 class="footer-block-title">We Accept</h3>
                                    <div class="footer-payment-methods">
                                        <img src="{{ asset('assets/frontend/assets/images/payment/1.png') }}"
                                             alt="Payment Method 1">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- FOOTER BOTTOM -->
            <div class="footer-static-bottom pt-15 pb-15">
                <div class="container">
                    <div class="row align-items-center vh-footer-row">

                        <div class="col-lg-7 col-md-7 vh-footer-copyright">
                            <div class="vh-footer-copy-content">
                                <p>
                                    © 2026 Computer Hardware. All Rights Reserved. Developed &amp; Marketed by
                                    <a href="https://eternalhightech.com/"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        <strong>Eternal HighTech</strong>
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-5 col-md-5 vh-footer-policies">
                            <div class="vh-footer-policy-content">
                                <ul>
                                    <li>
                                        <a href="{{ route('frontend.privacy-policy') }}">Privacy Policy</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.terms-and-conditions') }}">Terms of Use</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.disclaimer') }}">Disclaimer</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('sitemap') }}">Sitemap</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- =========================================
             QUICK VIEW MODAL
        ========================================= -->

        <div class="modal fade modal-wrapper" id="exampleModalCenter">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>

                        <div class="modal-inner-area row">

                            <div class="col-lg-5 col-md-6 col-sm-6">
                                <div class="product-details-left">

                                    <div class="product-details-images slider-navigation-1">
                                        @for($i = 1; $i <= 6; $i++)
                                            <div class="lg-image">
                                                <img src="{{ asset('assets/frontend/assets/images/product/large-size/' . $i . '.jpg') }}"
                                                     alt="Product Image">
                                            </div>
                                        @endfor
                                    </div>

                                    <div class="product-details-thumbs slider-thumbs-1">
                                        @for($i = 1; $i <= 6; $i++)
                                            <div class="sm-image">
                                                <img src="{{ asset('assets/frontend/assets/images/product/small-size/' . $i . '.jpg') }}"
                                                     alt="Product Image Thumb">
                                            </div>
                                        @endfor
                                    </div>

                                </div>
                            </div>

                            <div class="col-lg-7 col-md-6 col-sm-6">
                                <div class="product-details-view-content pt-60">
                                    <div class="product-info">

                                        <h2>Today is a good day Framed poster</h2>

                                        <span class="product-details-ref">Reference: demo_15</span>

                                        <div class="rating-box pt-20">
                                            <ul class="rating rating-with-review-item">
                                                <li><i class="fa fa-star-o"></i></li>
                                                <li><i class="fa fa-star-o"></i></li>
                                                <li><i class="fa fa-star-o"></i></li>
                                                <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                <li class="review-item"><a href="#">Read Review</a></li>
                                                <li class="review-item"><a href="#">Write Review</a></li>
                                            </ul>
                                        </div>

                                        <div class="price-box pt-20">
                                            <span class="new-price new-price-2">$57.98</span>
                                        </div>

                                        <div class="product-desc">
                                            <p>
                                                <span>
                                                    100% cotton double printed dress. Black and white striped top
                                                    and orange high waisted skater skirt bottom. Lorem ipsum dolor
                                                    sit amet, consectetur adipisicing elit.
                                                </span>
                                            </p>
                                        </div>

                                        <div class="product-variants">
                                            <div class="produt-variants-size">
                                                <label>Dimension</label>
                                                <select class="nice-select">
                                                    <option value="1" title="S" selected="selected">40x60cm</option>
                                                    <option value="2" title="M">60x90cm</option>
                                                    <option value="3" title="L">80x120cm</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="single-add-to-cart">
                                            <form action="#" class="cart-quantity">
                                                <div class="quantity">
                                                    <label>Quantity</label>
                                                    <div class="cart-plus-minus">
                                                        <input class="cart-plus-minus-box" value="1" type="text">
                                                        <div class="dec qtybutton">
                                                            <i class="fa fa-angle-down"></i>
                                                        </div>
                                                        <div class="inc qtybutton">
                                                            <i class="fa fa-angle-up"></i>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button class="add-to-cart" type="submit">Add to cart</button>
                                            </form>
                                        </div>

                                        <div class="product-additional-info pt-25">
                                            <a class="wishlist-btn" href="wishlist.html">
                                                <i class="fa fa-heart-o"></i>Add to wishlist
                                            </a>

                                            <div class="product-social-sharing pt-25">
                                                <ul>
                                                    <li class="facebook">
                                                        <a href="#"><i class="fa fa-facebook"></i>Facebook</a>
                                                    </li>
                                                    <li class="twitter">
                                                        <a href="#"><i class="fa fa-twitter"></i>Twitter</a>
                                                    </li>
                                                    <li class="google-plus">
                                                        <a href="#"><i class="fa fa-google-plus"></i>Google +</a>
                                                    </li>
                                                    <li class="instagram">
                                                        <a href="#"><i class="fa fa-instagram"></i>Instagram</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- =========================================
         JAVASCRIPT FILES
    ========================================= -->

    <script src="{{ asset('assets/frontend/assets/js/vendor/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/vendor/popper.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/ajax-mail.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/jquery.mixitup.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/jquery.barrating.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/venobox.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/scrollUp.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/sweetalert/sweetalert-11.js') }}"></script>
    <script src="{{ asset('assets/frontend/assets/js/main.js') }}"></script>

    <!-- =========================================
         TEMPLE SELECT REDIRECT
         Existing functionality preserved
    ========================================= -->

    <script>
        $(document).ready(function () {
            $('#headerTempleSelect').on('change', function () {
                const slug = $(this).val();

                if (slug) {
                    window.location.href = "{{ url('/our-temples') }}/" + encodeURIComponent(slug);
                } else {
                    window.location.href = "{{ route('frontend.our-temples') }}";
                }
            });
        });
    </script>

    <!-- =========================================
         SPECIAL PUJA SLIDER
         Existing functionality preserved
    ========================================= -->

    <script>
        $(document).ready(function () {
            var $pujaSlider = $('.special-puja-slider');

            if (!$pujaSlider.length) {
                return;
            }

            if (typeof $.fn.owlCarousel === 'undefined') {
                console.error('Owl Carousel is not loaded.');
                return;
            }

            if ($pujaSlider.hasClass('owl-loaded')) {
                $pujaSlider.trigger('destroy.owl.carousel');
            }

            $pujaSlider.owlCarousel({
                loop: true,
                margin: 0,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                smartSpeed: 700,
                slideBy: 1,
                responsive: {
                    0: {
                        items: 1
                    },
                    576: {
                        items: 2
                    },
                    992: {
                        items: 3
                    }
                }
            });
        });
    </script>

    <!-- =========================================
         PUJA SEARCH
         Existing functionality preserved
    ========================================= -->

    <script>
        $(document).ready(function () {

            $('#headerPujaSearch').on('keyup focus', function () {

                let search = $(this).val().toLowerCase().trim();
                let templeId = $('#headerTempleSelect').val();
                let found = false;

                $('#headerPujaResults .header-puja-item').each(function () {

                    let pujaName = $(this).find('.product-name').text().toLowerCase();
                    let pujaTempleId = $(this).data('temple-id');

                    let templeMatch = templeId === '' ||
                        String(pujaTempleId) === String(templeId);

                    let searchMatch = search === '' || pujaName.includes(search);

                    if (templeMatch && searchMatch && search !== '') {
                        $(this).show();
                        found = true;
                    } else {
                        $(this).hide();
                    }
                });

                if (found) {
                    $('#headerPujaResults').show();
                } else {
                    $('#headerPujaResults').hide();
                }
            });

            $('#headerTempleSelect').on('change', function () {
                $('#headerPujaSearch').val('').focus();
                $('#headerPujaResults .header-puja-item').hide();
                $('#headerPujaResults').hide();
            });

            $('#pujaSearchForm').on('submit', function (e) {

                let search = $('#headerPujaSearch').val().trim();

                let firstResult = $('#headerPujaResults .header-puja-item:visible').first();

                if (search !== '' && firstResult.length) {
                    e.preventDefault();
                    window.location.href = firstResult.attr('href');
                }
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('.search-input-wrapper').length) {
                    $('#headerPujaResults').hide();
                }
            });

        });
    </script>

    <!-- ERROR ALERT -->
    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: @json(session('error')),
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#2878f0'
                });
            });
        </script>
    @endif

    @stack('scripts')
    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/919767555737?text=Hello%20METAVERSE%20INFO,%20I%20would%20like%20to%20know%20more%20about%20your%20products."
        class="whatsapp-float" target="_blank"  rel="noopener noreferrer"  aria-label="Chat with us on WhatsApp"
        title="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
</body>

</body>
</html>