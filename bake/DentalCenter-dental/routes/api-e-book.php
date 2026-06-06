<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\SearchController;
use App\Http\Controllers\API\EBook\BookAPIController;
use App\Http\Controllers\API\EBook\CityAPIController;
use App\Http\Controllers\API\EBook\PageAPIController;
use App\Http\Controllers\API\EBook\QuizAPIController;
use App\Http\Controllers\API\EBook\UnitAPIController;
use App\Http\Controllers\API\EBook\PlansAPIController;
use App\Http\Controllers\API\EBook\AnswerAPIController;
use App\Http\Controllers\API\EBook\LessonAPIController;
use App\Http\Controllers\API\EBook\QuestionCategoryAPIController;
use App\Http\Controllers\API\EBook\CountryAPIController;
use App\Http\Controllers\API\EBook\QuestionAPIController;
use App\Http\Controllers\API\EBook\PageSectionAPIController;
use App\Http\Controllers\API\EBook\Student\NoteAPIController;
use App\Http\Controllers\API\EBook\Student\HighlightAPIController;
use App\Http\Controllers\API\EBook\Student\BookReportsAPIController;
use App\Http\Controllers\API\EBook\Student\QuizAttemptsAPIController;
use App\Http\Controllers\API\EBook\Teacher\AttemptAnswerAPIController;
use App\Http\Controllers\API\EBook\LearningEnglish\MessageAPIController;
use App\Http\Controllers\API\EBook\LearningEnglish\PodCastAPIController;
use App\Http\Controllers\API\EBook\LearningEnglish\CategoryAPIController;
use App\Http\Controllers\API\EBook\Student\Auth\AuthStudentAPIController;
use App\Http\Controllers\API\EBook\Teacher\Auth\AuthTeacherAPIController;
use App\Http\Controllers\API\EBook\Teacher\HighlightTeacherAPIController;
use App\Http\Controllers\API\EBook\LearningEnglish\AudioBookAPIController;
use App\Http\Controllers\API\EBook\LearningEnglish\ConversationAPIController;
use App\Http\Controllers\API\EBook\LearningEnglish\SpeekLanguageAPIController;
use App\Http\Controllers\API\EBook\Teacher\QuizAPIController as TeacherQuizAPIController;
use App\Http\Controllers\API\EBook\Teacher\QuestionAPIController as TeacherQuestionAPIController;



Route::prefix('e-books')->group(function () {
    //start countries
    Route::apiResource('countries', CountryAPIController::class)->only(['index', 'show']);
    //end countries

    //start cities
    Route::apiResource('cities', CityAPIController::class)->only(['index', 'show']);
    //end cities

    //start plans
    Route::apiResource('plans', PlansAPIController::class)
        ->only(['index', 'show'])
        ->names([
            'index' => 'api.plans.index',
            'show' => 'api.plans.show',
        ]);
    ;
    //end plans

    #### Start Module Book ####
    Route::prefix('books')->group(function () {
        Route::get('/', [BookAPIController::class, 'index']);
        Route::get('/{id}', [BookAPIController::class, 'show']);
        Route::get('/all_pages/{id}', [BookAPIController::class, 'all_pages']);
        Route::get('/all_pages_by_page_index/{id}', [BookAPIController::class, 'all_pages_by_page_index']);
        Route::get('/all_lessons_by_book/{id}', [BookAPIController::class, 'all_lessons_by_book']);
        Route::get('/all_pages_by_lesson/{id}', [BookAPIController::class, 'all_pages_by_lesson']);
        Route::get('/get_book_index/{id}', [BookAPIController::class, 'get_book_index']);
        Route::get('/get_book_reference/{id}', [BookAPIController::class, 'get_book_reference']);
        Route::get('/get_book_by_student/{student_id}', [BookAPIController::class, 'get_book_by_student']);
    });

    Route::prefix('units')->group(function () {
        Route::get('/', [UnitAPIController::class, 'index']);
        Route::get('/{id}', [UnitAPIController::class, 'show']);
    });

    Route::prefix('lessons')->group(function () {
        Route::get('/', [LessonAPIController::class, 'index']);
        Route::get('/{id}', [LessonAPIController::class, 'show']);
    });
    Route::prefix('pages')->group(function () {
        Route::get('/', [PageAPIController::class, 'index']);
        Route::get('/{id}', [PageAPIController::class, 'show']);
    });

    Route::prefix('page_sections')->group(function () {
        Route::get('/', [PageSectionAPIController::class, 'index']);
        Route::get('/{id}', [PageSectionAPIController::class, 'show']);
    });
    #### End Module Book ####


    //start  quizzes
    Route::prefix('quizzes')->group(function () {
        Route::get('/', [QuizAPIController::class, 'index']);
        Route::get('/{id}', [QuizAPIController::class, 'show']);
    });
    //start end quizzes

    //start  questions
    Route::prefix('questions')->group(function () {
        Route::get('/', [QuestionAPIController::class, 'index']);
        Route::get('/{id}', [QuestionAPIController::class, 'show']);
    });
    //start end questions

    //start question categories
    Route::get('question-categories', [QuestionCategoryAPIController::class, 'index']);
    //end question categories

    //start  answers
    Route::prefix('answers')->group(function () {
        Route::get('/', [AnswerAPIController::class, 'index']);
        Route::get('/{id}', [AnswerAPIController::class, 'show']);
    });
    //start end answers


    ///start students
    Route::group(['prefix' => 'students'], function () {
        Route::group(['prefix' => 'auth'], function () {
            Route::post('login', [AuthStudentAPIController::class, 'login']);
            Route::post('register', [AuthStudentAPIController::class, 'register']);
            Route::post('logout', [AuthStudentAPIController::class, 'logout']);
            Route::post('social-login', [AuthStudentAPIController::class, 'socialLogin']);

            Route::post('password/request-code', [AuthStudentAPIController::class, 'requestResetCode']);

            Route::post('password/verify-code', [AuthStudentAPIController::class, 'verifyResetCode']);

            Route::post('password/reset', [AuthStudentAPIController::class, 'resetPasswordWithCode']);
        });


        Route::get('book_reports', [BookReportsAPIController::class, 'index']);
        Route::post('book_reports', [BookReportsAPIController::class, 'store']);
        Route::apiResource('notes', NoteAPIController::class);
        Route::apiResource('highlights', HighlightAPIController::class);

        Route::group(['prefix' => 'quiz'], function () {
            Route::get('/quizzes', [QuizAttemptsAPIController::class, 'quizzes']);
            Route::get('/quiz_attempts/{quiz_id}', [QuizAttemptsAPIController::class, 'quiz_attempts']);
            Route::get('/attempt_answers/{quiz_attempt_id}', [QuizAttemptsAPIController::class, 'attempt_answers']);
            Route::get('/attempt_answers_by_question', [QuizAttemptsAPIController::class, 'attemptAnswerByQuestion']);

            Route::post('start', [QuizAttemptsAPIController::class, 'start_quiz']);
            Route::post('answer_question', [QuizAttemptsAPIController::class, 'answer_question']);
            Route::post('answer_questions', [QuizAttemptsAPIController::class, 'answer_questions']);
        });

        Route::post('change-password', [AuthStudentAPIController::class, 'changePassword']);

        Route::get('profile', [AuthStudentAPIController::class, 'getProfile']);
        Route::get('my-subscription', [AuthStudentAPIController::class, 'getMySubscription']);
        Route::post('pay-subscription', [AuthStudentAPIController::class, 'paySubscription']);
        Route::post('subscribe', [AuthStudentAPIController::class, 'subscribe']);
        Route::post('profile', [AuthStudentAPIController::class, 'updateProfile']);
        Route::get('/my-courses', [AuthStudentAPIController::class, 'enrollLessons'])->middleware('auth:api-student');
        Route::post('delete', [AuthStudentAPIController::class, 'destroy'])->middleware('auth:api-student');
    });
    ///end students

    ///start teachers
    Route::group(['prefix' => 'teachers'], function () {
        Route::group(['prefix' => 'auth'], function () {
            Route::post('login', [AuthTeacherAPIController::class, 'login']);
            Route::post('logout', [AuthTeacherAPIController::class, 'logout']);
        });

        Route::post('assignments', [TeacherQuizAPIController::class, 'assignments_store']);
        Route::apiResource('highlights', HighlightTeacherAPIController::class);

        Route::apiResource('quizzes', TeacherQuizAPIController::class);

        Route::apiResource('questions', TeacherQuestionAPIController::class);
        Route::apiResource('attempt-answers', AttemptAnswerAPIController::class)->only(['update', 'index']);
    });
    ///end teachers
    ///
    ///
});

Route::prefix('learning-english')->name('learing-english.')->group(function () {
    Route::get('search', [SearchController::class, 'index']);
    Route::get('categories/fetch-top-categories/lessons', [CategoryAPIController::class, 'topCategoriesLessons']);
    Route::apiResource('categories', CategoryAPIController::class)->only(['index', 'show']);
    Route::apiResource('lessons-contents', SpeekLanguageAPIController::class)->only(['index', 'show']);
    Route::apiResource('audio_books', AudioBookAPIController::class)->only(['index', 'show']);
    Route::apiResource('podcasts', PodCastAPIController::class)->only(['index', 'show']);
    Route::post('/enroll-lesson/{id}', [SpeekLanguageAPIController::class, 'enrollLesson'])->middleware('auth:api-student');
    Route::get('/popular-lessons', [SpeekLanguageAPIController::class, 'getPopularLessons']);

    Route::post('favorites/{model}/{id}', [SpeekLanguageAPIController::class, 'makeFavorite'])->middleware('auth:api-student');
    Route::get('favorites/{model}', [SpeekLanguageAPIController::class, 'getFavorites'])->middleware('auth:api-student');


    Route::post('/enroll-audiobook/{id}', [AudioBookAPIController::class, 'enrollAudiobook'])->middleware('auth:api-student');
    Route::post('/enroll-podcast/{id}', [PodCastAPIController::class, 'enrollPodcast'])->middleware('auth:api-student');

    Route::post('/conversations/start', [ConversationAPIController::class, 'start'])->middleware('auth:api-student');
    Route::get('/conversations/{id}', [ConversationAPIController::class, 'show'])->middleware('auth:api-student');
    Route::post('/conversations/{id}/messages', [MessageAPIController::class, 'store'])->middleware('auth:api-student');
    // Route::post('/conversations/{id}/messages/stream', [MessageStreamController::class, 'stream']);
});
