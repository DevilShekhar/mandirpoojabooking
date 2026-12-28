<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Metaverse Info - Dashboard </title>
    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bundles/summernote/summernote-bs4.css') }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style-new.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/select-2.css') }}">

    <link rel='shortcut icon' type='image/x-icon' href="{{ asset('assets/img/favicon.png') }}" />
    <style>
        .select2-container {
            width: 100% !important
        }

        .select2-container .select2-selection--single {
            height: 42px;
            border: 1px solid #e4e6fc;
            border-radius: 4px
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
            padding-left: 12px;
            color: #495057;
            font-size: 14px
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
            right: 8px
        }

        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #6777ef;
            box-shadow: 0 0 0 2px rgba(103, 119, 239, .1)
        }

        .select2-dropdown {
            border: 1px solid #e4e6fc;
            border-radius: 4px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08)
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #e4e6fc;
            border-radius: 4px;
            padding: 7px 10px
        }

        .select2-container--default .select2-results__option {
            padding: 8px 12px;
            font-size: 14px
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: #6777ef
        }
        .sidebar-brand a img {
            height: 90px;
        }
    </style>
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar sticky">
                <div class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg
									collapse-btn"> <i data-feather="align-justify"></i></a></li>
                        <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                                <i data-feather="maximize"></i>
                            </a></li>
                        <li>
                            <form class="form-inline mr-auto">
                                <div class="search-element">
                                    <input class="form-control" type="search" placeholder="Search" aria-label="Search"
                                        data-width="200">
                                    <button class="btn" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </li>
                    </ul>
                </div>
                <ul class="navbar-nav navbar-right">
                    <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown"
                            class="nav-link nav-link-lg message-toggle"><i data-feather="mail"></i>
                            <span class="badge headerBadge1">
                                6 </span> </a>
                        <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                            <div class="dropdown-header">
                                Messages
                                <div class="float-right">
                                    <a href="#">Mark All As Read</a>
                                </div>
                            </div>
                            <div class="dropdown-list-content dropdown-list-message">
                                <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar
											text-white"> <img alt="image" src="assets/img/users/user-1.png" class="rounded-circle">
                                    </span> <span class="dropdown-item-desc"> <span class="message-user">John
                                            Deo</span>
                                        <span class="time messege-text">Please check your mail !!</span>
                                        <span class="time">2 Min Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                                        <img alt="image" src="assets/img/users/user-2.png" class="rounded-circle">
                                    </span> <span class="dropdown-item-desc"> <span class="message-user">Sarah
                                            Smith</span> <span class="time messege-text">Request for leave
                                            application</span>
                                        <span class="time">5 Min Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                                        <img alt="image" src="assets/img/users/user-5.png" class="rounded-circle">
                                    </span> <span class="dropdown-item-desc"> <span class="message-user">Jacob
                                            Ryan</span> <span class="time messege-text">Your payment invoice is
                                            generated.</span> <span class="time">12 Min Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                                        <img alt="image" src="assets/img/users/user-4.png" class="rounded-circle">
                                    </span> <span class="dropdown-item-desc"> <span class="message-user">Lina
                                            Smith</span> <span class="time messege-text">hii John, I have upload
                                            doc
                                            related to task.</span> <span class="time">30
                                            Min Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                                        <img alt="image" src="assets/img/users/user-3.png" class="rounded-circle">
                                    </span> <span class="dropdown-item-desc"> <span class="message-user">Jalpa
                                            Joshi</span> <span class="time messege-text">Please do as specify.
                                            Let me
                                            know if you have any query.</span> <span class="time">1
                                            Days Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                                        <img alt="image" src="assets/img/users/user-2.png" class="rounded-circle">
                                    </span> <span class="dropdown-item-desc"> <span class="message-user">Sarah
                                            Smith</span> <span class="time messege-text">Client Requirements</span>
                                        <span class="time">2 Days Ago</span>
                                    </span>
                                </a>
                            </div>
                            <div class="dropdown-footer text-center">
                                <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown"
                            class="nav-link notification-toggle nav-link-lg"><i data-feather="bell" class="bell"></i>
                        </a>
                        <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                            <div class="dropdown-header">
                                Notifications
                                <div class="float-right">
                                    <a href="#">Mark All As Read</a>
                                </div>
                            </div>
                            <div class="dropdown-list-content dropdown-list-icons">
                                <a href="#" class="dropdown-item dropdown-item-unread"> <span
                                        class="dropdown-item-icon bg-primary text-white"> <i class="fas
												fa-code"></i>
                                    </span> <span class="dropdown-item-desc"> Template update is
                                        available now! <span class="time">2 Min
                                            Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span
                                        class="dropdown-item-icon bg-info text-white"> <i class="far
												fa-user"></i>
                                    </span> <span class="dropdown-item-desc"> <b>You</b> and <b>Dedik
                                            Sugiharto</b> are now friends <span class="time">10 Hours
                                            Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span
                                        class="dropdown-item-icon bg-success text-white"> <i class="fas
												fa-check"></i>
                                    </span> <span class="dropdown-item-desc"> <b>Kusnaedi</b> has
                                        moved task <b>Fix bug header</b> to <b>Done</b> <span class="time">12
                                            Hours
                                            Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span
                                        class="dropdown-item-icon bg-danger text-white"> <i
                                            class="fas fa-exclamation-triangle"></i>
                                    </span> <span class="dropdown-item-desc"> Low disk space. Let's
                                        clean it! <span class="time">17 Hours Ago</span>
                                    </span>
                                </a> <a href="#" class="dropdown-item"> <span
                                        class="dropdown-item-icon bg-info text-white"> <i class="fas
												fa-bell"></i>
                                    </span> <span class="dropdown-item-desc"> Welcome to Otika
                                        template! <span class="time">Yesterday</span>
                                    </span>
                                </a>
                            </div>
                            <div class="dropdown-footer text-center">
                                <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown">
                        <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                            @if(auth()->user()->profile)
                                <img alt="image" src="{{ asset('storage/' . auth()->user()->profile) }}"  class="user-img-radious-style">
                            @else
                                <img alt="image" src="{{ asset('assets/img/user.png') }}" class="user-img-radious-style">
                            @endif
                            <span class="d-sm-none d-lg-inline-block"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right pullDown">
                            <div class="dropdown-title">
                                Hello {{ auth()->user()->name }}
                            </div>

                            <a href="{{ route('admin.profile.index') }}" class="dropdown-item has-icon">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="{{ route('password.index') }}" class="dropdown-item has-icon">
                                <i class="fas fa-key"></i> Change Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('logout') }}" class="dropdown-item has-icon text-danger"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>
            <div class="main-sidebar sidebar-style-2">
                <aside id="sidebar-wrapper">

                    <div class="sidebar-brand">
                        <a href="{{ route('dashboard') }}">
                            <img alt="image" src="{{ asset('assets/img/logo.png') }}" />
                        </a>
                    </div>

                    <ul class="sidebar-menu">

                        <li class="menu-header">Main</li>

                        <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <a href="{{ route('dashboard') }}" class="nav-link">
                                <i data-feather="monitor"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        @can('reports.view')
                            <li class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                <a href="javascript:void(0);" class="nav-link has-dropdown">
                                    <i data-feather="bar-chart-2"></i>
                                    <span>Reports</span>
                                </a>

                                <ul class="dropdown-menu">

                                    {{-- Mandir Pandit Report --}}
                                    <li class="{{ request()->routeIs('reports.mandir-puja-pandit.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.mandir-puja-pandit.index') }}">
                                            <i data-feather="file-text"></i>
                                            Mandir Pandit
                                        </a>
                                    </li>

                                    {{-- Sanatan Events Report --}}
                                    <li class="{{ request()->routeIs('reports.event-booking-completed.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.event-booking-completed.index') }}">
                                            <i data-feather="calendar"></i>
                                            Sanatan Events
                                        </a>
                                    </li>

                                    {{-- Store Manager Report --}}
                                    <li class="{{ request()->routeIs('reports.store-manager-completed.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.store-manager-completed.index') }}">
                                            <i data-feather="package"></i>
                                            Store Manager
                                        </a>
                                    </li>
                                    {{-- Ticket Booking Temple Report --}}
                                    <li class="{{ request()->routeIs('reports.ticket-booking-temple-reports.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.ticket-booking-temple-reports.index') }}">
                                            <i data-feather="tag"></i>
                                            Ticket Booking Temple
                                        </a>
                                    </li>
                                    @can('reports.overall-business')
                                    <li class="{{ request()->routeIs('reports.overall-business-performance.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.overall-business-performance.index') }}">
                                            <i data-feather="trending-up"></i>
                                            Overall Business 
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.daily-to-yearly-revenue')
                                    <li class="{{ request()->routeIs('reports.revenue-period.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.revenue-period.index') }}">
                                            <i data-feather="bar-chart-2"></i>
                                            Revenue Report
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.temple-wise-revenue')
                                    <li class="{{ request()->routeIs('reports.temple-wise-revenue.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.temple-wise-revenue.index') }}">
                                            <i data-feather="home"></i>
                                            Temple-wise Revenue
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.booking-summary')
                                        <li class="{{ request()->routeIs('reports.booking-summary.*') ? 'active' : '' }}">
                                            <a href="{{ route('reports.booking-summary.index') }}">
                                                <i data-feather="clipboard"></i>
                                                Booking Summary
                                            </a>
                                        </li>
                                    @endcan
                                    @can('reports.daily-to-yearly-booking-revenue')
                                        <li class="{{ request()->routeIs('reports.booking-period.*') ? 'active' : '' }}">
                                            <a href="{{ route('reports.booking-period.index') }}">
                                                <i data-feather="calendar"></i>
                                                Booking Period Report
                                            </a>
                                        </li>
                                    @endcan
                                    @can('reports.service-wise-booking')
                                    <li class="{{ request()->routeIs('reports.service-wise-booking.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.service-wise-booking.index') }}">
                                            <i data-feather="list"></i>
                                            Service-wise Booking
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.repeat-customer')
                                    <li class="{{ request()->routeIs('reports.repeat-customer.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.repeat-customer.index') }}">
                                            <i data-feather="users"></i>
                                            Repeat Customer
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.temple-performance')
                                    <li class="{{ request()->routeIs('reports.temple-performance.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.temple-performance.index') }}">
                                            <i data-feather="activity"></i>
                                            Temple Performance
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.pujari-assignment-performance')
                                    <li class="{{ request()->routeIs('reports.pujari-assignment-performance.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.pujari-assignment-performance.index') }}">
                                            <i data-feather="user-check"></i>
                                            Pujari Assigned
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.payment-transactions')
                                    <li class="{{ request()->routeIs('reports.payment-transactions.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.payment-transactions.index') }}">
                                            <i data-feather="credit-card"></i>
                                            Payment Transaction
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.refund-financial-reconciliation')
                                    <li class="{{ request()->routeIs('reports.refund-financial-reconciliation.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.refund-financial-reconciliation.index') }}">
                                            <i data-feather="refresh-cw"></i>
                                            Refund & Financial Reconciliation
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.state-wise-revenue')
                                    <li class="{{ request()->routeIs('reports.state-wise-revenue.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.state-wise-revenue.index') }}">
                                            <i data-feather="map"></i>
                                            State-wise Revenue
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports.city-wise-revenue')
                                    <li class="{{ request()->routeIs('reports.city-wise-revenue-booking.*') ? 'active' : '' }}">
                                        <a href="{{ route('reports.city-wise-revenue-booking.index') }}">
                                            <i data-feather="map-pin"></i>
                                            City-wise Revenue 
                                        </a>
                                    </li>
                                    @endcan
                                    @can('reports-online-puja.index')
                                        <li class="{{ request()->routeIs('reports.online-puja-report.*') ? 'active' : '' }}">
                                            <a href="{{ route('reports.online-puja-report.index') }}">
                                                <i data-feather="book-open"></i>
                                                Online Puja Booking
                                            </a>
                                        </li>
                                    @endcan
                                    @can('reports.online-puja-details')
                                        <li class="{{ request()->routeIs('reports.online-puja-detailed.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('reports.online-puja-detailed.index') }}">
                                                <i data-feather="file-text"></i>
                                                <span>Online Puja Details</span>
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcan
                        
                        @can('home-banners.view')
                            <li class="{{ request()->routeIs('home-banners.*') ? 'active' : '' }}">
                                <a href="{{ route('home-banners.index') }}" class="nav-link">
                                    <i data-feather="image"></i>
                                    <span>Home Banners</span>
                                </a>
                            </li>
                        @endcan
                        
                        @canany(['santan-event-view','view-event-bookings','sanatan-event-types.index'])
                            <li class="{{ request()->routeIs('admin.sanatan-events.*', 'customer.sanatan-event-bookings.*', 'sanatan-event-types.*') ? 'active' : '' }}">
                                <a href="javascript:void(0);" class="nav-link has-dropdown">
                                    <i data-feather="calendar"></i>
                                    <span>Sanatan Events</span>
                                </a>
                                <ul class="dropdown-menu">
                                    @can('santan-event-view')
                                        <li class="{{ request()->routeIs('admin.sanatan-events.*') ? 'active' : '' }}">
                                            <a href="{{ route('admin.sanatan-events.index') }}">
                                                <i data-feather="calendar"></i>
                                                Manage Events
                                            </a>
                                        </li>
                                    @endcan
                                    @can('sanatan-event-types.index')
                                        <li class="{{ request()->routeIs('sanatan-event-types.*') ? 'active' : '' }}">
                                            <a href="{{ route('sanatan-event-types.index') }}">
                                                <i data-feather="layers"></i>
                                                Sanatan Event Types
                                            </a>
                                        </li>
                                    @endcan
                                    @can('view-event-bookings')
                                        <li class="{{ request()->routeIs('customer.sanatan-event-bookings.index') ? 'active' : '' }}">
                                            <a href="{{ route('customer.sanatan-event-bookings.index') }}">
                                                <i data-feather="list"></i>
                                                All Bookings
                                            </a>
                                        </li>
                                        <li class="{{ request()->routeIs('customer.sanatan-event-bookings.confirmed') ? 'active' : '' }}">
                                            <a href="{{ route('customer.sanatan-event-bookings.confirmed') }}">
                                                <i data-feather="check-square"></i>
                                                Confirmed Bookings
                                            </a>
                                        </li>
                                        <li class="{{ request()->routeIs('customer.sanatan-event-bookings.completed') ? 'active' : '' }}">
                                            <a href="{{ route('customer.sanatan-event-bookings.completed') }}">
                                                <i data-feather="check-circle"></i>
                                                Completed Bookings
                                            </a>
                                        </li>
                                        <li class="{{ request()->routeIs('customer.sanatan-event-bookings.cancelled') ? 'active' : '' }}">
                                            <a href="{{ route('customer.sanatan-event-bookings.cancelled') }}">
                                                <i data-feather="x-circle"></i>
                                                Cancelled Bookings
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcanany
                       
                        {{-- Puja --}}
                        @canany(['puja-review-rating','puja-categories.view','pujas.view','puja-packages.view','samgri-booking.view','samgri-booking-completed.view'])
                            <li class="dropdown {{ request()->routeIs('admin.puja-reviews.*', 'puja-categories.*', 'pujas.*', 'puja-packages.*', 'package-features.*', 'package-addons.*', 'puja-schedules.*', 'puja-bookings.*', 'samgri-booking.*', 'completed-samgri-booking.*') ? 'active' : '' }}">
                                <a href="javascript:void(0);" class="nav-link has-dropdown">
                                    <i data-feather="heart"></i>
                                    <span>Mandir Puja</span>
                                </a>
                                <ul class="dropdown-menu">
                                    @can('puja-categories.view')
                                        <li class="{{ request()->routeIs('puja-categories.*') ? 'active' : '' }}">
                                            <a href="{{ route('puja-categories.index') }}">
                                                <i data-feather="list"></i>
                                                Puja Categories
                                            </a>
                                        </li>
                                    @endcan
                                    @can('pujas.view')
                                        <li class="{{ request()->routeIs('pujas.*') ? 'active' : '' }}">
                                            <a href="{{ route('pujas.index') }}">
                                                <i data-feather="heart"></i>
                                                Pujas
                                            </a>
                                        </li>
                                    @endcan
                                    @can('puja-review-rating')
                                        <li class="{{ request()->routeIs('admin.puja-reviews.*') ? 'active' : '' }}">
                                            <a href="{{ route('admin.puja-reviews.index') }}">
                                                <i data-feather="star"></i>
                                                Reviews & Ratings
                                            </a>
                                        </li>
                                    @endcan
                                    @can('samgri-booking.view')
                                        <li class="{{ request()->routeIs('samgri-booking.*') ? 'active' : '' }}">
                                            <a href="{{ route('samgri-booking.index') }}">
                                                <i data-feather="package"></i>
                                                Samagri Bookings
                                            </a>
                                        </li>
                                    @endcan
                                    @can('samgri-booking-completed.view')
                                        <li class="{{ request()->routeIs('completed-samgri-booking.*') ? 'active' : '' }}">
                                            <a href="{{ route('completed-samgri-booking.index') }}">
                                                <i data-feather="check-circle"></i>
                                                Completed Samagri
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcanany
                        @can('puja-bookings-order.view')
                            <li class="dropdown {{ request()->routeIs('booking-puja-order.*') ? 'active' : '' }}">
                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="shopping-cart"></i>
                                    <span>Mandir Puja Order</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="{{ request()->routeIs('booking-puja-order.successful') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('booking-puja-order.successful') }}">
                                            Assigned
                                        </a>
                                    </li>
                                    <li class="{{ request()->routeIs('booking-puja-order.failed') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('booking-puja-order.failed') }}">
                                            Failed
                                        </a>
                                    </li>
                                    <li class="{{ request()->routeIs('booking-puja-order.cancelled') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('booking-puja-order.cancelled') }}">
                                            Cancelled
                                        </a>
                                    </li>
                                    <li class="{{ request()->routeIs('booking-puja-order-completed') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('booking-puja-order-completed') }}">
                                            Completed
                                        </a>
                                    </li>
                                    @can('puja-bookings-order-not-reached.index')
                                        <li class="{{ request()->routeIs('booking-puja-order.not-reached') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('booking-puja-order.not-reached') }}">
                                                Not Reached
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcan                           
                        @if(auth()->user()->can('online-puja.view') || auth()->user()->can('online-puja-categories.view'))
                            <li class="{{ request()->routeIs('online-pujas.*') || request()->routeIs('online-puja-categories.*') ? 'active' : '' }}">
                                <a href="javascript:void(0);" class="nav-link has-dropdown">
                                    <i data-feather="sun"></i>
                                    <span>Online Puja</span>
                                </a>

                                <ul class="dropdown-menu">

                                    @can('online-puja-categories.view')
                                        <li class="{{ request()->routeIs('online-puja-categories.*') ? 'active' : '' }}">
                                            <a href="{{ route('online-puja-categories.index') }}">
                                                <i data-feather="list"></i>
                                                Category
                                            </a>
                                        </li>
                                    @endcan

                                    @can('online-puja.view')
                                        <li class="{{ request()->routeIs('online-pujas.index') || request()->routeIs('online-pujas.show') ? 'active' : '' }}">
                                            <a href="{{ route('online-pujas.index') }}">
                                                <i data-feather="book-open"></i>
                                                Online Puja
                                            </a>
                                        </li>
                                    @endcan

                                    {{-- Added Cancelled Bookings Sub-menu Link --}}
                                    @can('online-puja.cancelbooking')
                                        <li class="{{ request()->routeIs('online-pujas.cancelled-bookings') ? 'active' : '' }}">
                                            <a href="{{ route('online-pujas.cancelled-bookings') }}">
                                                <i data-feather="x-circle"></i>
                                                Cancelled Bookings
                                            </a>
                                        </li>
                                    @endcan
                                    @can('online-puja.completed')
                                        <li class="{{ request()->routeIs('online-pujas.completed') ? 'active' : '' }}">
                                            <a href="{{ route('online-pujas.completed') }}">
                                                <i data-feather="check-circle"></i>
                                                Completed Pujas
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endif
                                             
                        @can('all-templae-register.list')
                        <li class="{{ request()->routeIs('all-templae-register*') ? 'active' : '' }}">
                            <a href="{{ route('all-templae-register') }}" class="nav-link">
                                <i data-feather="clipboard"></i>
                                <span>Temple Registrations</span>
                            </a>
                        </li>
                        @endcan
                        @can('users.view')
                            <li class="dropdown {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="users"></i>
                                    <span>Users</span>
                                </a>

                                <ul class="dropdown-menu">

                                    @can('users.view')
                                        <li class="{{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('admin.users.index') }}">
                                                User Listing
                                            </a>
                                        </li>
                                    @endcan

                                    @can('users.create')
                                        <li class="{{ request()->routeIs('admin.users.create') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('admin.users.create') }}">
                                                Add User
                                            </a>
                                        </li>
                                    @endcan

                                </ul>
                            </li>
                        @endcan
                        @can('pandits.view')
                            <li class="dropdown {{ request()->routeIs('pandits.*') ? 'active' : '' }}">
                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="users"></i>
                                    <span>Pandit</span>
                                </a>

                                <ul class="dropdown-menu">

                                    @can('pandits.view')
                                        <li class="{{ request()->routeIs('pandits.index') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('pandits.index') }}">
                                                Pandit Listing
                                            </a>
                                        </li>
                                    @endcan

                                </ul>
                            </li>
                        @endcan
                        @can('samgri-product.view')
                            <li class="{{ request()->routeIs('admin.product-samgri.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.product-samgri.index') }}" class="nav-link">
                                    <i data-feather="clipboard"></i>
                                    <span>Product Samagri</span>
                                </a>
                            </li>
                        @endcan
                        @canany(['store-managers.view', 'store-managers.index', 'store-managers.create'])
                            <li class="dropdown {{ request()->routeIs('admin.store-managers.*') ? 'active' : '' }}">
                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="user-check"></i>
                                    <span>Store Manager</span>
                                </a>
                                <ul class="dropdown-menu">
                                    @canany(['store-managers.view', 'store-managers.index'])
                                        <li class="{{ request()->routeIs('admin.store-managers.index') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('admin.store-managers.index') }}">
                                                Store Manager Listing
                                            </a>
                                        </li>
                                    @endcanany
                                    @can('store-managers.create')
                                        <li class="{{ request()->routeIs('admin.store-managers.create') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('admin.store-managers.create') }}">
                                                Add Store Manager
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcanany
                        @can('darshan-verification-officers.view')
                            <li class="{{ request()->routeIs('admin.darshan-verification-officers.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.darshan-verification-officers.index') }}">
                                    <i data-feather="user-check"></i>
                                     Verification Officers
                                </a>
                            </li>
                        @endcan
                        @canany(['news.view', 'news.index', 'news.create'])
                            <li class="dropdown {{ request()->routeIs('my-news.*') ? 'active' : '' }}">
                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="file-text"></i>
                                    <span>My News</span>
                                </a>

                                <ul class="dropdown-menu">
                                    @canany(['news.view', 'news.index'])
                                        <li class="{{ request()->routeIs('my-news.index', 'my-news.show') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('my-news.index') }}">
                                                News Listing
                                            </a>
                                        </li>
                                    @endcanany

                                    @can('news.create')
                                        <li class="{{ request()->routeIs('my-news.create') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('my-news.create') }}">
                                                Add News
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcanany
                        @can('product-temple.view')
                         <li class="{{ request()->routeIs('admin.temple-products.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.temple-products.index') }}" class="nav-link">
                                <i data-feather="package"></i>
                                <span>Temple Products</span>
                            </a>
                        </li>
                        @endcan
                        
                        @can('roles.view')
                            <li class="dropdown {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="shield"></i>
                                    <span>Roles</span>
                                </a>

                                <ul class="dropdown-menu">

                                    @can('roles.view')
                                        <li class="{{ request()->routeIs('roles.index') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('roles.index') }}">
                                                Role Listing
                                            </a>
                                        </li>
                                    @endcan

                                    @can('roles.create')
                                        <li class="{{ request()->routeIs('roles.create') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('roles.create') }}">
                                                Add Role
                                            </a>
                                        </li>
                                    @endcan

                                </ul>
                            </li>
                        @endcan


                        {{-- Location --}}
                        @canany(['countries.view','states.view','districts.view','cities.view'])
                            <li class="dropdown {{ request()->routeIs('countries.*', 'states.*', 'districts.*', 'cities.*') ? 'active' : '' }}">

                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="map-pin"></i>
                                    <span>Location</span>
                                </a>

                                <ul class="dropdown-menu">

                                    @can('countries.view')
                                        <li class="{{ request()->routeIs('countries.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('countries.index') }}">
                                                Countries
                                            </a>
                                        </li>
                                    @endcan

                                    @can('states.view')
                                        <li class="{{ request()->routeIs('states.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('states.index') }}">
                                                States
                                            </a>
                                        </li>
                                    @endcan

                                    @can('districts.view')
                                        <li class="{{ request()->routeIs('districts.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('districts.index') }}">
                                                Districts
                                            </a>
                                        </li>
                                    @endcan

                                    @can('cities.view')
                                        <li class="{{ request()->routeIs('cities.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('cities.index') }}">
                                                Cities
                                            </a>
                                        </li>
                                    @endcan

                                </ul>
                            </li>
                        @endcanany
                        @canany(['temples.view', 'temple-timing-categories.view', 'temple-timings.view'])
                            <li class="dropdown {{ request()->routeIs('temples.*', 'temple-timing-categories.*', 'temple-timings.*') ? 'active' : '' }}">
                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="home"></i>
                                    <span>Temples</span>
                                </a>
                                <ul class="dropdown-menu">
                                    @can('temples.view')
                                        <li class="{{ request()->routeIs('temples.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('temples.index') }}">
                                                Temples
                                            </a>
                                        </li>
                                    @endcan
                                    @can('temple-timing-categories.view')
                                        <li class="{{ request()->routeIs('temple-timing-categories.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('temple-timing-categories.index') }}">
                                                Timing Categories
                                            </a>
                                        </li>
                                    @endcan
                                    @can('temple-timings.view')
                                        <li class="{{ request()->routeIs('temple-timings.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('temple-timings.index') }}">
                                                Temple Timings
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcanany
                        {{-- Deities --}}
                        @canany(['deities.view','temple-deities.view'])
                            <li class="dropdown {{ request()->routeIs('deities.*', 'temple-deities.*') ? 'active' : '' }}">
                                <a href="#" class="menu-toggle nav-link has-dropdown">
                                    <i data-feather="sun"></i>
                                    <span>Deity</span>
                                </a>
                                <ul class="dropdown-menu">
                                    @can('deities.view')
                                        <li class="{{ request()->routeIs('deities.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('deities.index') }}">
                                                Deity
                                            </a>
                                        </li>
                                    @endcan                                   
                                </ul>
                            </li>
                        @endcanany                       
                        @can('puja-bookings-my.view')
                            <li class="{{ request()->routeIs('booking-puja-order.*', 'puja-bookings.*', 'customer-cancel-booking.*', 'booking-puja-order-completed') ? 'active' : '' }}">
                                <a href="javascript:void(0);" class="nav-link has-dropdown">
                                    <i data-feather="shopping-cart"></i>
                                    <span>Mandir Puja Booking</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="{{ request()->routeIs('booking-puja-order.index') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('booking-puja-order.index') }}">
                                            Confirmed
                                        </a>
                                    </li>
                                    @can('my-cancelled-order.view')
                                        <li class="{{ request()->routeIs('customer-cancel-booking.*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('customer-cancel-booking.index') }}">
                                                Cancelled
                                            </a>
                                        </li>
                                    @endcan
                                    <li class="{{ request()->routeIs('booking-puja-order-completed') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('booking-puja-order-completed') }}">
                                            Completed
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan
                        @can('my-online-pujabooking.view')
                            <li class="{{ request()->routeIs('admin.my-online-pujabooking.*') ? 'active' : '' }}">
                                <a class="nav-link"
                                href="{{ route('admin.my-online-pujabooking.index') }}">
                                    <i data-feather="calendar"></i>
                                    <span>Online Puja Booking</span>
                                </a>
                            </li>
                        @endcan                        
                         
                        @can('view-event-calendar')
                            <li class="{{ request()->routeIs('admin.sanatan-events-calendar.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.sanatan-events-calendar.index') }}" class="nav-link">
                                    <i data-feather="calendar"></i>
                                    <span>Event Calendar</span>
                                </a>
                            </li>
                        @endcan                 
                        
                        @can('ticket-prices.index')
                            <li class="{{ request()->routeIs('ticket-prices.*') ? 'active' : '' }}">
                                <a href="{{ route('ticket-prices.index') }}" class="nav-link">
                                    <i data-feather="tag"></i>
                                    <span>Ticket Management</span>
                                </a>
                            </li>
                        @endcan   
                        @can('temple-daily-ticket-limits.view')                     
                        <li class="{{ request()->routeIs('temple-daily-ticket-limits.*') ? 'active' : '' }}">
                            <a href="{{ route('temple-daily-ticket-limits.index') }}" class="nav-link">
                                <i data-feather="calendar"></i>
                                <span>Daily Ticket Booking Limit</span>
                            </a>
                        </li>
                        @endcan
                        @canany(['my-tickit-booking.index', 'all-tickit-booking.view'])
                        <li class="dropdown {{ request()->routeIs('admin.my-tickit-booking*', 'admin.tickit-booking-history*') ? 'active' : '' }}">
                            <a href="#" class="menu-toggle nav-link has-dropdown">
                               <i class="fas fa-ticket-alt"></i>
                                <span>Ticket Booking</span>
                            </a>

                            <ul class="dropdown-menu">
                                @can('my-tickit-booking.index')
                                <li class="{{ request()->routeIs('admin.my-tickit-booking') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('admin.my-tickit-booking') }}">
                                        Confirm
                                    </a>
                                </li>
                                @endcan
                                @can('my-tickit-booking.cancel')

                                <li class="{{ request()->routeIs('admin.my-tickit-booking.cancelled') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('admin.my-tickit-booking.cancelled') }}">
                                        Cancelled
                                    </a>
                                </li>
                                @endcan
                                @can('all-tickit-booking.index')
                                <li class="{{ request()->routeIs('admin.my-tickit-booking.completed') ? 'active' : '' }}">
                                    <a href="{{ route('admin.my-tickit-booking.completed') }}">
                                        <i data-feather="check-circle"></i>
                                        <span>Completed</span>
                                    </a>
                                </li>
                                @endcan
                                @can('all-tickit-not-reached.index')
                                <li class="{{ request()->routeIs('admin.my-tickit-booking.not-reached') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('admin.my-tickit-booking.not-reached') }}">
                                        <i data-feather="alert-circle"></i>
                                        <span>Not Reached</span>
                                    </a>
                                </li>
                                @endcan

                                @can('all-tickit-booking-history.index')
                                <li class="{{ request()->routeIs('admin.tickit-booking-history*') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('admin.tickit-booking-history') }}">
                                        All Booking History
                                    </a>
                                </li>
                                @endcan
                            </ul>
                        </li>
                        @endcanany
                        @can('contact-enquiries.view')
                        <li class="{{ request()->routeIs('contact-enquiries.*') ? 'active' : '' }}">
                            <a href="{{ route('contact-enquiries.index') }}">
                                <i class="fas fa-envelope"></i>
                                <span>Contact Enquiries</span>
                            </a>
                        </li>
                       @endcan
                       @can('legal-documents.view')
                            <li class="{{ request()->routeIs('legal-documents.*') ? 'active' : '' }}">
                                <a href="{{ route('legal-documents.index') }}">
                                    <i class="fas fa-file-contract"></i>
                                    <span>Legal Documents</span>
                                </a>
                            </li>
                        @endcan
                       @can('support-tickets.view')
                            <li class="{{ request()->routeIs('support-tickets.*') ? 'active' : '' }}">
                                <a href="{{ route('support-tickets.index') }}">
                                    <i class="fas fa-ticket-alt"></i>
                                    <span>
                                        {{ auth()->user()->hasRole('Customer') ? 'Get Help' : 'Support Tickets' }}
                                    </span>
                                </a>
                            </li>
                        @endcan
                        @can('Escalations-tickets.view')    
                                <li class="{{ request()->routeIs('get-help-escalations.*') ? 'active' : '' }}">
                                    <a href="{{ route('get-help-escalations.index') }}">
                                        <i class="fas fa-level-up-alt"></i>
                                        <span>Get Help Escalations</span>
                                    </a>
                                </li>
                        @endcan
                </aside>
            </div>
            <!-- Main Content -->
            <main class="main-content">
                @yield('content')
            </main>
            <footer class="main-footer">
                <div class="footer-left">
                    <a href="templateshub.net">Templateshub</a></a>
                    <div class="footer-right">
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/summernote/summernote-bs4.js') }}"></script>
    <script src="{{ asset('assets/bundles/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/jquery-ui/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.js') }}"></script>
    <script src="{{ asset('assets/bundles/jquery-validation/dist/jquery.validate.min.js') }}"></script>

    <script src="{{ asset('assets/bundles/jquery-steps/jquery.steps.min.js') }}"></script>
    <!-- Page Specific JS File -->
    <script src="{{ asset('assets/js/page/form-wizard.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script src="{{ asset('assets/bundles/sweetalert/sweetalert-11.js') }}"></script>
    <script src="{{ asset('assets/bundles/apexcharts/apexcharts.min.js') }}"></script>
    @stack('scripts')
 
</body>

</html>
