<?php
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookingDevoteeController;
use App\Http\Controllers\Admin\BookingSankalpController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DeityController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\FestivalController;
use App\Http\Controllers\Admin\FestivalPujaController;
use App\Http\Controllers\Admin\PackageAddonController;
use App\Http\Controllers\Admin\PackageFeatureController;
use App\Http\Controllers\Admin\PanditController;
use App\Http\Controllers\Admin\PanditPujaController;
use App\Http\Controllers\Admin\PujaAssignmentController;
use App\Http\Controllers\Admin\PujaBookingController;
use App\Http\Controllers\Admin\PujaCategoryController;
use App\Http\Controllers\Admin\PujaController;
use App\Http\Controllers\Admin\PujaPackageController;
use App\Http\Controllers\Admin\PujaScheduleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\TempleController;
use App\Http\Controllers\Admin\TempleTimingCategoryController;
use App\Http\Controllers\Admin\TempleTimingController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\HomeBannerController;
use App\Http\Controllers\Admin\PujaReviewController;
use App\Models\PujaAssignment;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OurTemplesContoller;
use App\Http\Controllers\Frontend\OurPujaController;
use App\Http\Controllers\Admin\SanatanController;
use App\Http\Controllers\Frontend\SanatanEventsController;
use App\Http\Controllers\Frontend\PaymentSanatanController;
use App\Http\Controllers\Auth\CustomerRegistrationController;
use App\Http\Controllers\Frontend\TempleRegistrationController;
use App\Http\Controllers\Admin\TempleRegistrationListController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\RazorpayPaymentController;
use App\Http\Controllers\Admin\CustomerBookingCancellationController;
use App\Http\Controllers\Admin\SanatanEventBookingController;
use App\Http\Controllers\Admin\SanatanEventCalendarController;
use App\Http\Controllers\Frontend\EventCreatorRegistrationController;
use App\Http\Controllers\Admin\TicketPriceController;
use App\Http\Controllers\Frontend\TicketCartController;
use App\Http\Controllers\Frontend\RazorpayTicketController;
use App\Http\Controllers\Frontend\TickitBookingfillterController;
use App\Http\Controllers\Admin\TempleDailyTicketLimitController;
use App\Http\Controllers\Admin\TicketBookingHistoryController;
use App\Http\Controllers\Admin\StoreManagerController;
use App\Http\Controllers\Admin\TempleProductController;
use App\Http\Controllers\Admin\SamgriBookingController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Frontend\NewsFrontendController;
use App\Http\Controllers\Frontend\AboutusFrontendController;
use App\Http\Controllers\Frontend\PrivacyPolicyFrontendController;
use App\Http\Controllers\Frontend\TermsandConditionFrontendController;
use App\Http\Controllers\Frontend\DisclaimerConditionFrontendController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Admin\MandirPujaPanditReportController;
use App\Http\Controllers\Admin\EventBookingCompletedReportController;
use App\Http\Controllers\Admin\StoreManagerCompletedReportController;
use App\Http\Controllers\Admin\TicketBookingTempleReportController;
use App\Http\Controllers\Admin\OverallBusinessPerformanceReportController;
use App\Http\Controllers\Admin\DailyWeeklyMonthlyYearlyRevenueReportController;
use App\Http\Controllers\Admin\TempleWiseRevenueReportController;
use App\Http\Controllers\Admin\BookingSummaryReportController;
use App\Http\Controllers\Admin\DailyWeeklyMonthlyYearlyBookingReportController;
use App\Http\Controllers\Admin\ServiceWiseBookingReportController;
use App\Http\Controllers\Admin\RepeatCustomerReportController;
use App\Http\Controllers\Admin\TemplePerformanceReportController;
use App\Http\Controllers\Admin\PujariAssignmentPerformanceReportController;
use App\Http\Controllers\Admin\PaymentTransactionReportController;
use App\Http\Controllers\Admin\RefundFinancialReconciliationReportController;
use App\Http\Controllers\Admin\StateWiseRevenueReportController;
use App\Http\Controllers\Admin\CityWiseRevenueBookingReportController;
use App\Http\Controllers\Admin\OnlinePujaCategoryController;
use App\Http\Controllers\Admin\OnlinePujaController;
use App\Http\Controllers\Frontend\FrontendOnlinePujaController;
use App\Http\Controllers\Frontend\FrontendOnlinePujaCartController;
use App\Http\Controllers\Frontend\ContactUsFrontendController;
use App\Http\Controllers\Admin\MyOnlinePujaBookingController;
use App\Http\Controllers\Admin\OnlinePujaReportController;
use App\Http\Controllers\Admin\OnlinePujaDetailedReportController;
use App\Http\Controllers\Admin\DarshanVerificationOfficerController;
use App\Http\Controllers\Frontend\FaqFrontendController;
use App\Http\Controllers\Frontend\HelpSupportFrontendController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\GetHelpController;
use App\Http\Controllers\Admin\GetHelpEscalationController;
use App\Http\Controllers\Admin\LegalDocumentController;
use App\Http\Controllers\Admin\SanatanEventTypeController;
use App\Http\Controllers\Admin\ProductSamgriController;

Route::get('/', [HomeController::class, 'index'])->name('frontend.home');
Route::get('our-temples', [OurTemplesContoller::class, 'index'])->name('frontend.our-temples');
Route::get('our-temples/{temple:slug}', [OurTemplesContoller::class, 'show'])->name('frontend.our-temple.show');
Route::get('/puja', [OurPujaController::class, 'index'])->name('frontend.puja');
Route::post('/puja/filter', [OurPujaController::class, 'filter'])->name('frontend.puja.filter');
Route::get('/puja/{slug}', [OurPujaController::class, 'show'])->name('frontend.puja.show');
Route::post('/our-puja/{pujaId}/review', [OurPujaController::class, 'storeReview'])->name('our-puja.review.store');
Route::get('/sanatanevents/type/{typeSlug}', [SanatanEventsController::class,'type'])->name('frontend.sanatanevents.type');
Route::get('/sanatanevents', [SanatanEventsController::class,'index'])->name('frontend.sanatanevents');
Route::get('/sanatanevents/{slug}/buy', [SanatanEventsController::class,'buy'])->name('frontend.sanatanevents.buy');
Route::get('/sanatanevents/{slug}/checkout', [SanatanEventsController::class,'checkout'])->middleware('auth')->name('frontend.sanatanevents.checkout');
Route::post('/sanatanevents/{slug}/payment/order', [PaymentSanatanController::class,'createOrder'])->middleware('auth')->name('frontend.sanatanevents.payment.order');
Route::post('/sanatanevents/payment/verify', [PaymentSanatanController::class,'verifyPayment'])->middleware('auth')->name('frontend.sanatanevents.payment.verify');
Route::get('/sanatanevents/booking/success', [PaymentSanatanController::class,'bookingSuccess'])->middleware('auth')->name('frontend.sanatanevents.booking.success');
Route::get('/sanatanevents/booking/failed', [PaymentSanatanController::class,'bookingFailed'])->name('frontend.sanatanevents.booking.failed');
Route::get('/sanatan-event-bookings', [SanatanEventBookingController::class, 'index'])->name('customer.sanatan-event-bookings.index');
Route::get('/sanatan-event-bookings/{id}', [SanatanEventBookingController::class, 'show'])->whereNumber('id')->name('customer.sanatan-event-bookings.show');
Route::post('/sanatan-event-bookings/{id}/cancel', [SanatanEventBookingController::class, 'cancel'])->whereNumber('id')->name('customer.sanatan-event-bookings.cancel');
Route::get('/sanatan-event-bookings/completed', [SanatanEventBookingController::class, 'completed'])->name('customer.sanatan-event-bookings.completed');
Route::get('/sanatan-event-bookings/confirmed',[SanatanEventBookingController::class, 'confirmed'])->name('customer.sanatan-event-bookings.confirmed');
Route::post('/sanatan-event-bookings/{id}/complete', [SanatanEventBookingController::class, 'complete'])->whereNumber('id')->name('customer.sanatan-event-bookings.complete');
Route::get('/sanatan-event-bookings/cancelled',[SanatanEventBookingController::class, 'cancelled'])->name('customer.sanatan-event-bookings.cancelled');
Route::get('sanatan-events-calendar', [SanatanEventCalendarController::class, 'index'])->name('admin.sanatan-events-calendar.index');
Route::get('/sanatanevents/{slug}', [SanatanEventsController::class,'show'])->name('frontend.sanatanevents.show');
Route::get('/customer-registration', [CustomerRegistrationController::class, 'create'])->name('customer.register');
Route::post('/customer-registration', [CustomerRegistrationController::class, 'store'])->name('customer.register.store');
Route::get('/customer-register/verify-otp', [CustomerRegistrationController::class,'verifyOtpForm'])->name('customer.register.verify');
Route::post('/customer-register/verify-otp', [CustomerRegistrationController::class,'verifyOtp'])->name('customer.register.verify-otp');
Route::post('/customer-register/resend-otp', [CustomerRegistrationController::class,'resendOtp'])->name('customer.register.resend-otp');
Route::get('/auth/google/redirect', [ CustomerRegistrationController::class,'redirectToGoogle',])->name('auth.google.redirect');
Route::get('/auth/google/callback', [CustomerRegistrationController::class,'handleGoogleCallback',])->name('auth.google.callback');
Route::get('/temple-register', [TempleRegistrationController::class, 'create'])->name('temple.register');
Route::post('/temple-register', [TempleRegistrationController::class, 'store'])->name('temple.register.store');
Route::get('/temple-register/get-states/{country}', [TempleRegistrationController::class,'getStates',])->name('temple.register.states');
Route::get('/temple-register/get-districts/{state}', [TempleRegistrationController::class,'getDistricts',])->name('temple.register.districts');
Route::get('/temple-register/get-cities/{district}', [TempleRegistrationController::class,'getCities',])->name('temple.register.cities');
Route::get('/event-creator/register', [EventCreatorRegistrationController::class, 'create'])->name('event-creator.register');
Route::post('/event-creator/register', [EventCreatorRegistrationController::class, 'store'])->name('event-creator.register.store');
Route::get('/event-creator/verify-otp', [EventCreatorRegistrationController::class,'verifyOtpForm'])->name('event-creator.register.verify');
Route::post('/event-creator/verify-otp', [EventCreatorRegistrationController::class,'verifyOtp'])->name('event-creator.register.verify.submit');
Route::post('/event-creator/resend-otp', [EventCreatorRegistrationController::class,'resendOtp'])->name('event-creator.register.resend');
Route::post('/temples/{temple}/ticket-cart',[TicketCartController::class, 'store'])->name('frontend.ticket-cart.store');
Route::get('/tickit-booking', [TickitBookingfillterController::class,'tickitbooking'])->name('tickit-booking.tickitfillter');
Route::get('/tickit-booking/search', [TickitBookingfillterController::class,'search'])->name('tickit-booking.search');
Route::get('/tickit-booking/view-puja/{puja}', [TickitBookingfillterController::class,'viewPuja'])->whereNumber('puja')->name('tickit-booking.view-puja');
Route::get('/news', [NewsFrontendController::class, 'index'])->name('frontend.news');
Route::get('/about-us', [AboutusFrontendController::class, 'index'])->name('frontend.about-us');
Route::get('/privacy-policy', [PrivacyPolicyFrontendController::class, 'index'])->name('frontend.privacy-policy');
Route::get('/booking-policy', [PrivacyPolicyFrontendController::class, 'bookingpolicy'])->name('frontend.booking-policy');
Route::get('/cancellation-refund-policy', [PrivacyPolicyFrontendController::class, 'cancellationrefundpolicy'])->name('frontend.cancellation-refund-policy');
Route::get('/payment-transaction-policy', [PrivacyPolicyFrontendController::class, 'paymenttransactionpolicy'])->name('frontend.payment-transaction-policy');
Route::get('/temple-darshan-policy', [PrivacyPolicyFrontendController::class, 'templedarshanpolicy'])->name('frontend.temple-darshan-policy');
Route::get('/puja-booking-policy', [PrivacyPolicyFrontendController::class, 'pujabookingpolicy'])->name('frontend.puja-booking-policy');
Route::get('/pandit-booking-policy', [PrivacyPolicyFrontendController::class, 'panditbookingpolicy'])->name('frontend.pandit-booking-policy');
Route::get('/online-puja-booking-policy', [PrivacyPolicyFrontendController::class, 'onlinepujabookingpolicy'])->name('frontend.online-puja-booking-policy');
Route::get('/live-puja-streaming-policy', [PrivacyPolicyFrontendController::class, 'livepujastreamingpolicy'])->name('frontend.live-puja-streaming-policy');
Route::get('/grievance-redressal-policy', [PrivacyPolicyFrontendController::class, 'grievanceredressalpolicy'])->name('frontend.grievance-redressal-policy');
Route::get('/festival-vip-darshan-policy', [PrivacyPolicyFrontendController::class, 'festivalvipdarshanpolicy'])->name('frontend.festival-vip-darshan-policy');
Route::get('/user-conduct-policy', [PrivacyPolicyFrontendController::class, 'userconductpolicy'])->name('frontend.user-conduct-policy');
Route::get('/reviews-ratings-policy', [PrivacyPolicyFrontendController::class, 'reviewsratingspolicy'])->name('frontend.reviews-ratings-policy');
Route::get('/fraud-prevention-security-policy', [PrivacyPolicyFrontendController::class, 'fraudpreventionsecuritypolicy'])->name('frontend.fraud-prevention-security-policy');
Route::get('/force-majeure-policy', [PrivacyPolicyFrontendController::class, 'forcemajeurepolicy'])->name('frontend.force-majeure-policy');
Route::get('/cookie-tracking-policy', [PrivacyPolicyFrontendController::class, 'cookietrackingpolicy'])->name('frontend.cookie-tracking-policy');
Route::get('/intellectual-property-policy', [PrivacyPolicyFrontendController::class, 'intellectualpropertypolicy'])->name('frontend.intellectual-property-policy');
Route::get('/contact-us', [ContactUsFrontendController::class, 'index'])->name('frontend.contact-us');
Route::post('/contact-us', [ContactUsFrontendController::class, 'store'])->middleware('throttle:5,1')->name('frontend.contact-us.store');
Route::get('/faq', [FaqFrontendController::class, 'index'])->name('frontend.faq');
Route::get('/help-support', [HelpSupportFrontendController::class, 'index'])->name('frontend.help-support');
Route::get('/terms-and-conditions', [TermsandConditionFrontendController::class, 'index'])->name('frontend.terms-and-conditions');
Route::get('/disclaimer', [DisclaimerConditionFrontendController::class, 'index'])->name('frontend.disclaimer');
Route::get('/news/{slug}', [NewsFrontendController::class, 'show'])->name('frontend.news.show');
Route::get('/online-puja', [FrontendOnlinePujaController::class,'index'])->name('frontend.online-puja.index');
Route::post('/online-puja/filter', [FrontendOnlinePujaController::class,'index'])->name('frontend.online-puja.filter');
Route::post('/online-puja/select-package', [FrontendOnlinePujaCartController::class, 'selectPackage'])->name('frontend.online-puja.select-package');
Route::get('/online-puja/cart', [FrontendOnlinePujaCartController::class, 'cart'])->middleware('auth')->name('frontend.online-puja.cart');
Route::post('/online-puja/cart/remove', [FrontendOnlinePujaCartController::class, 'remove'])->middleware('auth')->name('frontend.online-puja.cart.remove');
Route::post('/online-puja/cart/checkout', [FrontendOnlinePujaCartController::class, 'checkout'])->middleware('auth')->name('frontend.online-puja.cart.checkout');
Route::post('/online-puja/payment/verify', [FrontendOnlinePujaCartController::class, 'verifyPayment'])->middleware('auth')->name('frontend.online-puja.payment.verify');
Route::get('/online-puja/{slug}', [FrontendOnlinePujaController::class,'show'])->name('frontend.online-puja.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::middleware('auth')
    ->prefix('ticket-cart')
    ->name('frontend.ticket-cart.')
    ->group(function () {
        Route::get('/', [TicketCartController::class, 'index'])
            ->name('index');

        Route::get('/claim-pending', [
            TicketCartController::class,
            'claimPendingCart',
        ])->name('claim');

        Route::delete('/{ticketCart}', [
            TicketCartController::class,
            'remove',
        ])->name('remove');
    });
    

Route::middleware('auth')->group(function () {
    Route::post('/ticket-payment/create-order',[RazorpayTicketController::class, 'createOrder'])->name('frontend.ticket-payment.create-order');
    Route::post('/ticket-payment/verify',[RazorpayTicketController::class, 'verifyPayment'])->name('frontend.ticket-payment.verify');
    Route::get('/ticket-payment/failed',[RazorpayTicketController::class, 'paymentFailed'])->name('frontend.ticket-payment.failed');
    Route::get('/ticket-booking/success',[RazorpayTicketController::class, 'success'])->name('frontend.ticket-booking.success');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    // Home Banners
    Route::resource('home-banners', HomeBannerController::class);
    Route::get('/profile', [ProfileController::class, 'index']) ->name('admin.profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit']) ->name('admin.profile.edit'); 
    Route::put('/profile', [ProfileController::class, 'update']) ->name('admin.profile.update');
    Route::get('/change-password', [PasswordController::class, 'index'])->name('password.index');
    Route::post('/change-password/verify', [PasswordController::class, 'verifyOldPassword'])->name('password.verify');
    Route::get('/change-password/new', [PasswordController::class, 'newPassword'])->name('password.new');
    Route::post('/change-password/update', [PasswordController::class, 'update'])->name('password.update');

    //roles
    Route::resource('roles', RoleController::class);
    Route::get('roles/{role}/permissions-data', [RoleController::class, 'getPermissionsData'])->name('roles.permissions.data');
    Route::get('roles/{role}/permissions', [RoleController::class, 'managePermissions'])->name('roles.permissions');
    Route::put('roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');

    //users
    Route::resource('users', UserController::class)->names('admin.users');
    //Country
    Route::resource('country',CountryController::class)->names('countries');
    //State
    Route::resource('states',StateController::class)->names('states');
    //Districts
    Route::resource('districts', DistrictController::class)->names('districts');
    Route::get('districts/get-states/{country}',[DistrictController::class, 'getStates'])->name('districts.get-states');
    //Cities
    Route::resource('cities', CityController::class);
    Route::get('cities/get-states/{country}',[CityController::class, 'getStates'])->name('cities.get-states');
    Route::get('cities/get-districts/{state}',[CityController::class, 'getDistricts'])->name('cities.get-districts');
    //Temples
    Route::resource('temples', TempleController::class);
    Route::resource('temple-timing-categories',TempleTimingCategoryController::class);
    Route::resource('temple-timings',TempleTimingController::class);
    Route::get('temples/get-districts/{state}',[TempleController::class, 'getDistricts'])->name('temples.get-districts');
    Route::get('temples/get-cities/{district}',[TempleController::class, 'getCities'])->name('temples.get-cities');
    //Deities
    Route::resource('deities', DeityController::class);
    //TempleDeities
    //PujaCategories
    Route::resource('puja-categories', PujaCategoryController::class);
    //Puja
    Route::resource('pujas',PujaController::class);
    Route::resource('puja-packages', PujaPackageController::class);
    Route::resource('package-features', PackageFeatureController::class);
    Route::resource('package-addons', PackageAddonController::class);
    Route::resource('puja-schedules', PujaScheduleController::class);
    Route::resource('festivals', FestivalController::class);
    Route::resource('festival-pujas', FestivalPujaController::class);
    Route::resource('pandits', PanditController::class);
    Route::resource('pandit-pujas', PanditPujaController::class);
    Route::resource('puja-assignments', PujaAssignmentController::class);
    Route::resource('booking-puja-order', PujaBookingController::class);
    Route::resource('booking-devotees', BookingDevoteeController::class);
    Route::resource('booking-sankalps', BookingSankalpController::class);
    Route::get('/puja-reviews',[PujaReviewController::class, 'index'])->name('admin.puja-reviews.index');
    Route::post('/puja-reviews/{id}/approve',[PujaReviewController::class, 'approve'])->name('admin.puja-reviews.approve');
    Route::get('booking-puja-order-successful',[PujaBookingController::class, 'successful'])->name('booking-puja-order.successful');
    Route::get('booking-puja-order-failed',[PujaBookingController::class, 'failed'])->name('booking-puja-order.failed');
    Route::get('booking-puja-order-cancelled',[PujaBookingController::class, 'cancelled'])->name('booking-puja-order.cancelled');
    Route::get('/puja-bookings/completed',[PujaBookingController::class, 'completed'])->name('booking-puja-order-completed');
    Route::post('/puja-bookings/{pujaBooking}/complete',[PujaBookingController::class, 'complete'])->name('booking-puja-order.complete');
    Route::get('/booking-puja-order-not-reached', [PujaBookingController::class, 'notReached'])->name('booking-puja-order.not-reached');
    Route::post('/puja-reviews/{id}/reject',[PujaReviewController::class, 'reject'])->name('admin.puja-reviews.reject');
    Route::resource('sanatan-events', SanatanController::class)->names('admin.sanatan-events')->parameters(['sanatan-events' => 'sanatan']);
    Route::resource('sanatan-event-types',SanatanEventTypeController::class);
    Route::get('/all-templae-register', [TempleRegistrationListController::class,'index'])->name('all-templae-register');
    Route::post('/all-templae-register/{registrationId}/approve',[TempleRegistrationListController::class, 'approve'])->name('all-templae-register.approve');
    Route::post('/all-templae-register/{registrationId}/reject',[TempleRegistrationListController::class, 'reject'])->name('all-templae-register.reject');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('frontend.checkout');
    Route::get('/customer-cancel-booking', [CustomerBookingCancellationController::class, 'customerIndex'])->name('customer-cancel-booking.index');
    Route::post('/customer-cancel-booking/{booking}', [CustomerBookingCancellationController::class, 'store'])->name('customer-cancel-booking.store');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/customer-cancel-booking', [CustomerBookingCancellationController::class, 'staffIndex'])->name('customer-cancel-booking.index');
        Route::get('/customer-cancel-booking/{cancellation}', [CustomerBookingCancellationController::class, 'show'])->name('customer-cancel-booking.show');
        Route::post('/customer-cancel-booking/{cancellation}/approve', [CustomerBookingCancellationController::class, 'approve'])->name('customer-cancel-booking.approve');
        Route::post('/customer-cancel-booking/{cancellation}/reject', [CustomerBookingCancellationController::class, 'reject'])->name('customer-cancel-booking.reject');
    });
    Route::resource('ticket-prices', TicketPriceController::class);
    Route::resource('temple-daily-ticket-limits',TempleDailyTicketLimitController::class);
    Route::get('/my-tickit-booking', [TicketBookingHistoryController::class,'myBookings'])->name('admin.my-tickit-booking');
    Route::get('/my-tickit-booking/cancelled', [TicketBookingHistoryController::class,'cancelledBookings'])->name('admin.my-tickit-booking.cancelled');
    Route::get('/my-tickit-booking/completed', [TicketBookingHistoryController::class,'completedBookings'])->name('admin.my-tickit-booking.completed');
    Route::get('/my-tickit-booking/not-reached', [TicketBookingHistoryController::class, 'notReachedBookings'])->name('admin.my-tickit-booking.not-reached');
    Route::get('/my-tickit-booking/{orderId}',[TicketBookingHistoryController::class, 'myBookingDetails'])->name('admin.my-tickit-booking.show');
    Route::post('/my-tickit-booking/{orderId}/complete',[TicketBookingHistoryController::class, 'complete'])->name('admin.my-tickit-booking.complete');
    Route::get('/my-tickit-booking/{orderId}/download-ticket', [TicketBookingHistoryController::class,'downloadTicket'])->name('admin.my-tickit-booking.download');
    // Temple Manager: Ticket Booking History
    Route::post('/my-tickit-booking/{orderId}/cancel-request',[TicketBookingHistoryController::class, 'storeCancellationRequest'])->name('admin.my-tickit-booking.cancel-request');
    Route::get('/tickit-booking-history',[TicketBookingHistoryController::class, 'managerHistory'])->name('admin.tickit-booking-history');
    Route::get('/tickit-booking-history/{bookingReference}',[TicketBookingHistoryController::class, 'managerBookingDetails'])->name('admin.tickit-booking-history.show');
    Route::resource('store-managers', StoreManagerController::class)->names('admin.store-managers');
    Route::resource('darshan-verification-officers',DarshanVerificationOfficerController::class)->names('admin.darshan-verification-officers');
    Route::resource('temple-products', TempleProductController::class)->names('admin.temple-products')->parameters(['temple-products' => 'id']);
    Route::get('temple-products-sample', [TempleProductController::class, 'sample'])->name('admin.temple-products.sample');
    Route::post('temple-products-import', [TempleProductController::class, 'import'])->name('admin.temple-products.import');
    Route::get('/samgri-booking', [SamgriBookingController::class, 'index'])->name('samgri-booking.index');
    Route::get('/samgri-booking/{booking}/view', [SamgriBookingController::class, 'show'])->name('samgri-booking.show');
    Route::get('/completed-samgri-booking', [SamgriBookingController::class, 'completed'])->name('completed-samgri-booking.index');
    Route::get('/completed-samgri-booking/{booking}/view', [SamgriBookingController::class, 'completedShow'])->name('completed-samgri-booking.show');
    Route::post('/samgri-booking/{id}/verify-otp',[SamgriBookingController::class, 'verifyOtp'])->name('samgri-booking.verify-otp');
    Route::resource('my-news', NewsController::class)->names('my-news');
    Route::resource('online-puja-categories',OnlinePujaCategoryController::class);
    Route::get('online-pujas/cancelled-bookings', [OnlinePujaController::class, 'cancelledBookings'])->name('online-pujas.cancelled-bookings');
    Route::get('online-pujas/completed', [OnlinePujaController::class, 'completedPujas'])->name('online-pujas.completed');
    Route::get('online-pujas/{id}/bookings', [OnlinePujaController::class, 'bookings'])->name('online-pujas.bookings');
    Route::patch('online-pujas/{online_puja}/update-status', [OnlinePujaController::class, 'updateStatus'])->name('online-pujas.update-status');
    Route::resource('online-pujas', OnlinePujaController::class);
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/mandir-puja-pandit',[MandirPujaPanditReportController::class, 'index'])->name('mandir-puja-pandit.index');
        Route::get('/mandir-puja-pandit/pandits',[MandirPujaPanditReportController::class, 'getPandits'])->name('mandir-puja-pandit.pandits');
        Route::get('/mandir-puja-pandit/export/pdf',[MandirPujaPanditReportController::class, 'exportPdf'])->name('mandir-puja-pandit.pdf');
        Route::get('/mandir-puja-pandit/export/csv',[MandirPujaPanditReportController::class, 'exportCsv'])->name('mandir-puja-pandit.csv');
        Route::get('/mandir-puja-pandit/export/excel',[MandirPujaPanditReportController::class, 'exportExcel'])->name('mandir-puja-pandit.excel');
        Route::get('/event-booking-completed', [EventBookingCompletedReportController::class,'index'])->name('event-booking-completed.index');
        Route::get('/event-booking-completed/export/pdf', [EventBookingCompletedReportController::class,'exportPdf'])->name('event-booking-completed.pdf');
        Route::get('/event-booking-completed/export/csv', [EventBookingCompletedReportController::class,'exportCsv'])->name('event-booking-completed.csv');
        Route::get('/event-booking-completed/export/excel', [EventBookingCompletedReportController::class,'exportExcel'])->name('event-booking-completed.excel');
        Route::get('/store-manager-completed',[StoreManagerCompletedReportController::class, 'index'])->name('store-manager-completed.index');
        Route::get('/store-manager-completed/temple/{templeId}/manager',[StoreManagerCompletedReportController::class, 'getStoreManager'])->name('store-manager-completed.manager');
        Route::get('/store-manager-completed/export/pdf',[StoreManagerCompletedReportController::class, 'exportPdf'])->name('store-manager-completed.pdf');
        Route::get('/store-manager-completed/export/csv',[StoreManagerCompletedReportController::class, 'exportCsv'])->name('store-manager-completed.csv');
        Route::get('/store-manager-completed/export/excel',[StoreManagerCompletedReportController::class, 'exportExcel'])->name('store-manager-completed.excel');
        // Ticket Booking Temple Report
        Route::get('/ticket-booking-temple-reports', [TicketBookingTempleReportController::class, 'index'])->name('ticket-booking-temple-reports.index');
        Route::get('/ticket-booking-temple-reports/export/pdf', [TicketBookingTempleReportController::class, 'exportPdf'])->name('ticket-booking-temple-reports.pdf');
        Route::get('/ticket-booking-temple-reports/export/csv', [TicketBookingTempleReportController::class, 'exportCsv'])->name('ticket-booking-temple-reports.csv');
        Route::get('/ticket-booking-temple-reports/export/excel', [TicketBookingTempleReportController::class, 'exportExcel'])->name('ticket-booking-temple-reports.excel');
        // Overall Business Performance Report
        Route::get('/overall-business-performance',[OverallBusinessPerformanceReportController::class, 'index'])->name('overall-business-performance.index');
        Route::get('/overall-business-performance/export/pdf',[OverallBusinessPerformanceReportController::class, 'exportPdf'])->name('overall-business-performance.pdf');
        Route::get('/overall-business-performance/export/excel',[OverallBusinessPerformanceReportController::class, 'exportExcel'])->name('overall-business-performance.excel');
        Route::get('/overall-business-performance/export/csv',[OverallBusinessPerformanceReportController::class, 'exportCsv'])->name('overall-business-performance.csv');
        Route::get('/revenue-period', [DailyWeeklyMonthlyYearlyRevenueReportController::class,'index'])->name('revenue-period.index');
        Route::get('/revenue-period/export/pdf', [DailyWeeklyMonthlyYearlyRevenueReportController::class,'exportPdf'])->name('revenue-period.pdf');
        Route::get('/revenue-period/export/excel', [DailyWeeklyMonthlyYearlyRevenueReportController::class,'exportExcel'])->name('revenue-period.excel');
        Route::get('/revenue-period/export/csv', [DailyWeeklyMonthlyYearlyRevenueReportController::class,'exportCsv'])->name('revenue-period.csv');
        Route::get('/temple-wise-revenue', [TempleWiseRevenueReportController::class, 'index'])->name('temple-wise-revenue.index');
        Route::get('/temple-wise-revenue/export/pdf', [TempleWiseRevenueReportController::class, 'exportPdf'])->name('temple-wise-revenue.pdf');
        Route::get('/temple-wise-revenue/export/excel', [TempleWiseRevenueReportController::class, 'exportExcel'])->name('temple-wise-revenue.excel');
        Route::get('/temple-wise-revenue/export/csv', [TempleWiseRevenueReportController::class, 'exportCsv'])->name('temple-wise-revenue.csv');
        Route::get('/booking-summary', [BookingSummaryReportController::class, 'index'])->name('booking-summary.index');
        Route::get('/booking-summary/export/pdf', [BookingSummaryReportController::class, 'exportPdf'])->name('booking-summary.pdf');
        Route::get('/booking-summary/export/excel', [BookingSummaryReportController::class, 'exportExcel'])->name('booking-summary.excel');
        Route::get('/booking-summary/export/csv', [BookingSummaryReportController::class, 'exportCsv'])->name('booking-summary.csv');
        Route::get('/booking-period', [DailyWeeklyMonthlyYearlyBookingReportController::class, 'index'])->name('booking-period.index');
        Route::get('/booking-period/export/pdf', [DailyWeeklyMonthlyYearlyBookingReportController::class, 'exportPdf'])->name('booking-period.pdf');
        Route::get('/booking-period/export/excel', [DailyWeeklyMonthlyYearlyBookingReportController::class, 'exportExcel'])->name('booking-period.excel');
        Route::get('/booking-period/export/csv', [DailyWeeklyMonthlyYearlyBookingReportController::class, 'exportCsv'])->name('booking-period.csv');
        Route::get('/service-wise-booking', [ServiceWiseBookingReportController::class, 'index'])->name('service-wise-booking.index');
        Route::get('/service-wise-booking/export/pdf', [ServiceWiseBookingReportController::class, 'exportPdf'])->name('service-wise-booking.pdf');
        Route::get('/service-wise-booking/export/excel', [ServiceWiseBookingReportController::class, 'exportExcel'])->name('service-wise-booking.excel');
        Route::get('/service-wise-booking/export/csv', [ServiceWiseBookingReportController::class, 'exportCsv'])->name('service-wise-booking.csv');
        Route::get('/repeat-customer', [RepeatCustomerReportController::class, 'index'])->name('repeat-customer.index');
        Route::get('/repeat-customer/export/pdf', [RepeatCustomerReportController::class, 'exportPdf'])->name('repeat-customer.pdf');
        Route::get('/repeat-customer/export/excel', [RepeatCustomerReportController::class, 'exportExcel'])->name('repeat-customer.excel');
        Route::get('/repeat-customer/export/csv', [RepeatCustomerReportController::class, 'exportCsv'])->name('repeat-customer.csv');
        Route::get('/temple-performance', [TemplePerformanceReportController::class, 'index'])->name('temple-performance.index');
        Route::get('/temple-performance/export/pdf', [TemplePerformanceReportController::class, 'exportPdf'])->name('temple-performance.pdf');
        Route::get('/temple-performance/export/excel', [TemplePerformanceReportController::class, 'exportExcel'])->name('temple-performance.excel');
        Route::get('/temple-performance/export/csv', [TemplePerformanceReportController::class, 'exportCsv'])->name('temple-performance.csv');
        Route::get('/pujari-assignment-performance/temple/{templeId}/pandits', [PujariAssignmentPerformanceReportController::class,'getTemplePanditsAjax'])->name('pujari-assignment-performance.pandits');
        Route::get('/pujari-assignment-performance',[PujariAssignmentPerformanceReportController::class, 'index'])->name('pujari-assignment-performance.index');
        Route::get('/pujari-assignment-performance/pdf',[PujariAssignmentPerformanceReportController::class, 'exportPdf'])->name('pujari-assignment-performance.pdf');
        Route::get('/pujari-assignment-performance/excel',[PujariAssignmentPerformanceReportController::class, 'exportExcel'])->name('pujari-assignment-performance.excel');
        Route::get('/pujari-assignment-performance/csv',[PujariAssignmentPerformanceReportController::class, 'exportCsv'])->name('pujari-assignment-performance.csv');
        Route::get('/payment-transactions', [PaymentTransactionReportController::class, 'index'])->name('payment-transactions.index');
        Route::get('/payment-transactions/pdf', [PaymentTransactionReportController::class, 'exportPdf'])->name('payment-transactions.pdf');
        Route::get('/payment-transactions/excel', [PaymentTransactionReportController::class, 'exportExcel'])->name('payment-transactions.excel');
        Route::get('/payment-transactions/csv', [PaymentTransactionReportController::class, 'exportCsv'])->name('payment-transactions.csv');
        Route::get('/refund-financial-reconciliation', [RefundFinancialReconciliationReportController::class, 'index'])->name('refund-financial-reconciliation.index');
        Route::get('/refund-financial-reconciliation/pdf', [RefundFinancialReconciliationReportController::class, 'exportPdf'])->name('refund-financial-reconciliation.pdf');
        Route::get('/refund-financial-reconciliation/excel', [RefundFinancialReconciliationReportController::class, 'exportExcel'])->name('refund-financial-reconciliation.excel');
        Route::get('/refund-financial-reconciliation/csv', [RefundFinancialReconciliationReportController::class, 'exportCsv'])->name('refund-financial-reconciliation.csv');
        Route::get('/state-wise-revenue', [StateWiseRevenueReportController::class, 'index'])->name('state-wise-revenue.index');
        Route::get('/state-wise-revenue/pdf', [StateWiseRevenueReportController::class, 'exportPdf'])->name('state-wise-revenue.pdf');
        Route::get('/state-wise-revenue/excel', [StateWiseRevenueReportController::class, 'exportExcel'])->name('state-wise-revenue.excel');
        Route::get('/state-wise-revenue/csv', [StateWiseRevenueReportController::class, 'exportCsv'])->name('state-wise-revenue.csv');
        Route::get('/city-wise-revenue-booking',[CityWiseRevenueBookingReportController::class, 'index'])->name('city-wise-revenue-booking.index');
        Route::get('/city-wise-revenue-booking/cities',[CityWiseRevenueBookingReportController::class, 'getCities'])->name('city-wise-revenue-booking.cities');
        Route::get('/city-wise-revenue-booking/pdf',[CityWiseRevenueBookingReportController::class, 'exportPdf'])->name('city-wise-revenue-booking.pdf');
        Route::get('/city-wise-revenue-booking/excel',[CityWiseRevenueBookingReportController::class, 'exportExcel'])->name('city-wise-revenue-booking.excel');
        Route::get('/city-wise-revenue-booking/csv',[CityWiseRevenueBookingReportController::class, 'exportCsv'])->name('city-wise-revenue-booking.csv');
        Route::get('/online-puja-report', [OnlinePujaReportController::class, 'index'])->name('online-puja-report.index');
        Route::get('/online-puja-report/export/pdf', [OnlinePujaReportController::class, 'exportPdf'])->name('online-puja-report.pdf');
        Route::get('/online-puja-report/export/excel', [OnlinePujaReportController::class, 'exportExcel'])->name('online-puja-report.excel');
        Route::get('/online-puja-report/export/csv', [OnlinePujaReportController::class, 'exportCsv'])->name('online-puja-report.csv');
        // Online Puja Report
        Route::get('/online-puja-detailed', [OnlinePujaDetailedReportController::class, 'index'])->name('online-puja-detailed.index');
        Route::get('/online-puja-detailed/export/pdf', [OnlinePujaDetailedReportController::class, 'exportPdf'])->name('online-puja-detailed.pdf');
        Route::get('/online-puja-detailed/export/excel', [OnlinePujaDetailedReportController::class, 'exportExcel'])->name('online-puja-detailed.excel');
        Route::get('/online-puja-detailed/export/csv', [OnlinePujaDetailedReportController::class, 'exportCsv'])->name('online-puja-detailed.csv');
        
    });
    Route::get('/my-online-pujabooking', [MyOnlinePujaBookingController::class,'index'])->name('admin.my-online-pujabooking.index');
    Route::get('/my-online-pujabooking/{id}', [MyOnlinePujaBookingController::class,'show'])->name('admin.my-online-pujabooking.show');
    Route::put('/my-online-pujabooking/{id}/cancel', [MyOnlinePujaBookingController::class, 'cancel'])->name('admin.my-online-pujabooking.cancel');    
    // Contact Enquiries
    Route::get('/contact-enquiries', [ContactEnquiryController::class, 'index'])->name('contact-enquiries.index');
    Route::get('/support-tickets', [SupportTicketController::class, 'index'])->name('support-tickets.index');
    Route::get('/support-tickets/create', [SupportTicketController::class, 'create'])->name('support-tickets.create');
    Route::post('/support-tickets', [SupportTicketController::class, 'store'])->name('support-tickets.store');
    Route::get('/support-tickets/{support_ticket}',[SupportTicketController::class, 'show'])->name('support-tickets.show');
    Route::get('/track-ticket/{ticketnumber}', [SupportTicketController::class, 'trackticket'])->name('track-ticket.tracknumber');
    Route::post('/track-ticket/{ticketnumber}/reply', [SupportTicketController::class,'trackReply'])->name('support-tickets.track.reply');

    Route::get('/my-online-pujabooking/{id}/get-help',[GetHelpController::class, 'getHelp'])->name('my-online-pujabooking.get-help');
    Route::post('/my-online-pujabooking/{id}/get-help',[GetHelpController::class, 'store'])->name('my-online-pujabooking.get-help.store');
    Route::get('/sanatan-event-bookings/{id}/get-help',[GetHelpController::class, 'sanatanEventIndex'])->whereNumber('id')->name('customer.sanatan-event-bookings.get-help');
    Route::post('/sanatan-event-bookings/{id}/get-help',[GetHelpController::class, 'sanatanEventStore'])->whereNumber('id')->name('customer.sanatan-event-bookings.get-help.store');
    Route::get('/my-tickit-booking/{orderId}/get-help',[GetHelpController::class, 'ticketBookingIndex'])->name('admin.my-tickit-booking.get-help');
    Route::post('/my-tickit-booking/{orderId}/get-help', [GetHelpController::class, 'ticketBookingStore'])->name('admin.my-tickit-booking.get-help.store');
    Route::get('/booking-puja-order/{id}/get-help',[GetHelpController::class, 'pujaBookingIndex'])->whereNumber('id')->name('booking-puja-order.get-help');
    Route::post('/booking-puja-order/{id}/get-help',[GetHelpController::class, 'pujaBookingStore'])->whereNumber('id')->name('booking-puja-order.get-help.store'); 

    Route::get('/get-help-escalations',[GetHelpEscalationController::class, 'index'])->name('get-help-escalations.index');
    Route::get('/get-help/{id}/forward-to-admin',[GetHelpEscalationController::class, 'create'])->name('get-help-escalations.create');
    Route::post('/get-help/{id}/forward-to-admin',[GetHelpEscalationController::class, 'forward'])->name('get-help-escalations.forward');
    Route::get('/get-help-escalations/{id}',[GetHelpEscalationController::class, 'show'])->name('get-help-escalations.show');
    Route::post('/get-help-escalations/{id}/reply', [GetHelpEscalationController::class, 'reply'])->name('get-help-escalations.reply');
    Route::post('/get-help-escalations/{id}/return',[GetHelpEscalationController::class, 'returnToExecutive'])->name('get-help-escalations.return');
    Route::post('/get-help-escalations/{id}/status',[GetHelpEscalationController::class, 'updateStatus'])->name('get-help-escalations.status');
    Route::resource('legal-documents', LegalDocumentController::class)->names('legal-documents');
    Route::get('legal-documents/{legal_document}/download',[LegalDocumentController::class, 'download'])->name('legal-documents.download');
    Route::get('/legal-documents/{id}/view', [LegalDocumentController::class, 'view'])->name('legal-documents.view');
    Route::resource('product-samgri', ProductSamgriController::class)->names('admin.product-samgri');
    Route::post('product-samgri-import', [ProductSamgriController::class, 'import'])->name('admin.product-samgri.import');

});
Route::middleware('auth')->prefix('payment/razorpay')->name('razorpay.')->group(function () {
    Route::post('/create-order', [RazorpayPaymentController::class, 'createOrder'])->name('create-order');
    Route::post('/verify', [RazorpayPaymentController::class, 'verifyPayment'])->name('verify');
    Route::get('/success/{payment}', [RazorpayPaymentController::class, 'success'])->name('success');
    Route::post('/failed', [RazorpayPaymentController::class, 'failed'])->name('failed');
    Route::get('/failed/{payment}', [RazorpayPaymentController::class, 'failedPage'])->name('failed-page');
    
    
});
require __DIR__.'/auth.php';
