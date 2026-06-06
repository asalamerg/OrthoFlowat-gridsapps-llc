<?php

use App\Models\Setting;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Support\Facades\Http;

function getRandomColor()
{
    $colors = ['primary', 'secondary', 'success', 'danger', 'info', 'custom1', 'custom2', 'custom3', 'custom4', 'custom5', 'custom6'];
    return $colors[array_rand($colors)];
}

function setting($key, $default = null)
{
    $setting = Setting::where('key', $key)->first();
    if ($setting)
        return $setting->plain_value;
    return $default;
}

function setting_section($key, $default = null)
{
    $section = \App\Models\Section::where('key', $key)->first();
    if ($section)
        return $section->value;
    return $default;
}

function get_all_modules()
{

    return [
        'blogs' => trans('modules.blogs'),
        'jobs' => trans('modules.jobs'),
        'galleries' => trans('modules.galleries'),
        'events' => trans('modules.events'),
        'courses' => trans('modules.courses'),
        'products' => trans('modules.products'),
        'donations' => trans('modules.donations'),
        'volunteers' => trans('modules.volunteers'),
        'complaints' => trans('modules.complaints'),
        'beneficiaries' => trans('modules.beneficiaries'),
        'donors' => trans('modules.donors'),
        'employees' => trans('modules.employees'),
        'activities' => trans('modules.activities'),
        'marketing_campaigns' => trans('modules.marketing_campaigns'),
        'deals' => trans('modules.deals'),
        'projects' => trans('modules.projects'),
        'articles' => trans('modules.articles'),
        'tickets' => trans('modules.tickets'),
        'e_books' => trans('modules.e_books'),
        'reward_points' => trans('modules.reward_points'),
        'patients' => trans('modules.patients'),
        'videos' => trans('modules.videos'),
    ];
}

function get_all_cards_e_book_modules()
{
    return [
        ['title' => trans('EBook/countries.plural'), 'link' => route('e-books.countries.index'), 'count' => \App\Models\EBook\Country::count(), 'icon' => 'fa fa-globe'],
        ['title' => trans('EBook/cities.plural'), 'link' => route('e-books.cities.index'), 'count' => \App\Models\EBook\City::count(), 'icon' => 'fa fa-location-arrow'],
        ['title' => trans('EBook/levels.plural'), 'link' => route('e-books.levels.index'), 'count' => \App\Models\EBook\Level::count(), 'icon' => 'fas fa-level-up-alt'],
        ['title' => trans('EBook/semesters.plural'), 'link' => route('e-books.semesters.index'), 'count' => \App\Models\EBook\Semester::count(), 'icon' => 'fas fa-calendar'],
        ['title' => trans('EBook/books.plural'), 'link' => route('e-books.books.index'), 'count' => \App\Models\EBook\Book::count(), 'icon' => 'fas fa-book'],
        ['title' => trans('EBook/units.plural'), 'link' => '', 'count' => \App\Models\EBook\Unit::count(), 'icon' => 'fas fa-list'],
        ['title' => trans('EBook/lessons.plural'), 'link' => '', 'count' => \App\Models\EBook\Lesson::count(), 'icon' => 'fa fa-th-list'],
        ['title' => trans('EBook/book_pages.plural'), 'link' => '', 'count' => \App\Models\EBook\BookPage::count(), 'icon' => 'fa fa-file'],
        ['title' => trans('EBook/page_sections.plural'), 'link' => '', 'count' => \App\Models\EBook\PageSection::count(), 'icon' => 'fas fa-th'],
        ['title' => trans('EBook/schools.plural'), 'link' => route('e-books.schools.index'), 'count' => \App\Models\EBook\School::count(), 'icon' => 'fa fa-building'],
        ['title' => trans('EBook/school_classes.plural'), 'link' => route('e-books.school_classes.index'), 'count' => \App\Models\EBook\SchoolClass::count(), 'icon' => 'fa fa-building'],
        ['title' => trans('EBook/school_privacies.plural'), 'link' => route('e-books.school_privacies.index'), 'count' => \App\Models\EBook\SchoolPrivacy::count(), 'icon' => 'fa fa-building'],
        ['title' => trans('EBook/education_directorates.plural'), 'link' => route('e-books.education_directorates.index'), 'count' => \App\Models\EBook\EducationDirectorate::count(), 'icon' => 'fa fa-building'],
        ['title' => trans('EBook/quizzes.plural'), 'link' => route('e-books.quizzes.index'), 'count' => \App\Models\EBook\Quiz::count(), 'icon' => 'fa fa-question'],
        ['title' => trans('EBook/questions.plural'), 'link' => '', 'count' => \App\Models\EBook\Question::count(), 'icon' => 'fa fa-question-circle'],
        ['title' => trans('EBook/answers.plural'), 'link' => '', 'count' => \App\Models\EBook\Answer::count(), 'icon' => 'fa fa-question-circle'],
        ['title' => trans('EBook/teachers.plural'), 'link' => route('e-books.teachers.index'), 'count' => \App\Models\EBook\Teacher::count(), 'icon' => 'fa fa-user'],
        ['title' => trans('EBook/parents.plural'), 'link' => route('e-books.parents.index'), 'count' => \App\Models\EBook\StudentParent::count(), 'icon' => 'fa fa-user'],
        ['title' => trans('EBook/students.plural'), 'link' => route('e-books.students.index'), 'count' => \App\Models\EBook\Student::count(), 'icon' => 'fa fa-user'],
    ];

}

function get_all_cards_education_games()
{
    return [
        [
            'key' => 'games_interests',
            'title' => trans('words.games_interests'),
            'link' => "#",
            'icon' => 'fa fa-thumbs-up',
            'count' => 551,
        ],
        [
            'key' => 'students_games',
            'title' => trans('words.students_games'),
            'link' => '#',
            'icon' => 'fa fa-users',
            'count' => 600
        ],
        [
            'key' => 'games',
            'title' => trans('words.games'),
            'link' => '#',
            'icon' => 'fa fa-gamepad',
            'count' => 520
        ],
        [
            'key' => 'ages',
            'title' => trans('words.ages'),
            'link' => '#',
            'icon' => 'fa fa-child',
            'count' => 542
        ],
        [
            'key' => 'grades',
            'title' => trans('words.grades'),
            'link' => '#',
            'icon' => 'fa fa-level-up',
            'count' => 200
        ],
        [
            'key' => 'badges',
            'title' => trans('words.badges'),
            'link' => '#',
            'icon' => 'fa fa-certificate',
            'count' => 425
        ],
        [
            'key' => 'champions',
            'title' => trans('words.champions'),
            'link' => '#',
            'icon' => 'fa fa-gamepad',
            'count' => 425
        ],
    ];

}

function get_all_cards_speed_reading()
{
    return [
        [
            'key' => 'training_your_eyes',
            'title' => trans('words.training_your_eyes'),
            'link' => route('training_your_eyes.index'),
            'icon' => 'fa fa-file',
            'count' => \App\Models\TrainingYourEye::count(),
        ],
        [
            'key' => 'training_tools',
            'title' => trans('words.training Tools'),
            'link' => route('training_tools.index'),
            'icon' => 'fa fa-cogs',
            'count' => \App\Models\TrainingTool::count()
        ],


    ];

}

function get_all_cards_learning_languages()
{
    return [
        [
            'key' => 'main_lessons',
            'title' => trans('words.main_lessons'),
            'link' => route('main_lessons.index'),
            'icon' => 'fa fa-globe',
            'count' => \App\Models\MainLesson::count(),
        ],
        [
            'key' => 'speak_languages',
            'title' => trans('words.lessons_contents'),
            'link' => route('speak_languages.index'),
            'icon' => 'fa fa-globe',
            'count' => \App\Models\SpeakLanguage::count(),
        ],
        [
            'key' => 'audio_books',
            'title' => trans('words.audio_books'),
            'link' => route('audio_books.index'),
            'icon' => 'fa fa-book',
            'count' => \App\Models\AudioBook::count(),
        ],
        [
            'key' => 'plans',
            'title' => trans('words.plans'),
            'link' => route('plans.index'),
            'icon' => 'fa fa-tasks',
            'count' => \Rinvex\Subscriptions\Models\Plan::count(),
        ],

    ];

}

function get_all_cards_electronic_Lab()
{
    return [
        [
            'key' => 'lab_types',
            'title' => trans('words.lab_types'),
            'link' => route('lab_types.index'),
            'icon' => 'fa fa-flask',
            'count' => \App\Models\LabType::count(),
        ],
        [
            'key' => 'experiments',
            'title' => trans('words.experiments'),
            'link' => route('experiments.index'),
            'icon' => 'fa fa-flask',
            'count' => \App\Models\Experiment::count(),
        ],


    ];

}

function get_all_front_pages()
{

    return [
        ['title' => trans('lang.home'), 'url' => '/'],
        ['title' => trans('lang.about'), 'url' => 'about'],
        ['title' => trans('lang.contact'), 'url' => 'contact'],
        ['title' => trans('lang.services'), 'url' => 'services'],
        ['title' => trans('lang.testimonials'), 'url' => 'testimonials'],
        ['title' => trans('modules.blogs'), 'url' => 'blogs'],
        ['title' => trans('modules.jobs'), 'url' => 'careers'],
        ['title' => trans('modules.galleries'), 'url' => 'galleries'],
        ['title' => trans('modules.events'), 'url' => 'events'],
        ['title' => trans('modules.courses'), 'url' => 'courses'],
        ['title' => trans('modules.products'), 'url' => 'product'],
        ['title' => trans('modules.donations'), 'url' => 'donations'],
        ['title' => trans('modules.articles'), 'url' => 'articles'],
        ['title' => trans('modules.tickets'), 'url' => 'tickets'],


    ];
}

function get_all_modules_status()
{
    $modules_status = collect(get_all_modules())->keys()->mapWithKeys(function ($item) {

        return [$item => (boolean) setting("{$item}_module_status")];
    });

    return $modules_status;
}

function get_all_sections($type = "all")
{

    $all_sections = [
        'about' => trans('sections.about'),
        'experience' => trans('sections.experience'),
        'why_choose_us' => trans('sections.why_choose_us'),
        'counter_success' => trans('sections.counter_success'),
        'features' => trans('sections.features'),
        'solutions' => trans('sections.solutions'),
        'who_we_are' => trans('sections.who_we_are'),
        'process' => trans('sections.process'),
        'activities' => trans('sections.activities'),
        'steps' => trans('sections.steps'),

        'health_calculator' => trans('sections.health_calculator'),
        'banner' => trans('sections.banner'),
        'banner-top' => trans('sections.banner-top'),
        'banner-bottom' => trans('sections.banner-bottom'),


        'speakers' => trans('sections.speakers'),
        'floor_plan' => trans('sections.floor_plan'),
        'plans' => trans('sections.plans'),
        'agenda' => trans('sections.agenda'),
        'sponsors' => trans('sections.sponsors'),
        'benefits' => trans('sections.benefits'),
        'awards' => trans('sections.awards'),
        'future' => trans('sections.future'),
        'attendees' => trans('sections.attendees'),
        'branches' => trans('sections.branches'),
        'teams' => trans('sections.teams'),
        'charity' => trans('sections.charity'),
        'media_center' => trans('sections.media_center'),
        'video' => trans('sections.video'),
        'governance_guides' => trans('sections.governance_guides'),
        'terms' => trans('sections.terms'),
        'privacy_policy' => trans('sections.privacy_policy'),
        'reports' => trans('sections.reports'),
        'care_center' => trans('sections.care_center'),
        'management_gallery' => trans('sections.management_gallery'),
        'care_departments' => trans('sections.care_departments'),
        'static_clinics' => trans('sections.static_clinics'),
        'transport_clinics' => trans('sections.transport_clinics'),
        'transactions' => trans('sections.transactions'),
        'join_us' => trans('sections.join_us'),
        'news' => trans('sections.news'),
        'initiatives' => trans('sections.initiatives'),

        'content_management_categories' => trans('sections.content_management_categories'),
        'content_management_services' => trans('sections.content_management_services'),
        'content_management_portfolios' => trans('sections.content_management_portfolios'),
        'content_management_blogs' => trans('sections.content_management_blogs'),
        'content_management_faqs' => trans('sections.content_management_faqs'),
        'content_management_jobs' => trans('sections.content_management_jobs'),
        'content_management_galleries' => trans('sections.content_management_galleries'),
        'content_management_contacts' => trans('sections.content_management_contacts'),
        'content_management_request_quotes' => trans('sections.content_management_request_quotes'),
        'content_management_testimonials' => trans('sections.content_management_testimonials'),
        'content_management_teams' => trans('sections.content_management_teams'),
        'content_management_partners' => trans('sections.content_management_partners'),
        'content_management_before_afters' => trans('sections.content_management_before_afters'),
        'content_management_sliders' => trans('sections.content_management_sliders'),
    ];
    $basic_sections = [
        'about',
        'experience',
        'why_choose_us',
        'counter_success',
        'features',
        'solutions',
        'who_we_are',
        'process',
        'activities',
        'steps'
    ];
    switch ($type) {
        case 'basic':
            return collect($all_sections)->only($basic_sections)->toArray();
        case 'advanced':
            return collect($all_sections)->except($basic_sections)->toArray();
        default:
            return $all_sections;
    }
}

function get_all_sections_status()
{
    $sections_status = collect(get_all_sections())->keys()->mapWithKeys(function ($item) {

        return [$item => (boolean) setting_section("{$item}_section_status")];
    });

    return $sections_status;
}


//get social setting
if (!function_exists('getSocialMedia')) {
    function getSocialMedia($type = 'form')
    {

        $socials = [
            'facebook_url' => ['title' => 'Facebook', 'icon' => 'fab fa-facebook-f', 'class' => 'facebook', 'url' => setting('facebook_url')],
            'twitter_url' => ['title' => 'Twitter', 'icon' => 'fab fa-twitter', 'class' => 'twitter', 'url' => setting('twitter_url')],
            'instagram_url' => ['title' => 'Instagram', 'icon' => 'fab fa-instagram', 'class' => 'instagram', 'url' => setting('instagram_url')],
            'youtube_url' => ['title' => 'Youtube', 'icon' => 'fab fa-youtube', 'class' => 'youtube', 'url' => setting('youtube_url')],
            'snapchat_url' => ['title' => 'Snapchat', 'icon' => 'fab fa-snapchat', 'class' => 'snapchat', 'url' => setting('snapchat_url')],
        ];
        if ($type != 'form')
            $socials = collect($socials)->filter(function ($item, $key) {
                return $item['url'] != null;
            })->map(function ($item, $key) {
                $item['key'] = $key;
                return $item;
            })->values()->toArray();

        return $socials;
    }
}

function getSocialMediaEbook($links = null, $type = 'add')
{


    $socials = [
        'facebook_url' => ['title' => 'Facebook', 'icon' => 'fa fa-facebook-f', 'class' => 'facebook', 'url' => isset($links['facebook_url']) ? $links['facebook_url'] : ''],
        'twitter_url' => ['title' => 'Twitter', 'icon' => 'fa fa-twitter', 'class' => 'twitter', 'url' => isset($links['twitter_url']) ? $links['twitter_url'] : ''],
        'instagram_url' => ['title' => 'Instagram', 'icon' => 'fa fa-instagram', 'class' => 'instagram', 'url' => isset($links['instagram_url']) ? $links['instagram_url'] : ''],
        //            'pinterest_url' => ['title' => 'Pinterest', 'icon' => 'fab fa-pinterest', 'class' => 'pinterest', 'url' => $modal->pinterest_url],
//            'linkedin_url' => ['title' => 'Linkedin', 'icon' => 'fab fa-linkedin', 'class' => 'linkedin', 'url' => $modal->linkedin_url],
//            'vk_url' => ['title' => 'Vk', 'icon' => 'icon-vk', 'fab fa' => 'si-vk', 'url' => $modal->vk_url],
//            'telegram_url' => ['title' => 'Telegram', 'icon' => 'fab fa-telegram', 'class' => 'telegram', 'url' => $modal->telegram_url],
        'youtube_url' => ['title' => 'Youtube', 'icon' => 'fa fa-youtube', 'class' => 'youtube', 'url' => isset($links['youtube_url']) ? $links['youtube_url'] : ''],
        //            'tiktok_url' => ['title' => 'Tiktok', 'icon' => 'fa fa-tiktok', 'class' => 'tiktok', 'url' => isset( $links['tiktok_url'])?$links['tiktok_url']:''],
        'yahoo_url' => ['title' => 'Yahoo', 'icon' => 'fa fa-yahoo', 'class' => 'yahoo', 'url' => isset($links['yahoo_url']) ? $links['yahoo_url'] : ''],
        //            'snapchat_url' => ['title' => 'Snapchat', 'icon' => 'fa fa-snapchat', 'class' => 'snapchat', 'url' =>isset( $links['snapchat_url'])?$links['snapchat_url']:''],
    ];

    if ($type != 'add')
        $socials = collect($socials)->filter(function ($item, $key) {
            return $item['url'] != null;
        });

    return $socials;
}


function get_application_name()
{

    return setting('application_name');
}

function get_application_logo_url()
{

    return setting('logo');
}

function get_application_icon_url()
{

    return setting('icon');
}

function get_all_theme()
{

    return [
        'theme1' => 'Theme 1',
        'theme2' => 'Theme 2',
        'theme3' => 'Theme 3',
        'theme4' => 'Theme 4',
        'theme5' => 'Theme 5',
        'theme6' => 'Theme 6',
        'theme7' => 'Theme 7',
        'theme8' => 'Theme 8',
        'theme9' => 'Theme 9',
        'theme10' => 'Theme 10',
        'theme11' => 'Theme 11',
        'theme12' => 'Theme 12',
        'theme13' => 'Theme 13',
        'theme14' => 'Theme 14',
        'theme15' => 'Theme 15',
    ];
}

function get_nav_bar_types()
{

    return [
        'horizontal_menu' => 'Horizontal Menu',
        'hamburger_menu' => 'Hamburger Menu',
        'mega_menu' => 'Mega Menu',
        'scroll' => 'Scroll ',
        'vertical_sidebar' => 'Vertical Sidebar',
        'hover_activated_dropdown_menu' => 'Hover Activated Dropdown Menu',
        'fixed' => 'Sticky or Fixed Menu',

    ];
}

function get_footer_types()
{

    return [
        'float' => 'Float',
        'fixed' => 'Sticky or Fixed Menu',

    ];
}


if (!function_exists('getPermissionsMap')) {
    function getPermissionsMap()
    {

        $permissions_map = [
            'c' => 'create',
            'r' => 'read',
            'u' => 'update',
            'd' => 'delete',
            'e' => 'export',
            's' => 'status',
        ];

        return $permissions_map;

    }
}

if (!function_exists('getAllMolesWithPermissions')) {
    function getAllMolesWithPermissions()
    {

        $models = [
            'admins' => 'c,r,u,d,e,s',
            'categories' => 'c,r,u,d,e,s',
            'services' => 'c,r,u,d,e,s',
            'blogs' => 'c,r,u,d,e,s',
            'faqs' => 'c,r,u,d,e,s',
            'notify' => 'c,r',
            'languages' => 'c,r,u,d,e,s',
            'jobcategories' => 'c,r,u,d,e,s',
            'jobs' => 'c,r,u,d,e,s',
            'eventcalendars' => 'c,r,u,d,e,s',
            'eventcategories' => 'c,r,u,d,e,s',
            'events' => 'c,r,u,d,e,s',
            'eventbookings' => 'r,d,e,s',
            'courseCategories' => 'c,r,u,d,e,s',
            'courses' => 'c,r,u,d,e,s',
            'coursesBookings' => 'r,d,e,s',
            'productCategories' => 'c,r,u,d,e,s',
            'products' => 'c,r,u,d,e,s',
            'orders' => 'r,u,d,e,s',
            'shippings' => 'c,r,u,d,e,s',
            'coupons' => 'c,r,u,d,e,s',
            'donations' => 'c,r,u,d,e,s',
            'articleCategories' => 'c,r,u,d,e,s',
            'articles' => 'c,r,u,d,e,s',
            'tickets' => 'c,r,u,d,e,s',
            'members' => 'c,r,u,d,e,s',
            'gallerycategories' => 'c,r,u,d,e,s',
            'galleries' => 'c,r,u,d,e,s',
            'portfolios' => 'c,r,u,d,e,s',
            'usefullinks' => 'c,r,u,d,e,s',
            'contacts' => 'c,r,u,d,e,s',
            'pages' => 'c,r,u,d,e,s',
            'testimonials' => 'c,r,u,d,e,s',
            'teams' => 'c,r,u,d,e,s',
            'partners' => 'c,r,u,d,e,s',
            'before_afters' => 'c,r,u,d,e,s',
            'sliders' => 'c,r,u,d,e,s',
            'charities' => 'c,r,u,d,e,s',
            'branches' => 'c,r,u,d,e,s',
            'request_quotes' => 'c,r,u,d,e,s',
            'footers' => 'r,u',
            'settings' => 'r,u',
            'sections' => 'r,u',

            'audio_books' => 'c,r,u,d,e,s',
            'volunteers' => 'c,r,u,d,e,s',
            'complaints' => 'c,r,u,d,e,s',

            'beneficiaries' => 'c,r,u,d,e,s',
            'donors' => 'c,r,u,d,e,s',
            'employees' => 'c,r,u,d,e,s',

            'activities' => 'c,r,u,d,e,s',
            'deals' => 'c,r,u,d,e,s',
            'marketing_campaigns' => 'c,r,u,d,e,s',
            'projects' => 'c,r,u,d,e,s',
            'boards' => 'c,r,u,d,e,s',
            'list_columns' => 'c,r,u,d,e,s',
            'cards' => 'c,r,u,d,e,s',

            'e_books_levels' => 'c,r,u,d,e,s',
            'e_books_semesters' => 'c,r,u,d,e,s',
            'e_books_countries' => 'c,r,u,d,e,s',
            'e_books_cities' => 'c,r,u,d,e,s',
            'e_books_school_classes' => 'c,r,u,d,e,s',
            'e_books_school_privacies' => 'c,r,u,d,e,s',
            'e_books_education_directorates' => 'c,r,u,d,e,s',
            'e_books_books' => 'c,r,u,d,e,s',
            'e_books_units' => 'c,r,u,d,e,s',
            'e_books_lessons' => 'c,r,u,d,e,s',
            'e_books_book_pages' => 'c,r,u,d,e,s',
            'e_books_page_sections' => 'c,r,u,d,e,s',
            'e_books_quizzes' => 'c,r,u,d,e,s',
            'e_books_questions' => 'c,r,u,d,e,s',
            'e_books_answers' => 'c,r,u,d,e,s',
            'e_books_schools' => 'c,r,u,d,e,s',
            'e_books_teachers' => 'c,r,u,d,e,s',
            'e_books_parents' => 'c,r,u,d,e,s',
            'e_books_students' => 'c,r,u,d,e,s',

            'appointments' => 'c,r,u,d,e,s',
            'consultants' => 'c,r,u,d,e,s',

            // Survey System Permissions
            'surveys' => 'c,r,u,d,e,s',
            'survey_responses' => 'r,d,e',

            // Reward Points
            'reward_points' => 'c,r,u,d,e,s',

            // Patients
            'patients' => 'c,r,u,d,e,s',
            'videos' => 'c,r,u,d,e,s',

        ];

        return $models;
    }

    if (!function_exists('getAllLanguages')) {
        function getAllLanguages()
        {
            $languages = \App\Models\Language::active()->get();
            return $languages;
        }
    }
    if (!function_exists('getFlagCode')) {
        function getFlagCode($code)
        {
            if ($code == "ar")
                return 'sa';
            elseif ($code == "en")
                return 'us';

            return $code;

        }
    }

    if (!function_exists('isRtl')) {
        function isRtl()
        {
            $code = LaravelLocalization::getCurrentLocale();

            return $code == "ar";

        }
    }

    if (!function_exists('pullAllDemo')) {
        function pullAllDemo()
        {
            $res = [];
            for ($i = 1; $i <= 15; $i++) {
                shell_exec("cd /home1/laravadauser/demo$i.laravada.com && git pull  origin main --no-ff");
                $domain = "https://demo$i.laravada.com/deploy/Ahmed123";
                $response_api = Http::post($domain);
                $res[$domain] = $response_api->json();
                //                $command='cd /home1/laravadauser/demo2.laravada.com && git pull'
//                exec('cd /home1/laravadauser/demo2.laravada.com && git pull');
            }
            return $res;

        }
    }
    if (!function_exists('getAllBorderType')) {
        function getAllBorderType()
        {
            $border_type = [
                'none' => trans('sections.none'),
                'dotted' => trans('sections.dotted'),
                'dashed' => trans('sections.dashed'),
                'solid' => trans('sections.solid'),
                'double' => trans('sections.double'),
            ];


            return $border_type;

        }
    }
    if (!function_exists('getAllBorderPosition')) {
        function getAllBorderPosition()
        {
            $border_type = [
                'none' => trans('sections.none'),
                'top' => trans('sections.top'),
                'bottom' => trans('sections.bottom'),
                'both' => trans('sections.both'),
            ];


            return $border_type;

        }
    }


}


if (!function_exists('sendFirebaseNotification')) {
    function sendFirebaseNotification($req)
    {
        $url = 'https://fcm.googleapis.com/fcm/send';

        $fields = [
            'to' => $req->device_token,
            'notification' => [
                'body' => $req->text,
                'title' => $req->title,
                'sound' => 'default' /*Default sound*/
            ],
            'data' => [
                'item_type' => $req->type,
                'item_type_id' => $req->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ],
        ];

        if ($req->image_url) {
            $fields['notification']['image'] = $req->image_url;
            $fields['data']['image'] = $req->image_url;
            $fields['android']['notification']['imageUrl'] = $req->image_url;
            $fields['apns'] = [
                'payload' => [
                    'aps' => [
                        'mutable-content' => 1
                    ]
                ],
                'fcm_options' => [
                    'image' => $req->image_url
                ]
            ];
            $fields['webpush'] = [
                'headers' => [
                    'image' => $req->image_url
                ]
            ];
        }

        //$fields = json_encode($arrayToSend);
        $headers = array(
            'Authorization: key=' . env('FCM_SERVER_KEY'),
            'Content-Type: application/json'
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $result = curl_exec($ch);
        curl_close($ch);

        return 1;
    }

}



if (!function_exists('getAllPositionsSection')) {
    function getAllPositionsSection()
    {
        $positions = [
            'hero' => 'Hero Section',
            'top' => 'Top',
            'above_content' => 'Above Content',
            'content_start' => 'Content Start',
            'middle' => 'Middle',
            'below_content' => 'Below Content',
            'bottom' => 'Bottom',
            'sidebar_left' => 'Sidebar Left',
            'sidebar_right' => 'Sidebar Right',
            'footer_top' => 'Footer Top',
            'footer' => 'Footer',
            'footer_bottom' => 'Footer Bottom',
        ];

        return $positions;
    }

}


