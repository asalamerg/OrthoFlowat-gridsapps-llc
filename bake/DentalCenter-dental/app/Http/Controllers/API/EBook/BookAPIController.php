<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\BookResource;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\PageResource;
use App\Models\EBook\Book;
use App\Models\EBook\Lesson;
use App\Models\EBook\PageSection;
use App\Models\EBook\BookPage as Page;
use App\Models\EBook\Student;
use Illuminate\Http\Request;


class BookAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $books = Book::Active()->with(['level', 'school_class', 'semester'])
                ->when($request->level_id, function ($q) use ($request) {
                    return $q->where('level_id', $request->level_id);
                })
                ->when($request->semester_id, function ($q) use ($request) {
                    return $q->where('semester_id', $request->semester_id);
                })
                ->orderby('id', 'asc')->paginate(env('BACKEND_PAGINATION'));
            $books_resources = BookResource::collection($books)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('books', $books_resources),
                __('lang.api.retrieved', ['model' => __('books.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            /** @var  Book $book */
            $book = Book::with(['level', 'school_class', 'semester', 'ads'])->find($id);

            if (empty($book)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('books.singular')])
                );
            }
            return $this->sendResponse(
                new BookResource($book),
                __('lang.api.retrieved', ['model' => __('books.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function all_pages($id)
    {
        $book = Book::with(['level', 'school_class', 'semester',
            'units' => function ($q) {
                $q->orderby('sort', 'asc');
            },
            'units.lessons' => function ($q) {
                $q->orderby('sort', 'asc');
            },
            'units.lessons.pages' => function ($q) {
                $q->orderby('page_index', 'asc');
            },
            'units.lessons.pages.page_sections' => function ($q) {
                $q->orderby('sort', 'asc');
            },
        ])->find($id);

        if (!$book)
            return $this->sendError(trans('backend.api.not_found'));

        $book_resources = new BookResource($book);

        return $this->sendResponse($book_resources, __('backend.api.retrieved'));
    }

    public function all_pages_by_page_index($id)
    {
        $book = Book::with('units.lessons')->find($id);

        if (!$book)
            return $this->sendError(trans('backend.api.not_found'));
        $lessons_ids = collect($book->units->pluck('lessons'))->collapse()->values()->pluck('id')->toArray();


        $pages = Page::with(['lesson.unit.book.level', 'lesson.unit.book.school_class', 'lesson.unit.book.semester', 'page_sections' => function ($q) {
            $q->orderby('sort', 'asc');
        }])
            ->whereIn('lesson_id', $lessons_ids)
            ->orderby('page_index', 'asc')
            ->get();
        $pages_resources = PageResource::collection($pages);


        return $this->sendResponse($pages_resources, trans('backend.api.retrieved'));


    }

    public function all_pages_by_lesson($id)
    {

        $lesson = Lesson::with(['unit.book.level', 'unit.book.school_class', 'unit.book.semester'])->find($id);

        if (!$lesson)
            return $this->sendError(trans('backend.api.not_found'));

//        $lessons_ids = collect($book->units->pluck('lessons'))->collapse()->values()->pluck('id')->toArray();


        $pages = Page::with(['lesson.unit.book.level', 'lesson.unit.book.school_class', 'lesson.unit.book.semester','page_sections.book_page','page_sections.quiz.questions:id,parent_id,quiz_id,question_type,question_img,question_video_link,question_audio','page_sections.quiz.questions.children:id,parent_id,quiz_id,question_type,question_img,question_video_link,question_audio', 'page_sections' => function ($q) {
            $q->orderby('sort', 'asc');
        }])
            ->where('lesson_id', $id)
            ->orderby('page_index', 'asc')
            ->get();

        //start next and prev
        $book = Book::with('units.lessons')->find($lesson->unit->book->id);
        $lessons_ids = collect($book->units->pluck('lessons'))->collapse()->values()->pluck('id')->toArray();
        $list_lessons = Lesson::with(['unit.book.level', 'unit.book.school_class', 'unit.book.semester'])->find($lessons_ids);
        $prev_lesson=null;
        $next_lesson=null;

        foreach ($list_lessons as $index=>$list_lesson){
            if($lesson->id==$list_lesson->id){
//                dd($lesson->id,$list_lesson,$lessons_ids,$index,collect($list_lessons)->get(--$index) );
                $prev_lesson =collect($list_lessons)->get($index-1) ;
                $next_lesson =collect($list_lessons)->get($index+1) ;
                break;
            }

        }
        //end next and prev

        $page_sections = collect($pages)->pluck('page_sections')->collapse();
        $page_sections_content = $page_sections->where('type', '!=', 'quiz')->values()->groupBy('book_page.id')->values()->toArray();
        $page_sections_quizzes = $page_sections->where('type', 'quiz')->values()->pluck('quiz')->pluck('questions')->collapse()->whereNull('parent_id')->values()->toArray();
//        $pages_resources = PageResource::collection($pages);
        $data = [
           // 'content' => $page_sections_content,
            'pages'=>$pages,
            'quizzes' => $page_sections_quizzes,
            'prev_lesson' => $prev_lesson,
            'current_lesson' => $lesson,
            'next_lesson' => $next_lesson,
            'book' => $book,
        ];

        return $this->sendResponse($data, trans('backend.api.retrieved'));


    }

    public function all_lessons_by_book($id)
    {
        $book = Book::with('units.lessons')->find($id);

        if (!$book)
            return $this->sendError(trans('backend.api.not_found'));
        $lessons_ids = collect($book->units->pluck('lessons'))->collapse()->values()->pluck('id')->toArray();

        $lessons = Lesson::with(['unit.book.level', 'unit.book.school_class', 'unit.book.semester'])
            ->whereIn('id', $lessons_ids)
            ->orderby('sort', 'asc')
            ->paginate(env('BACKEND_PAGINATION'));
        $lessons_resources = LessonResource::collection($lessons)->response()->getData(true);

//        $pages = Page::with(['lesson.unit.book.level', 'lesson.unit.book.school_class', 'lesson.unit.book.semester', 'page_sections' => function ($q) {
//            $q->orderby('sort', 'asc');
//        }])
//            ->whereIn('lesson_id', $lessons_ids)
//            ->orderby('page_index', 'asc')
//            ->get();
//        $pages_resources = PageResource::collection($pages);


        return $this->sendResponse($lessons_resources, trans('backend.api.retrieved'));


    }

    public function get_book_index($id)
    {
        $book = Book::with('units.lessons')->find($id);

        if (!$book)
            return $this->sendError(trans('backend.api.not_found'));
        $lessons_ids = collect($book->units->pluck('lessons'))->collapse()->values()->pluck('id')->toArray();


        $pages_index = Page::
        whereIn('lesson_id', $lessons_ids)
            ->orderby('page_index', 'asc')
//            ->pluck('title','id')
            ->get();


        return $this->sendResponse($pages_index, trans('backend.api.retrieved'));


    }

    public function get_book_reference($id)
    {
        $book = Book::with('units.lessons')->find($id);

        if (!$book)
            return $this->sendError(trans('backend.api.not_found'));
        $lessons_ids = collect($book->units->pluck('lessons'))->collapse()->values()->pluck('id')->toArray();


        $pages_ids = Page::whereIn('lesson_id', $lessons_ids)
            ->orderby('page_index', 'asc')
//            ->pluck('title','id')
            ->pluck('id')
            ->toArray();
        $PageSections = PageSection::with('page')
            ->whereIn('book_page_id', $pages_ids)
            ->orderby('book_page_id', 'asc')
//            ->pluck('title','id')
            ->get();


        return $this->sendResponse($PageSections, trans('backend.api.retrieved'));


    }

    public function get_book_by_student($student_id)
    {
        $student = Student::with(['country', 'city', 'semester', 'school_class', 'level'])->find($student_id);

        if (!$student)
            return $this->sendError(trans('backend.api.not_found'));

        $books = Book::with(['level', 'school_class', 'semester'])
            ->when($student->level_id, function ($q) use ($student) {
                return $q->where('level_id', $student->level_id);
            })
            ->when($student->semester_id, function ($q) use ($student) {
                return $q->where('semester_id', $student->semester_id);
            })
            ->orderby('id', 'asc')->paginate(env('BACKEND_PAGINATION'));

        $books_resources = BookResource::collection($books)->response()->getData(true);

        return $this->sendResponse(
            $this->formatDataAPI('books', $books_resources),
            __('lang.api.retrieved', ['model' => __('books.plural')])
        );


    }


}
