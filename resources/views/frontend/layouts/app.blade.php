
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>@yield('title', 'All Sanatan')</title>
    <meta name="keywords" content="@yield('meta_keywords', 'Puja, Temples, Sanatan Events')">
    <meta name="description" content="@yield('meta_description', 'All Sanatan - Your trusted destination for online puja and temple booking.')">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/style-frontend-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/assets/css/responsive.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="{{ asset('assets/frontend/assets/js/vendor/modernizr-2.8.3.min.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @stack('styles')

    <style>
        .header-middle.pl-sm-0.pr-sm-0.pl-xs-0.pr-xs-0 {
            background: #610233;
        }
        .puja-mega-search {
            position: relative;
            z-index: 99999;
            width: 100%;
        }
        .puja-mega-search .hm-searchbox {
            position: relative;
            display: flex;
            align-items: stretch;
            width: 100%;
            height: 48px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,.12);
            margin-bottom: 0;
        }
        .puja-mega-search .hm-searchbox .nice-select {
            width: 145px;
            min-width: 145px;
            height: 47px;
            line-height: 47px;
            border: none;
            border-right: 1px solid #eee;
            border-radius: 8px 0 0 8px;
            background: #FFF6E6;
            color: #610233;
            font-size: 12px;
            font-weight: 600;
        }
        .puja-mega-search .hm-searchbox .nice-select .list {
            width: 200px;
            z-index: 999999;
        }
        .puja-mega-search .search-input-wrapper {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .puja-mega-search .search-input-wrapper input {
            width: 100%;
            height: 48px;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            padding: 0 12px;
            color: #333;
            font-size: 13px;
            margin: 0;
        }
        .puja-mega-search .search-input-wrapper input::placeholder {
            color: #999;
            font-size: 12px;
        }
        .puja-mega-search .hm-searchbox > button {
            width: 48px;
            min-width: 48px;
            height: 48px;
            border: none;
            background: #D3AE41;
            color: #610233;
            border-radius: 0 8px 8px 0;
            font-size: 17px;
            transition: all .3s ease;
        }
        .puja-mega-search .hm-searchbox > button:hover {
            background: #610233;
            color: #fff;
        }
        .puja-mega-panel {
            position: absolute;
            top: calc(100% + 50px);
            left: 0;
            width: min(850px, calc(100vw - 30px));
            background: #fff;
            border-radius: 12px;
            border: 1px solid #eee5dc;
            box-shadow: 0 15px 45px rgba(0,0,0,.20);
            z-index: 999999;
            display: none;
            height: auto;
            max-height: 75vh;
            overflow: hidden;
        }
        .puja-mega-panel.mega-visible {
            display: flex;
            flex-direction: column;
            animation: megaSearchOpen .2s ease;
        }
        @keyframes megaSearchOpen {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .puja-mega-header {
            background: #610233;
            padding: 13px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }
        .puja-mega-header h5 {
            margin: 0;
            color: #FFF6E6;
            font-size: 14px;
            font-weight: 600;
        }
        .puja-mega-header span {
            color: #D3AE41;
            font-size: 11px;
        }
        .puja-mega-body {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            flex: 1 1 auto;
            min-height: 0;
            max-height: calc(75vh - 100px);
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #D3AE41 #FFF6E6;
        }

        .puja-mega-body::-webkit-scrollbar {
            width: 6px;
        }
        .puja-mega-body::-webkit-scrollbar-track {
            background: #FFF6E6;
        }
        .puja-mega-body::-webkit-scrollbar-thumb {
            background: #D3AE41;
            border-radius: 10px;
        }
        .puja-mega-column {
            min-width: 0;
            padding: 18px;
            overflow: visible;
        }
        .puja-mega-column {
            display: none;
        }
        .puja-mega-column.has-search-results {
            display: block;
        }

        .puja-mega-no-results {
            display: none;
            padding: 34px 18px;
            text-align: center;
            color: #777;
        }

        .puja-mega-no-results > i {
            display: block;
            margin-bottom: 12px;
            color: #D3AE41;
            font-size: 30px;
        }

        .puja-mega-no-results strong {
            display: block;
            color: #610233;
            font-size: 15px;
            margin-bottom: 5px;
        }

        .puja-mega-no-results p {
            margin: 0;
            font-size: 12px;
        }
        .puja-mega-column {
            border-right: 1px solid #eee5dc;
        }
        .puja-mega-column:last-child {
            border-right: none;
        }
        .puja-mega-column-title {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #610233;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 13px;
            padding-bottom: 12px;
            border-bottom: 2px solid #D3AE41;
        }

        .puja-mega-column-title i {
            font-size: 17px;
            color: #D3AE41;
        }
        .puja-mega-item {
            display: none !important;
            align-items: center;
            gap: 12px;
            padding: 11px 10px;
            border-radius: 7px;
            border-bottom: 1px solid #f3eee9;
            text-decoration: none !important;
            transition: all .25s ease;
            background: #fff;
        }
        .puja-mega-item.search-match {
            display: flex !important;
        }

        .puja-mega-item:hover {
            background: #FFF6E6;
            padding-left: 15px;
        }
        .puja-mega-item-icon {
            width: 36px;
            height: 36px;
            min-width: 36px;

            border-radius: 8px;
            background: #FFF6E6;
            color: #610233;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .puja-mega-item-content {
            flex: 1;
            min-width: 0;
        }
        .puja-mega-item-content strong {
            display: block;
            color: #610233;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.5;
        }

        .puja-mega-item-content small {
            display: block;
            color: #999;
            font-size: 11px;
            margin-top: 3px;
        }
        .puja-mega-item-arrow {
            color: #D3AE41;
            font-size: 13px;
        }
        .puja-mega-empty {
            display: none;
            padding: 25px 10px;
            text-align: center;
            color: #999;
            font-size: 12px;
        }
        .puja-mega-empty i {
            display: block;
            font-size: 25px;
            color: #D3AE41;
            margin-bottom: 8px;
        }
        .puja-mega-footer {
            background: #FFF6E6;
            padding: 11px 18px;
            text-align: center;
            color: #777;
            font-size: 11px;
            flex-shrink: 0;
        }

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
            transition: all .3s ease;
            box-shadow: 0 3px 8px rgba(0,0,0,.12);
        }

        .ht-menu li a i {
            font-size: 15px;
        }

        .ht-menu li:nth-child(1) a {
            background: linear-gradient(135deg,#370954,#370953);border: 1px solid #fff;
        }

        .ht-menu li:nth-child(1) a:hover {
            background: linear-gradient(135deg,#2451d8,#1d35db);
            transform: translateY(-3px);
        }

        .ht-menu li:nth-child(2) a {
            background: linear-gradient(135deg,#9306c6,#8405ae);
        }

        .ht-menu li:nth-child(2) a:hover {
            background: linear-gradient(135deg,#7020ba,#3800b0);
            transform: translateY(-3px);
        }

        .ht-menu li:nth-child(3) a {
            background: linear-gradient(135deg,#f7971e,#ffd200);
            color: #333 !important;
        }

        .ht-menu li:nth-child(3) a:hover {
            background: linear-gradient(135deg,#e8870c,#edbd00);
            transform: translateY(-3px);
        }

        .ht-menu li a[href*="logout"] {
            background: linear-gradient(135deg,#eb3349,#f45c43);
        }

        .ht-menu li a[href*="logout"]:hover {
            background: linear-gradient(135deg,#c81e35,#dc4435);
            transform: translateY(-3px);
        }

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
            transition: all .3s ease-in-out;
        }

        .hb-menu nav > ul > li > a {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 7px 22px;
            color: #610233;
            font-weight: 600;
            transition: all .3s ease-in-out;
        }

        .hb-menu nav > ul > li > a i {
            color: inherit;
            transition: all .3s ease-in-out;
        }

        .hb-menu nav > ul > li:hover {
            background: #D3AE41;
        }

        .hb-menu nav > ul > li:hover > a,
        .hb-menu nav > ul > li:hover > a i {
            color: #fff !important;
        }

        .hb-menu nav > ul > li.active {
            background: #610233 !important;
        }

        .hb-menu nav > ul > li.active > a,
        .hb-menu nav > ul > li.active > a i {
            color: #D3AE41 !important;
        }

        .hb-menu nav > ul > li.active:hover {
            background: #501333 !important;
        }

        .hb-menu nav > ul > li .hb-dropdown {
            background: #fff;
            border-top: 3px solid #610233;
            min-width: 220px;
            z-index: 9999;
        }

        .hb-menu nav > ul > li .hb-dropdown li a {
            display: block;
            padding: 10px 15px;
            color: #610233;
            transition: all .3s ease;
        }

        .hb-menu nav > ul > li .hb-dropdown li a:hover {
            background: #D3AE41;
            color: #fff !important;
        }

        .hb-menu nav > ul > li.dropdown-holder.active > a {
            color: #fff !important;
        }

        /* =========================================
           WHATSAPP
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
            box-shadow: 0 4px 12px rgba(0,0,0,.25);
            transition: all .3s ease;
        }

        .whatsapp-float:hover {
            background: #20b957;
            color: #fff !important;
            transform: scale(1.08);
        }

        .whatsapp-float i {
            line-height: 1;
        }
        li.linkedin {
            background: #007bff;
        }
        @media (max-width: 991px) {
            .puja-mega-panel {
                width: min(850px, calc(100vw - 30px));
            }
        }

        @media (max-width: 767px) {
            .puja-mega-panel {
                width: calc(100vw - 30px);
                left: 50%;
                max-height: 40vh;
                overflow: hidden;
                transform: translateX(-50%);
            }
            .puja-mega-panel.mega-visible {
                animation: none;
            }
            .puja-mega-body {
                grid-template-columns: 1fr;
                max-height: calc(75vh - 100px);
                overflow-y: auto;
                overflow-x: hidden;
                -webkit-overflow-scrolling: touch;
                overscroll-behavior: contain;
            }
            .puja-mega-column {
                border-right: none;
                border-bottom: 1px solid #eee5dc;
            }
            .puja-mega-column:last-child {
                border-bottom: none;
            }
            .puja-mega-column {
                padding: 14px;
            }
            .puja-mega-header {
                padding: 12px;
            }
            .puja-mega-column-title {
                font-size: 13px;
            }
            .puja-mega-item-content strong {
                font-size: 12px;
            }
            .whatsapp-float {
                width: 52px;
                height: 52px;
                bottom: 18px;
                right: 18px;
                font-size: 27px;
            }
        }
        @media (max-width: 400px) {
            .puja-mega-search .hm-searchbox .nice-select {
                width: 110px;
                min-width: 110px;
                padding-left: 7px;
                font-size: 10px;
            }
            .puja-mega-search .search-input-wrapper input {
                font-size: 11px;
                padding: 0 7px;
            }
            .puja-mega-search .hm-searchbox > button {
                width: 40px;
                min-width: 40px;
            }
        }
    </style>
</head>

<body>
<div class="body-wrapper">

    <!-- HEADER -->
    <header>
        <div class="header-middle pl-sm-0 pr-sm-0 pl-xs-0 pr-xs-0">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-3">
                        <div class="header-top-left logo pb-sm-30 pb-xs-30">
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('assets/frontend/assets/images/menu/logo/All-Sanatan-Golden-Temple-Emblem.png') }}"
                                     alt="All Sanatan Logo">
                            </a>
                        </div>
                    </div>

                    <!-- PREMIUM MEGA SEARCH -->
                    <div class="col-lg-4 pl-0 ml-sm-15 ml-xs-15 p-4">
                        <div class="puja-mega-search">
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
                                           placeholder="Search Puja or Sanatan Event..."
                                           autocomplete="off"
                                           aria-label="Search Puja or Sanatan Event"
                                           aria-controls="headerPujaResults"
                                           aria-expanded="false">
                                </div>
                                <button type="submit"  class="li-btn"  aria-label="Search">
                                    <i class="fa fa-search"></i>
                                </button>
                            </form>
                            <div class="puja-mega-panel"  id="headerPujaResults">
                                <div class="puja-mega-header">
                                    <h5>
                                        <i class="fas fa-search mr-2"></i>
                                        Search Results
                                    </h5>
                                    <span id="megaSearchCount">0 Results</span>
                                </div>
                                <div class="puja-mega-body" id="headerPujaSearchBody">
                                    <div class="puja-mega-column" id="pujaSearchColumn">
                                        <div class="puja-mega-column-title">
                                            <i class="fas fa-praying-hands"></i>
                                            Puja & Rituals
                                        </div>
                                        <div id="headerPujaList">
                                            @foreach($headerPujas as $puja)
                                                <a href="{{ route('frontend.puja.show', $puja->slug) }}"
                                                    class="puja-mega-item header-search-item header-puja-item" data-type="puja"
                                                    data-name="{{ $puja->name }}" data-temple-slug="{{ $headerTemples->firstWhere('id', $puja->temple_id)?->slug ?? '' }}">
                                                    <div class="puja-mega-item-icon">
                                                        <i class="fas fa-leaf"></i>
                                                    </div>
                                                    <div class="puja-mega-item-content">
                                                        <strong class="product-name">
                                                            {{ $puja->name }}
                                                        </strong>
                                                        <small>
                                                            Puja & Rituals
                                                        </small>
                                                    </div>
                                                    <i class="fas fa-chevron-right puja-mega-item-arrow"></i>

                                                </a>
                                            @endforeach

                                        </div>
                                        <div class="puja-mega-empty" id="headerPujaEmpty">
                                            <i class="fas fa-search"></i>
                                            No matching Puja found.
                                        </div>
                                    </div>
                                    <div class="puja-mega-column" id="sanatanSearchColumn">
                                        <div class="puja-mega-column-title">
                                            <i class="fas fa-calendar-alt"></i>
                                            Sanatan Events
                                        </div>
                                        <div id="headerSanatanList">
                                            @foreach($headerSanatanSearchItems as $sanatan)
                                                <a href="{{ route('frontend.sanatanevents.show', ['slug' => $sanatan->slug]) }}"
                                                    class="puja-mega-item header-search-item header-sanatan-item" data-type="sanatan"
                                                    data-name="{{ $sanatan->name }}" data-program-type="{{ $sanatan->program_type ?? '' }}">
                                                    <div class="puja-mega-item-icon">
                                                        <i class="fas fa-calendar-day"></i>
                                                    </div>
                                                    <div class="puja-mega-item-content">
                                                        <strong class="product-name">
                                                            {{ $sanatan->name }}
                                                        </strong>
                                                        <small>
                                                            Sanatan Event - {{ $sanatan->program_type }}
                                                        </small>
                                                    </div>
                                                    <i class="fas fa-chevron-right puja-mega-item-arrow"></i>
                                                </a>
                                            @endforeach
                                        </div>
                                        <div class="puja-mega-empty"  id="headerSanatanEmpty">
                                            <i class="fas fa-calendar-times"></i>
                                            No matching Sanatan Event found.
                                        </div>
                                    </div>
                                    <div class="puja-mega-column" id="onlinePujaSearchColumn">
                                        <div class="puja-mega-column-title">
                                            <i class="fas fa-pray"></i>
                                            Online Puja
                                        </div>
                                        <div id="headerOnlinePujaList">
                                            @foreach($headerOnlinePujas as $onlinePuja)
                                                <a href="{{ route('frontend.online-puja.show', ['slug' => $onlinePuja->slug]) }}"
                                                    class="puja-mega-item header-search-item header-online-puja-item"
                                                    data-type="online-puja"
                                                    data-name="{{ $onlinePuja->title }}">
                                                    <div class="puja-mega-item-icon">
                                                        <i class="fas fa-hands-praying"></i>
                                                    </div>
                                                    <div class="puja-mega-item-content">
                                                        <strong class="product-name">
                                                            {{ $onlinePuja->title }}
                                                        </strong>
                                                        <small>Online Puja</small>
                                                    </div>
                                                    <i class="fas fa-chevron-right puja-mega-item-arrow"></i>
                                                </a>
                                            @endforeach
                                        </div>
                                        <div class="puja-mega-empty" id="headerOnlinePujaEmpty">
                                            <i class="fas fa-search"></i>
                                            No matching Online Puja found.
                                        </div>
                                    </div>
                                </div>
                                <div class="puja-mega-no-results" id="headerNoResults">
                                    <i class="fas fa-search"></i>
                                    <strong>No matching keyword found.</strong>
                                    <p>Please try another search keyword.</p>
                                </div>
                                <div class="puja-mega-footer">
                                    <i class="fas fa-info-circle"></i>
                                    Select a result to explore more details.
                                </div>
                            </div>
                        </div>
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
                                            Login
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('customer.register') }}">
                                            <i class="fa fa-user-plus"></i>
                                            Registration
                                        </a>
                                    </li>
                                @endauth
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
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

                                    <li class="{{ request()->routeIs('tickit-booking.*') ? 'active' : '' }}">
                                        <a href="{{ route('tickit-booking.tickitfillter') }}">
                                            <i class="fa fa-ticket" aria-hidden="true"></i>
                                            Darshan & Ticket
                                        </a>
                                    </li>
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

    <div class="footer">

        <div class="footer-static-middle">
            <div class="container">
                <div class="footer-logo-wrap pt-50 pb-35">
                    <div class="row">

                        <!-- FOOTER ABOUT -->
                        <div class="col-lg-2 col-md-2">
                            <div class="footer-logo">
                                <img src="{{ asset('assets/frontend/assets/images/menu/logo/All-Sanatan-Golden-Temple-Emblem.png') }}" alt="Footer Logo">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <p class="info">
                                Your trusted destination for online puja and temple booking.
                                Explore sacred temples across India, book divine rituals and
                                special pujas online, and participate in spiritual ceremonies
                                from anywhere.
                            </p>
                        </div>
                        <!-- QUICK LINKS -->
                        <div class="col-lg-2">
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
                                        <a href="{{ route('frontend.our-temples') }}">Temples</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.puja') }}">Puja & Rituals</a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="footer-block">
                                <h3 class="footer-block-title">Quick Links</h3>
                                <ul>
                                    <li>
                                        <a href="{{ route('frontend.online-puja.index') }}">Online Puja</a>
                                    </li>

                                    <li>
                                        <a href="{{ route('tickit-booking.tickitfillter') }}">Darshan & Ticket</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.sanatanevents') }}">Festival & Events</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.contact-us') }}">Contact Us</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('event-creator.register') }}">Event Creator Registration</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('temple.register') }}">Temple Registration</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- SOCIAL LINKS -->
                        <div class="col-lg-3">
                            <div class="footer-block mb-10">
                                <h3 class="footer-block-title">Follow Us</h3>

                                <ul class="social-link">
                                    <li class="facebook">
                                        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" title="Facebook">
                                            <i class="fa-brands fa-facebook-f"></i>
                                        </a>
                                    </li>

                                    <li class="instagram">
                                        <a href="https://www.instagram.com/" target="_blank"  rel="noopener noreferrer" title="Instagram">
                                            <i class="fa-brands fa-instagram"></i>
                                        </a>
                                    </li>

                                    <li class="youtube">
                                        <a href="https://www.youtube.com/" target="_blank"  rel="noopener noreferrer" title="YouTube">
                                            <i class="fa-brands fa-youtube"></i>
                                        </a>
                                    </li>

                                    <li class="twitter">
                                        <a href="https://x.com/" target="_blank" rel="noopener noreferrer"  title="X">
                                            <i class="fa-brands fa-x-twitter"></i>
                                        </a>
                                    </li>

                                    <li class="linkedin">
                                        <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer"  title="LinkedIn">
                                            <i class="fa-brands fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                    <li class="google-plus">
                                        <a href="https://plus.google.com/" target="_blank" rel="noopener noreferrer" title="Google Plus">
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
                                © {{ date('Y') }} All Sanatan. All Rights Reserved.| Developed &amp; Marketed by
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

<script>
$(document).ready(function () {
    const $searchInput = $('#headerPujaSearch');
    const $results = $('#headerPujaResults');
    const $searchBody = $('#headerPujaSearchBody');
    const $noResults = $('#headerNoResults');
    const $templeSelect = $('#headerTempleSelect');
    const $searchForm = $('#pujaSearchForm');
    const $pujaItems = $('.header-puja-item');
    const $sanatanItems = $('.header-sanatan-item');
    const $onlinePujaItems = $('.header-online-puja-item');
    const $pujaColumn = $('#pujaSearchColumn');
    const $sanatanColumn = $('#sanatanSearchColumn');
    const $onlinePujaColumn = $('#onlinePujaSearchColumn');
    const $searchCount = $('#megaSearchCount');
    function normalizeText(value) {
        return String(value || '').toLowerCase().trim().replace(/\s+/g, ' ');
    }
    function openMegaSearch() {
        $results.addClass('mega-visible');
        $searchInput.attr('aria-expanded', 'true');
    }
    function closeMegaSearch() {
        $results.removeClass('mega-visible');
        $searchInput.attr('aria-expanded', 'false');
    }
    function resetSearchResults() {
        $pujaItems.removeClass('search-match');
        $sanatanItems.removeClass('search-match');
        $onlinePujaItems.removeClass('search-match');
        $pujaColumn.removeClass('has-search-results');
        $sanatanColumn.removeClass('has-search-results');
        $onlinePujaColumn.removeClass('has-search-results');
        $('#headerPujaEmpty, #headerSanatanEmpty, #headerOnlinePujaEmpty').hide();
        $noResults.hide();
    }
    function filterHeaderSearch() {
        const search = normalizeText($searchInput.val());
        const templeSlug = String($templeSelect.val() || '');
        resetSearchResults();
        if (!search) {
            $searchCount.text('0 Results');
            $searchBody.show();
            closeMegaSearch();
            return { pujaCount: 0, sanatanCount: 0, onlinePujaCount: 0, total: 0 };
        }
        let pujaCount = 0;
        let sanatanCount = 0;
        let onlinePujaCount = 0;
        $pujaItems.each(function () {
            const $item = $(this);
            const name = normalizeText($item.attr('data-name') || $item.find('.product-name').text());
            const itemTempleSlug = String($item.attr('data-temple-slug') || '');
            if (name.includes(search) && (!templeSlug || itemTempleSlug === templeSlug)) {
                $item.addClass('search-match');
                pujaCount++;
            }
        });
        // Sanatan Events: match event name or program type.
        $sanatanItems.each(function () {
            const $item = $(this);
            const name = normalizeText($item.attr('data-name') || $item.find('.product-name').text());
            const programType = normalizeText($item.attr('data-program-type'));
            if (name.includes(search) || programType.includes(search)) {
                $item.addClass('search-match');
                sanatanCount++;
            }
        });
        $onlinePujaItems.each(function () {
            const $item = $(this);
            const title = normalizeText($item.attr('data-name') || $item.find('.product-name').text());
            if (title.includes(search)) {
                $item.addClass('search-match');
                onlinePujaCount++;
            }
        });
        $pujaColumn.toggleClass('has-search-results', pujaCount > 0);
        $sanatanColumn.toggleClass('has-search-results', sanatanCount > 0);
        $onlinePujaColumn.toggleClass('has-search-results', onlinePujaCount > 0);
        const total = pujaCount + sanatanCount + onlinePujaCount;
        $searchCount.text(total + (total === 1 ? ' Result' : ' Results'));
        if (total > 0) {
            $searchBody.css('display', 'grid');
            $noResults.hide();
        } else {
            $searchBody.hide();
            $noResults.show();
        }
        openMegaSearch();
        return { pujaCount, sanatanCount, onlinePujaCount, total };
    }
    $searchInput.on('input', filterHeaderSearch);
    $searchInput.on('focus', function () {
        if ($.trim($(this).val()) !== '') filterHeaderSearch();
    });
    $templeSelect.on('change', function () {
        if ($.trim($searchInput.val()) !== '') filterHeaderSearch();
    });
    $searchForm.on('submit', function (e) {
        e.preventDefault();
        if (!normalizeText($searchInput.val())) {
            closeMegaSearch();
            return;
        }
        const result = filterHeaderSearch();
        const $firstResult = $results.find('.header-search-item.search-match').first();
        if (result.total > 0 && $firstResult.length) {
            const targetUrl = $firstResult.attr('href');
            if (targetUrl) window.location.href = targetUrl;
        }
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.puja-mega-search').length) closeMegaSearch();
    });
    $searchInput.on('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMegaSearch();
            $(this).blur();
        }
    });
    $results.on('click', '.header-search-item', closeMegaSearch);
    $results.on('wheel touchmove', '.puja-mega-body', function (e) {
        e.stopPropagation();
    });
    resetSearchResults();
    $searchBody.show();
    $searchCount.text('0 Results');
    closeMegaSearch();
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
        confirmButtonColor: '#610233'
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
</html>