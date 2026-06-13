<?php

use App\Http\Controllers\Admin\Activities\ActivityController;
use App\Http\Controllers\Admin\Appointments\AppointmentController;
use App\Http\Controllers\Admin\Articles\ArticleController;
use App\Http\Controllers\Admin\AudioBooks\AudioBookController;
use App\Http\Controllers\Admin\Beneficiaries\BeneficiaryController;
use App\Http\Controllers\Admin\Blogs\BlogController;
use App\Http\Controllers\Admin\Boards\BoardController;
use App\Http\Controllers\Admin\Branches\BranchController;
use App\Http\Controllers\Admin\Cards\CardController;
use App\Http\Controllers\Admin\Career\JobCategoryController;
use App\Http\Controllers\Admin\Career\JobController;
use App\Http\Controllers\Admin\Categories\CategoryController;
use App\Http\Controllers\Admin\Charities\CharityController;
use App\Http\Controllers\Admin\Complaints\ComplaintController;
use App\Http\Controllers\Admin\Consultants\ConsultantController;
use App\Http\Controllers\Admin\Doctors\DoctorController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\Coupons\CouponController;
use App\Http\Controllers\Admin\Courses\CourseController;
use App\Http\Controllers\Admin\Deals\DealController;
use App\Http\Controllers\Admin\Donations\DonationController;
use App\Http\Controllers\Admin\Donors\DonorController;
use App\Http\Controllers\Admin\Employees\EmployeeController;
use App\Http\Controllers\Admin\Events\EventController;
use App\Http\Controllers\Admin\Experiments\ExperimentController;
use App\Http\Controllers\Admin\Faqs\FaqController;
use App\Http\Controllers\Admin\Galleries\GalleryController;
use App\Http\Controllers\Admin\LabTypes\LabTypeController;
use App\Http\Controllers\Admin\Languages\LanguageController;
use App\Http\Controllers\Admin\ListColumns\ListColumnController;
use App\Http\Controllers\Admin\MainLessons\MainLessonController;
use App\Http\Controllers\Admin\MarketingCampaigns\MarketingCampaignController;
use App\Http\Controllers\Admin\Members\MemberController;
use App\Http\Controllers\Admin\Pages\PageController;
use App\Http\Controllers\Admin\Partners\PartnerController;
use App\Http\Controllers\Admin\Videos\VideoController;
use App\Http\Controllers\Admin\BeforeAfters\BeforeAfterController;
use App\Http\Controllers\Admin\Patients\PatientController;
use App\Http\Controllers\Admin\Plans\PlanController;
use App\Http\Controllers\Admin\Portfolios\PortfolioController;
use App\Http\Controllers\Admin\Products\ProductController;
use App\Http\Controllers\Admin\Projects\ProjectController;
use App\Http\Controllers\Admin\RequestQuoteController;
use App\Http\Controllers\Admin\RewardPoints\RewardPointController;
use App\Http\Controllers\Admin\RewardTransactions\RewardTransactionController;
use App\Http\Controllers\Admin\Sections\SectionController;
use App\Http\Controllers\Admin\Services\ServicesController;
use App\Http\Controllers\Admin\Shipping\ShippingController;
use App\Http\Controllers\Admin\Sliders\SliderController;
use App\Http\Controllers\Admin\SpeakLanguages\SpeakLanguageController;
use App\Http\Controllers\Admin\SupportTickets\SupportTicketController;
use App\Http\Controllers\Admin\Teams\TeamController;
use App\Http\Controllers\Admin\Testimonials\TestimonialController;
use App\Http\Controllers\Admin\TrainingTools\TrainingToolController;
use App\Http\Controllers\Admin\TrainingYourEyes\TrainingYourEyeController;
use App\Http\Controllers\Admin\Usefullinks\UsefullinksController;
use App\Http\Controllers\Admin\Users\AdminController;
use App\Http\Controllers\Admin\Users\UserController;
use App\Http\Controllers\Admin\Volunteers\VolunteerController;
use Illuminate\Support\Facades\Route;
use PragmaRX\Tracker\Tracker;


use App\Http\Controllers\Admin\Centers\CenterController;
use App\Http\Controllers\Admin\Applications\ApplicationController;
use App\Http\Controllers\Admin\Licenses\LicenseController;
use App\Http\Controllers\Admin\Invoices\InvoiceController;
use App\Http\Controllers\Admin\Payments\PaymentController;
use App\Http\Controllers\Admin\NotificationLogs\NotificationLogController;
use App\Http\Controllers\Admin\Surveys\SurveyController;
use App\Http\Controllers\Admin\Surveys\QuestionController;
use App\Http\Controllers\Admin\Surveys\ResponseController;








Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {
    Route::group(['prefix' => 'admin'], function () {
        Route::get('login', [\App\Http\Controllers\Admin\AuthControllers::class, 'getLogin'])->name('admin.get.login');
        Route::post('post/login', [\App\Http\Controllers\Admin\AuthControllers::class, 'postLogin'])->name('admin.post.login');
    });

    Route::group(['prefix' => 'admin', 'middleware' => 'auth:admin'], function () {

        Route::group(['prefix' => 'laravel-filemanager'], function () {
            \UniSharp\LaravelFilemanager\Lfm::routes();
        });

        Route::get('dashbord', [\App\Http\Controllers\Admin\AuthControllers::class, 'getDashbord'])->name('admin.dashbord');
        Route::get('logout', [\App\Http\Controllers\Admin\AuthControllers::class, 'logout'])->name('admin.logout');
        // settings route
        Route::group(['prefix' => 'settings'], function () {
            Route::get('/', [\App\Http\Controllers\Admin\Settings\SettingController::class, 'index'])->name('settings.index');
            Route::post('update', [\App\Http\Controllers\Admin\Settings\SettingController::class, 'update'])->name('settings.update');
        });

        // start categories route
        Route::resource('categories', CategoryController::class);
        // end categories route

        // start services route
        Route::resource('services', ServicesController::class);
        // end services route

        // start blogs route
        Route::resource('blogs', BlogController::class);
        // end blogs route

        // start speak_languages route
        Route::resource('speak_languages', SpeakLanguageController::class);
        // end speak_languages route

        // start audio_books route
        Route::resource('audio_books', AudioBookController::class);
        // end audio_books route

        // start plans route
        Route::resource('plans', PlanController::class);
        // end plans route


        // start main_lessons route
        Route::resource('main_lessons', MainLessonController::class);
        // end main_lessons route

        // start training_tools route
        Route::resource('training_tools', TrainingToolController::class);
        // end training_tools route
        //

        // start training_your_eyes route
        Route::resource('training_your_eyes', TrainingYourEyeController::class);
        // end training_your_eyes route

        // start lab_types route
        Route::resource('lab_types', LabTypeController::class);
        // end lab_types route

        //  // start experiments route
        Route::resource('experiments', ExperimentController::class);
        // end experiments route


        // start faqs route
        Route::resource('faqs', FaqController::class);
        // end faqs route


        Route::group(['prefix' => 'notify'], function () {

            Route::get('notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notify.index');

            Route::get('send/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'SendNotify'])->name('notify.send');
        });

        Route::group(['prefix' => 'fcm_notify'], function () {
            Route::get('notifications', [\App\Http\Controllers\Admin\FCMNotificationController::class, 'index'])->name('fcm_notify.index');
            Route::post('send/notifications', [\App\Http\Controllers\Admin\FCMNotificationController::class, 'SendNotify'])->name('fcm_notify.send');
        });


        // start admins route
        Route::resource('admins', AdminController::class);
        // end admins route

        // start languages route
        Route::resource('languages', LanguageController::class);
        // end languages route


        // start jobcategories route
        Route::resource('jobcategories', JobCategoryController::class);
        // end jobcategories route

        // start jobs route
        Route::resource('jobs', JobController::class);
        // end jobs route

        // start eventCalendars route
        Route::resource('eventcalendars', \App\Http\Controllers\Admin\EventCalendars\EventController::class);
        // end eventCalendars route


        // start eventcategories route
        Route::resource('eventcategories', \App\Http\Controllers\Admin\Events\CategoryController::class);
        // end eventcategories route

        // start events route
        Route::resource('events', EventController::class);
        // end events route

        // event bookings
        Route::group(['prefix' => 'eventsBookings'], function () {
            Route::get('/', [\App\Http\Controllers\Admin\Events\BookingController::class, 'index'])->name('eventbookings.index');
            Route::get('delete/{id}', [\App\Http\Controllers\Admin\Events\BookingController::class, 'destroy'])->name('eventbookings.delete');
            Route::get('details/{id}', [\App\Http\Controllers\Admin\Events\BookingController::class, 'getDetails'])->name('eventbookings.details');
            Route::get('event/report', [\App\Http\Controllers\Admin\Events\BookingController::class, 'getReport'])->name('eventbookings.report');
            Route::get('event/get/report', [\App\Http\Controllers\Admin\Events\BookingController::class, 'getEventReport'])->name('eventbookings.getEventReport');
        });

        // start courseCategories route
        Route::resource('courseCategories', \App\Http\Controllers\Admin\Courses\CategoryController::class);
        // end courseCategories route

        // start courses route
        Route::resource('courses', CourseController::class);
        // end courses route

        // course bookings
        Route::group(['prefix' => 'coursesBookings'], function () {
            Route::get('/', [\App\Http\Controllers\Admin\Courses\BookingController::class, 'index'])->name('coursesBookings.index');
            Route::delete('delete/{id}', [\App\Http\Controllers\Admin\Courses\BookingController::class, 'destroy'])->name('coursesBookings.delete');
            Route::get('details/{id}', [\App\Http\Controllers\Admin\Courses\BookingController::class, 'getDetails'])->name('coursesBookings.details');
        });


        // start productCategories route
        Route::resource('productCategories', \App\Http\Controllers\Admin\Products\CategoryController::class);
        // end productCategories route

        // start products route
        Route::resource('products', ProductController::class);
        // end products route

        // orders route
        Route::group(['prefix' => 'orders'], function () {
            Route::get('/', [\App\Http\Controllers\Admin\Orders\OrderController::class, 'index'])->name('orders.index');
            Route::get('completed', [\App\Http\Controllers\Admin\Orders\OrderController::class, 'GetOrderCompleted'])->name('orders.complete');
        });

        // start shippings route
        Route::resource('shippings', ShippingController::class);
        // end shippings route

        // start coupons route
        Route::resource('coupons', CouponController::class);
        // end coupons route

        // start donations route
        Route::resource('donations', DonationController::class);
        // end donations route


        // start articleCategories route
        Route::resource('articleCategories', App\Http\Controllers\Admin\Articles\CategoryController::class);
        // end articleCategories route

        // start articles route
        Route::resource('articles', ArticleController::class);
        // end articles route

        // start articles route
        Route::resource('tickets', SupportTicketController::class);
        // end articles route


        // start members route
        Route::resource('members', MemberController::class);
        // end members route

        // start gallerycategories route
        Route::resource('gallerycategories', \App\Http\Controllers\Admin\Galleries\CategoryController::class);
        // end gallerycategories route


        // start galleries route
        Route::resource('galleries', GalleryController::class);
        // end galleries route


        // start portfolios route
        Route::resource('portfolios', PortfolioController::class);
        // end portfolios route

        // footer route
        Route::group(['prefix' => 'footers'], function () {
            //            Route::get('/',[\App\Http\Controllers\Admin\FooterController::class,'index'])->name('footers.index');
            //            Route::get('create',[\App\Http\Controllers\Admin\Portfolios\PortfolioController::class,'create'])->name('portfolios.create');
            //            Route::post('store',[\App\Http\Controllers\Admin\Portfolios\PortfolioController::class,'store'])->name('portfolios.store');
            Route::get('edit/{id}', [\App\Http\Controllers\Admin\FooterController::class, 'edit'])->name('footers.edit');
            Route::post('update', [\App\Http\Controllers\Admin\FooterController::class, 'update'])->name('footers.update');
            //            Route::get('delete/{id}',[\App\Http\Controllers\Admin\Portfolios\PortfolioController::class,'destroy'])->name('portfolios.delete');
        });

        // start usefullinks route
        Route::resource('usefullinks', UsefullinksController::class);
        // end usefullinks route

        // start menus route
        Route::get('menus', [UsefullinksController::class, 'menus'])->name('menus.index');
        // end menus route

        // start contacts route
        Route::resource('contacts', ContactController::class)->only(['index', 'edit', 'update']);
        // end contacts route

        // start request_quotes route
        Route::resource('request_quotes', RequestQuoteController::class)->only(['index', 'edit', 'update']);
        // end request_quotes route


        // start pages route
        Route::resource('pages', PageController::class);
        // end pages route

        //start testimonials route
        Route::resource('testimonials', TestimonialController::class);
        // end testimonials route

        // start teams route
        Route::resource('teams', TeamController::class);
        // end teams route

        // start partners route
        Route::resource('partners', PartnerController::class);
        // end partners route

        // start videos route
        Route::resource('videos', VideoController::class);
        // end videos route

        // start before_afters route
        Route::resource('before_afters', BeforeAfterController::class);
        // end before_afters route

        // start sliders route
        Route::resource('sliders', SliderController::class);
        // end sliders route


        // start charities route
        Route::resource('charities', CharityController::class);
        // end charities route

        // start branches route
        Route::resource('branches', BranchController::class);
        // end branches route

        // start volunteers route
        Route::resource('volunteers', VolunteerController::class);
        // end volunteers route


        // start marketing_campaigns route
        Route::resource('marketing_campaigns', MarketingCampaignController::class);
        // end marketing_campaigns route

        // start complaints route
        Route::resource('complaints', ComplaintController::class);
        // end complaints route

        // start employees route
        Route::resource('employees', EmployeeController::class);
        // end employees route

        // start donors route
        Route::resource('donors', DonorController::class);
        // end donors route

        // start beneficiaries route
        Route::resource('beneficiaries', BeneficiaryController::class);
        // end beneficiaries route

        // ==========================
        // Start Patients Routes
        // ==========================
        Route::resource('patients', PatientController::class);
        Route::get('patients/{patient}/points', [PatientController::class, 'showPoints'])->name('patients.points');
        Route::post('patients/{patient}/award-points', [PatientController::class, 'awardPoints'])->name('patients.award-points');
        Route::post('patients/{patient}/deduct-points', [PatientController::class, 'deductPoints'])->name('patients.deduct-points');
        Route::post('patients/{patient}/activate', [PatientController::class, 'activatePatient'])->name('patients.activate');
        Route::post('patients/{patient}/reject', [PatientController::class, 'rejectPatient'])->name('patients.reject');
        // ==========================
        // End Patients Routes
        // ==========================

        // ==========================
        // Start Reward Points Routes
        // ==========================
        Route::resource('reward-points', RewardPointController::class);
        // ==========================
        // End Reward Points Routes
        // ==========================

        // ==========================
        // Start Reward Transactions Routes
        // ==========================
        Route::resource('reward-transactions', RewardTransactionController::class)->only(['index', 'create', 'store', 'show']);
        // ==========================
        // End Reward Transactions Routes
        // ==========================


        // start activities route
        Route::resource('activities', ActivityController::class);
        // end activities route

        // start deals route
        Route::resource('deals', DealController::class);
        // end deals route

        // Project Routes
        Route::resource('projects', ProjectController::class);

        // Board Routes
        Route::resource('boards', BoardController::class);

        Route::prefix('projects/{project}')->group(function () {
            Route::post('/boards', [BoardController::class, 'storeAPI'])->name('api.boards.store');
            Route::put('/boards/{board}', [BoardController::class, 'updateAPI'])->name('api.boards.update');
            Route::delete('/boards/{board}', [BoardController::class, 'destroyAPI'])->name('api.boards.destroy');

            // List Columns
            Route::post('/boards/{board}/columns', [ListColumnController::class, 'store'])->name('api.columns.store');
            Route::put('/columns/{column}', [ListColumnController::class, 'update'])->name('api.columns.update');
            Route::delete('/columns/{column}', [ListColumnController::class, 'destroy'])->name('api.columns.destroy');

            // Cards
            Route::post('/columns/{column}/cards', [CardController::class, 'store'])->name('api.cards.store');
            Route::put('/cards/{card}', [CardController::class, 'update'])->name('api.cards.update');
            Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('api.cards.destroy');
        });


        //for system lincens
        // ==========================
        // Start Centers Routes
        // ==========================
        Route::resource('centers', CenterController::class);
        // ==========================
        // End Centers Routes
        // ==========================


        // ==========================
        // Start Applications Routes
        // ==========================
        Route::resource('applications', ApplicationController::class);
        // ==========================
        // End Applications Routes
        // ==========================


        // ==========================
        // Start Licenses Routes
        // ==========================
        Route::resource('licenses', LicenseController::class);
        // ==========================
        // End Licenses Routes
        // ==========================


        // ==========================
        // Start Invoices Routes
        // ==========================
        Route::resource('invoices', InvoiceController::class);
        // ==========================
        // End Invoices Routes
        // ==========================


        // ==========================
        // Start Payments Routes
        // ==========================
        Route::resource('payments', PaymentController::class);
        // ==========================
        // End Payments Routes
        // ==========================


        // ==========================
        // Start Notification Logs Routes
        // ==========================
        Route::resource('notification-logs', NotificationLogController::class);
        // ==========================
        // End Notification Logs Routes
        // ==========================
        //for system lincens



        // sections route
        Route::group(['prefix' => 'sections'], function () {
            Route::get('/{type}', [SectionController::class, 'index'])->name('sections.index');
            Route::post('update', [SectionController::class, 'update'])->name('sections.update');
        });



        //  // start consultants route
        Route::resource('consultants', ConsultantController::class);
        // end consultants route //

        //  // start appointments route
        Route::resource('appointments', AppointmentController::class);
        Route::prefix('appointments')->name('appointments.')->group(function () {
            Route::post('{id}/complete', [AppointmentController::class, 'complete'])->name('complete');
            Route::post('{id}/no-show', [AppointmentController::class, 'noShow'])->name('no-show');
            Route::post('{id}/confirm', [AppointmentController::class, 'confirm'])->name('confirm');
            Route::post('{id}/cancel', [AppointmentController::class, 'cancel'])->name('cancel');
            Route::put('{id}/status', [AppointmentController::class, 'updateStatus'])->name('update-status');
            Route::get('view/calendar', [AppointmentController::class, 'calendar'])->name('calendar');
        });
        // end appointments route

        // start doctors route
        Route::resource('doctors', DoctorController::class);
        // end doctors route



        // Start Modules E-book route
        include 'e-book.php';
        // End Modules E-book route

        // ==========================
        // Start Surveys Routes
        // ==========================
        Route::resource('surveys', SurveyController::class);
        Route::get('surveys/{survey}/clone', [SurveyController::class, 'clone'])->name('surveys.clone');
        Route::put('surveys/{survey}/status', [SurveyController::class, 'updateStatus'])->name('surveys.status');

        // Survey Questions API (AJAX)
        Route::prefix('surveys/{survey}/questions')->group(function () {
            Route::get('/', [QuestionController::class, 'index'])->name('surveys.questions.index');
            Route::post('/', [QuestionController::class, 'store'])->name('surveys.questions.store');
            Route::put('/{question}', [QuestionController::class, 'update'])->name('surveys.questions.update');
            Route::delete('/{question}', [QuestionController::class, 'destroy'])->name('surveys.questions.destroy');
            Route::post('/reorder', [QuestionController::class, 'reorder'])->name('surveys.questions.reorder');
        });

        // Survey Responses
        Route::prefix('surveys/{survey}/responses')->group(function () {
            Route::get('/', [ResponseController::class, 'index'])->name('surveys.responses.index');
            Route::get('/{response}', [ResponseController::class, 'show'])->name('surveys.responses.show');
            Route::delete('/{response}', [ResponseController::class, 'destroy'])->name('surveys.responses.destroy');
            Route::get('/export/{format?}', [ResponseController::class, 'export'])->name('surveys.responses.export');
        });

        // Survey Analytics
        Route::get('surveys/{survey}/analytics', [ResponseController::class, 'analytics'])->name('surveys.analytics');
        // ==========================
        // End Surveys Routes
        // ==========================


    });
});
