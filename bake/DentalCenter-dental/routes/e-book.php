<?php

use App\Http\Controllers\Admin\EBook\Answers\AnswerController;
use App\Http\Controllers\Admin\EBook\BookPages\BookPageController;
use App\Http\Controllers\Admin\EBook\Books\BookController;
use App\Http\Controllers\Admin\EBook\Cities\CityController;
use App\Http\Controllers\Admin\EBook\Lessons\LessonController;
use App\Http\Controllers\Admin\EBook\Levels\LevelController;
use App\Http\Controllers\Admin\EBook\PageSections\PageSectionController;
use App\Http\Controllers\Admin\EBook\Questions\QuestionController;
use App\Http\Controllers\Admin\EBook\SchoolClasses\SchoolClassController;
use App\Http\Controllers\Admin\EBook\EducationDirectorates\EducationDirectorateController;
use App\Http\Controllers\Admin\EBook\Schools\SchoolController;
use App\Http\Controllers\Admin\EBook\Semesters\SemesterController;
use App\Http\Controllers\Admin\EBook\Countries\CountryController;
use App\Http\Controllers\Admin\EBook\Students\StudentController;
use App\Http\Controllers\Admin\EBook\Units\UnitController;
use App\Http\Controllers\Admin\EBook\Quizzes\QuizController;
use App\Http\Controllers\Admin\EBook\SchoolPrivacies\SchoolPrivacyController;
use App\Http\Controllers\Admin\EBook\Teachers\TeacherController;
use App\Http\Controllers\Admin\EBook\Parents\ParentController;
use App\Http\Controllers\Admin\EBook\QuestionCategories\QuestionCategoryController;
use App\Http\Controllers\Admin\EBook\Skills\SkillController;
use Illuminate\Support\Facades\Route;

Route::prefix('e-books')->name('e-books.')->group(function () {
    Route::resource('question_categories', QuestionCategoryController::class);
    Route::resource('levels', LevelController::class);
    Route::resource('semesters', SemesterController::class);
    Route::resource('countries', CountryController::class);

    Route::get('cities/ajax_get_city/{id}', [CityController::class, 'ajax_get_city'])->name('ajax_get_city');
    Route::resource('cities', CityController::class);

    Route::resource('schools', SchoolController::class);

    Route::get('school_classes/ajax_get_school_classes/{id}', [SchoolClassController::class, 'ajax_get_school_classes'])->name('ajax_get_school_classes');
    Route::resource('school_classes', SchoolClassController::class);

    Route::resource('school_privacies', SchoolPrivacyController::class);
    Route::resource('education_directorates', EducationDirectorateController::class);
    Route::resource('books', BookController::class);
    Route::resource('units', UnitController::class);
    Route::resource('lessons', LessonController::class);
    Route::resource('book_pages', BookPageController::class);
    Route::resource('page_sections', PageSectionController::class);
    Route::resource('quizzes', QuizController::class);
    Route::resource('questions', QuestionController::class);
    Route::resource('answers', AnswerController::class);
    Route::resource('skills', SkillController::class);

    Route::get('teachers/ajax_school_class_form', [TeacherController::class, 'ajax_school_class_form'])->name('teachers.ajax_school_class_form');
    Route::resource('teachers', TeacherController::class);
    Route::resource('parents', ParentController::class);
    Route::resource('students', StudentController::class);



});
