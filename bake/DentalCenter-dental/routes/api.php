<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\SurveyApiController;
use App\Http\Controllers\API\Projects\CardController;
use App\Http\Controllers\API\Projects\BoardController;
use UniSharp\LaravelFilemanager\Middlewares\MultiUser;
use App\Http\Controllers\API\Projects\ProjectController;
use App\Http\Controllers\API\Projects\ListColumnController;
use UniSharp\LaravelFilemanager\Middlewares\CreateDefaultFolder;





/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['prefix' => 'v1'], function () {
    /** Quick sanity check — visiting /api/v1 in the browser should not 404 */
    Route::get('/', function () {
        return response()->json([
            'ok'      => true,
            'message' => 'DentalCenter API v1',
            'endpoints' => [
                'orthoflow_clinical' => url('/api/v1/orthoflow/clinical'),
                'orthoflow_bootstrap' => url('/api/v1/orthoflow/bootstrap'),
                'patient_booking_config' => url('/api/v1/patient/booking/config'),
            ],
        ]);
    });

    Route::group(['middleware' => 'auth:sanctum'], function () {

        Route::post('course/booking', [\App\Http\Controllers\API\Courses\CourseController::class, 'bookingCourse']);
        Route::post('courses/review/{id}', [App\Http\Controllers\API\Courses\CourseController::class, 'make_review']);


        Route::post('event/booking', [\App\Http\Controllers\API\EventController::class, 'bookingEvent']);

        Route::post('jobs/apply', [\App\Http\Controllers\API\Jobs\JobController::class, 'applyJob']);

        Route::post('products/review/{id}', [App\Http\Controllers\API\Products\ProductController::class, 'make_review']);




        Route::group(['prefix' => 'laravel-filemanager', 'name' => 'api.', 'namespace' => 'api'], function () {
            $middleware = [CreateDefaultFolder::class, MultiUser::class];
            $namespace = '\\UniSharp\\LaravelFilemanager\\Controllers\\';
            Route::group(compact('middleware', 'namespace'), function () {
                // upload
                Route::any('/upload', ['uses' => 'UploadController@upload',]);
            });
        });
    });

    // user auth [register and login]
    Route::post('users/auth/register', [\App\Http\Controllers\API\UserController::class, 'register']);
    Route::post('users/auth/login', [\App\Http\Controllers\API\UserController::class, 'login']);
    Route::post('users/auth/logout', [\App\Http\Controllers\API\UserController::class, 'logout']);

    // ==========================
    // Start Patient APIs
    // ==========================
    Route::group(['prefix' => 'patient'], function () {
        // Public patient routes
        Route::post('auth/register', [\App\Http\Controllers\API\Patients\PatientAuthController::class, 'register']);
        Route::post('auth/login', [\App\Http\Controllers\API\Patients\PatientAuthController::class, 'login']);

        // Activation routes
        Route::post('auth/activate', [\App\Http\Controllers\API\Patients\PatientAuthController::class, 'activate']);
        Route::post('auth/resend-activation', [\App\Http\Controllers\API\Patients\PatientAuthController::class, 'resendActivation']);

        // Public patient booking routes (guest submit + slot check)
        Route::group(['prefix' => 'booking'], function () {
            Route::get('config', [\App\Http\Controllers\API\FrontendBookingController::class, 'getConfig']);
            Route::get('services', [\App\Http\Controllers\API\FrontendBookingController::class, 'getServices']);
            Route::get('resources', [\App\Http\Controllers\API\FrontendBookingController::class, 'getResources']);
            Route::get('availability', [\App\Http\Controllers\API\FrontendBookingController::class, 'getAvailability']);
            Route::get('available-dates', [\App\Http\Controllers\API\FrontendBookingController::class, 'availableDates']);
            Route::post('check-slot', [\App\Http\Controllers\API\FrontendBookingController::class, 'checkSlot']);
            Route::post('submit', [\App\Http\Controllers\API\FrontendBookingController::class, 'submitBooking']);
            Route::post('attempt', [\App\Http\Controllers\API\FrontendBookingController::class, 'recordAttempt']);
        });

        // Authenticated patient portal + booking actions (patient Sanctum guard)
        Route::group(['middleware' => 'auth:api-patient'], function () {
            Route::post('auth/logout', [\App\Http\Controllers\API\Patients\PatientAuthController::class, 'logout']);
            Route::get('profile', [\App\Http\Controllers\API\Patients\PatientAuthController::class, 'profile']);
            Route::put('profile', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'updateProfile']);

            Route::get('dashboard', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'dashboard']);
            Route::get('appointments', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'appointments']);
            Route::get('appointments/{id}', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'appointmentDetail']);
            Route::post('appointments/book', [\App\Http\Controllers\API\FrontendBookingController::class, 'submitBooking']);
            Route::post('appointments/{id}/claim', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'claimAppointment']);
            Route::put('booking/{id}/reschedule', [\App\Http\Controllers\API\FrontendBookingController::class, 'reschedule']);

            Route::get('invoices', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'invoices']);
            Route::get('invoices/{id}', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'invoiceDetail']);
            Route::get('invoices/{id}/pdf', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'invoicePdf']);
            Route::get('rewards', [\App\Http\Controllers\API\Patients\PatientPortalController::class, 'rewards']);
        });
    });
    // ==========================
    // End Patient APIs
    // ==========================

    // OrthoFlow (orthodontic patient portal UI — DentalCenter front)
    require __DIR__ . '/orthoflow_routes.php';

    // pages api
    Route::get('pages', [\App\Http\Controllers\API\PageController::class, 'getAllPages']);
    Route::get('pages/{id}', [\App\Http\Controllers\API\PageController::class, 'getPageDetails']);
    // categories api
    Route::get('categories', [\App\Http\Controllers\API\CategoryController::class, 'getAllCategories']);
    Route::get('categories/{id}', [\App\Http\Controllers\API\CategoryController::class, 'getCategoryDetails']);
    // services api
    Route::get('services', [\App\Http\Controllers\API\ServicesController::class, 'getAllServices']);
    Route::get('services/{id}', [\App\Http\Controllers\API\ServicesController::class, 'getServicesDetails']);
    // portfolios api
    Route::get('portfolios', [\App\Http\Controllers\API\PortfolioController::class, 'getAllPortfolios']);
    Route::get('portfolios/{id}', [\App\Http\Controllers\API\PortfolioController::class, 'getPortfolioDetails']);
    // faqs api
    Route::get('faqs', [\App\Http\Controllers\API\FaqController::class, 'getAllFaqs']);
    Route::get('faqs/{id}', [\App\Http\Controllers\API\FaqController::class, 'getFaqDetails']);
    // blogs api
    Route::get('blogs', [\App\Http\Controllers\API\BlogController::class, 'getAllBlogs']);
    Route::get('blogs/{id}', [\App\Http\Controllers\API\BlogController::class, 'getBlogDetails']);
    // articles categories api
    Route::get('articleCategories', [\App\Http\Controllers\API\Articles\CategoryController::class, 'getAllArticleCategories']);
    Route::get('articleCategories/{id}', [\App\Http\Controllers\API\Articles\CategoryController::class, 'getArticleCategoryDetails']);
    // articles
    Route::get('articles', [\App\Http\Controllers\API\Articles\ArticleController::class, 'getArticles']);
    Route::get('articles/{id}', [\App\Http\Controllers\API\Articles\ArticleController::class, 'getArticleDetails']);
    // job categories api
    Route::get('jobCategories', [\App\Http\Controllers\API\Jobs\CategoryController::class, 'getAllJobCategories']);
    Route::get('jobCategories/{id}', [\App\Http\Controllers\API\Jobs\CategoryController::class, 'getJobCategoryDetails']);
    // articles
    Route::get('jobs', [\App\Http\Controllers\API\Jobs\JobController::class, 'getAllJobs']);
    Route::get('jobs/{id}', [\App\Http\Controllers\API\Jobs\JobController::class, 'getJobDetails']);

    // gallery categories api
    Route::get('galleryCategories', [\App\Http\Controllers\API\Galleries\CategoryController::class, 'getAllGalleryCategories']);
    Route::get('galleryCategories/{id}', [\App\Http\Controllers\API\Galleries\CategoryController::class, 'getGalleryCategoryDetails']);

    // galleries
    Route::get('galleries', [\App\Http\Controllers\API\Galleries\GalleryController::class, 'getGalleries']);
    Route::get('galleries/{id}', [\App\Http\Controllers\API\Galleries\GalleryController::class, 'getGalleryDetails']);
    // admins
    Route::get('admins', [\App\Http\Controllers\API\AdminController::class, 'getAdmins']); // not done
    Route::get('admin/{id}', [\App\Http\Controllers\API\AdminController::class, 'getAdminDetails']); // not done
    // users
    Route::get('users', [\App\Http\Controllers\API\UserController::class, 'getUsers']); // not done
    Route::get('user/{id}', [\App\Http\Controllers\API\UserController::class, 'getUserDetails']); // not done
    // doctors
    Route::get('doctors', [\App\Http\Controllers\API\DoctorController::class, 'getDoctors']);
    Route::get('doctors/{id}', [\App\Http\Controllers\API\DoctorController::class, 'getDoctorDetails']);
    // languages
    Route::get('languages', [\App\Http\Controllers\API\languageController::class, 'getLanguages']);
    Route::get('languages/{id}', [\App\Http\Controllers\API\languageController::class, 'getLanguageDetails']);
    // event Calendars
    Route::get('eventCalendars', [\App\Http\Controllers\API\EventCalendarController::class, 'getEventCalendars']);
    Route::get('eventCalendars/{id}', [\App\Http\Controllers\API\EventCalendarController::class, 'getEventCalendarDetails']);
    // events categories
    Route::get('eventsCategories', [\App\Http\Controllers\API\EventCategoryController::class, 'getAllEventsCategories']);
    Route::get('eventsCategories/{id}', [\App\Http\Controllers\API\EventCategoryController::class, 'getAllEventCategoryDetails']);
    // events
    Route::get('events', [\App\Http\Controllers\API\EventController::class, 'getAllEvents']);
    Route::get('events/{id}', [\App\Http\Controllers\API\EventController::class, 'getAllEventDetails']);
    // courses categories
    Route::get('coursesCategories', [\App\Http\Controllers\API\Courses\CategoryController::class, 'getAllCoursesCategories']);
    Route::get('coursesCategories/{id}', [\App\Http\Controllers\API\Courses\CategoryController::class, 'getAllCourseCategoryDetails']);
    // courses
    Route::get('courses', [\App\Http\Controllers\API\Courses\CourseController::class, 'getAllCourses']);
    Route::get('courses/{id}', [\App\Http\Controllers\API\Courses\CourseController::class, 'getCourseDetails']);

    // products categories
    Route::get('productCategories', [\App\Http\Controllers\API\Products\Categories\CategoryController::class, 'getAllProductsCategories']);
    Route::get('productCategories/{id}', [\App\Http\Controllers\API\Products\Categories\CategoryController::class, 'getProductCategoryDetails']);
    // products
    Route::get('products', [\App\Http\Controllers\API\Products\ProductController::class, 'getAllProducts']);
    Route::get('products/{id}', [\App\Http\Controllers\API\Products\ProductController::class, 'getProductsDetails']);
    // shipping
    Route::get('shipping', [\App\Http\Controllers\API\ShippingController::class, 'getAllShipping']);
    Route::get('shipping/{id}', [\App\Http\Controllers\API\ShippingController::class, 'getShippingDetails']);
    // coupons
    Route::get('coupons', [\App\Http\Controllers\API\CouponController::class, 'getAllCoupons']);
    Route::get('coupons/{id}', [\App\Http\Controllers\API\CouponController::class, 'getCouponDetails']);
    // donations
    Route::get('donations', [\App\Http\Controllers\API\DonationController::class, 'getAllDonations']);
    Route::get('donations/{id}', [\App\Http\Controllers\API\DonationController::class, 'getDonationDetails']);

    // support ticket
    Route::get('tickets', [\App\Http\Controllers\API\TicketController::class, 'getAllTickets']);
    Route::get('ticket/{id}', [\App\Http\Controllers\API\TicketController::class, 'getTicketDetails']);
    Route::get('tickets/open', [\App\Http\Controllers\API\TicketController::class, 'getTicketsOpen']);
    Route::get('tickets/close', [\App\Http\Controllers\API\TicketController::class, 'getTicketsClose']);
    // get theams from database
    Route::get('theams', [\App\Http\Controllers\API\TheamController::class, 'getAllTheams']);
    Route::get('theam/{name}', [\App\Http\Controllers\API\TheamController::class, 'getTheamDetails']);

    // footer and useful links
    Route::get('footer/useful-links', [\App\Http\Controllers\API\FooterController::class, 'getAllLinks']);
    Route::get('footer/useful-link/{id}', [\App\Http\Controllers\API\FooterController::class, 'getLinkDetails']);

    // get footer data
    Route::get('footer/{id}', [\App\Http\Controllers\API\FooterController::class, 'getFooterData']);
    Route::post('contacts', [\App\Http\Controllers\API\ContactController::class, 'store']);

    Route::post('request_quotes', [\App\Http\Controllers\API\RequestQuoteController::class, 'store']);
    Route::post('newsletter', [\App\Http\Controllers\API\NewsletterController::class, 'store']);


    // menus
    Route::get('menus', [\App\Http\Controllers\API\MenuController::class, 'getAllMenu']);
    Route::get('menus/{id}', [\App\Http\Controllers\API\MenuController::class, 'getMenuDetails']);


    //Start teams
    Route::get('teams', [\App\Http\Controllers\API\TeamController::class, 'getAllTeams']);
    Route::get('teams/{id}', [\App\Http\Controllers\API\TeamController::class, 'getTeamDetails']);
    //End teams

    //Start partners
    Route::get('partners', [\App\Http\Controllers\API\PartnerController::class, 'getAllPartners']);
    Route::get('partners/{id}', [\App\Http\Controllers\API\PartnerController::class, 'getPartnerDetails']);
    //End partners

    //Start videos
    Route::get('videos', [\App\Http\Controllers\API\VideoController::class, 'getAllVideos']);
    Route::get('videos/{id}', [\App\Http\Controllers\API\VideoController::class, 'getVideoDetails']);
    //End videos

    //Start before_afters
    Route::get('before_afters', [\App\Http\Controllers\API\BeforeAfterController::class, 'getAllBeforeAfters']);
    Route::get('before_afters/featured', [\App\Http\Controllers\API\BeforeAfterController::class, 'getFeaturedCases']);
    Route::get('before_afters/{id}', [\App\Http\Controllers\API\BeforeAfterController::class, 'getBeforeAfterDetails']);
    //End before_afters


    //Start sliders
    Route::get('sliders', [\App\Http\Controllers\API\SliderController::class, 'getAllSliders']);
    Route::get('sliders/{id}', [\App\Http\Controllers\API\SliderController::class, 'getSliderDetails']);
    //End sliders

    //Start testimonials
    Route::get('testimonials', [\App\Http\Controllers\API\TestimonialController::class, 'getAllTestimonials']);
    Route::get('testimonials/featured', [\App\Http\Controllers\API\TestimonialController::class, 'getFeaturedTestimonials']);
    Route::get('testimonials/{id}', [\App\Http\Controllers\API\TestimonialController::class, 'getTestimonialDetails']);
    //End testimonials


    // charities api
    Route::get('charities', [\App\Http\Controllers\API\CharityController::class, 'index']);
    Route::get('charities/{id}', [\App\Http\Controllers\API\CharityController::class, 'show']);
    //End charities

    // Branches api
    Route::get('branches', [\App\Http\Controllers\API\BranchController::class, 'index']);
    Route::get('branches/{id}', [\App\Http\Controllers\API\BranchController::class, 'show']);
    //End Branches

    // get setting data
    Route::get('settings', [\App\Http\Controllers\API\SettingController::class, 'getSettingsData']);
    Route::get('setting/{key}', [\App\Http\Controllers\API\SettingController::class, 'getSettingDetails']);
    Route::get('setting/all/social_media', [\App\Http\Controllers\API\SettingController::class, 'getSocial']);
    Route::get('setting/all/section_status', [\App\Http\Controllers\API\SettingController::class, 'section_status']);
    Route::get('setting/all/modules_status', [\App\Http\Controllers\API\SettingController::class, 'modules_status']);

    // get sections data
    Route::get('sections/{type}', [\App\Http\Controllers\API\SectionController::class, 'getSectionDetails']);



    // Start Modules E-book route
    include 'api-e-book.php';
    // End Modules E-book route

    Route::middleware('auth:sanctum')->group(function () {

        // Projects
        Route::apiResource('projects', ProjectController::class);

        // Boards
        Route::apiResource('projects.boards', BoardController::class);

        // Columns
        Route::apiResource('boards.columns', ListColumnController::class);

        // Cards
        Route::apiResource('columns.cards', CardController::class);

        // Comments
        // Route::apiResource('cards.comments', CommentController::class);

        // Attachments
        //Route::apiResource('cards.attachments', AttachmentController::class)->only(['store', 'destroy']); // عادة رفع/حذف فقط
    });

    // ==========================
    // Start Public Surveys API
    // ==========================
    Route::get('surveys', [SurveyApiController::class, 'index']);
    Route::get('surveys/{slug}', [SurveyApiController::class, 'show']);
    Route::post('surveys/{slug}/respond', [SurveyApiController::class, 'respond']);
    Route::post('surveys/{slug}/upload', [SurveyApiController::class, 'uploadFile']);
    // ==========================
    // End Public Surveys API
    // ==========================


});
//Route::middleware('auth:api')->get('/user', function (Request $request) {
//    return $request->user();
//});
