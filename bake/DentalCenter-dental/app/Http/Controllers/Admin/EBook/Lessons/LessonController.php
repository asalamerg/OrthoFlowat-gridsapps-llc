<?php

namespace App\Http\Controllers\Admin\EBook\Lessons;

use App\DataTables\Admin\EBook\LessonDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Lessons\CreateLessonRequest;
use App\Http\Requests\Admin\EBook\Lessons\UpdateLessonRequest;
use App\Models\EBook\Lesson;
use App\Models\EBook\Unit;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class LessonController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_lessons|create_e_books_lessons|update_e_books_lessons|delete_e_books_lessons', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_lessons', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_lessons', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_lessons', ['only' => ['delete']]);
        if (!(\request('unit_id') && Unit::find(\request('unit_id'))))
            abort(404);
    }


    /**
     * List
     * @param LessonDataTable $lessonDataTable
     * @return mixed
     */
    public function index(LessonDataTable $lessonDataTable)
    {
        $unit_id=\request('unit_id');
        $unit = \App\Models\Ebook\Unit::find($unit_id);
        return $lessonDataTable->render('admin.e-books.lessons.index',compact('unit'));

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.lessons.create');
    }

    /**
     * Store
     * @param CreateLessonRequest $request
     * @return RedirectResponse
     */
    public function store(CreateLessonRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token', 'tags']);

            // Store Data
            $lesson = Lesson::create($request_data);

            Alert::success(trans('EBook/lessons.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/lessons.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Lesson $lesson */
        $lesson = Lesson::where('unit_id', request('unit_id'))->find($id);


        if (empty($lesson)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.lessons.index',['unit_id' => \request('unit_id')]));
        }
        return view('admin.e-books.lessons.edit', compact('lesson'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateLessonRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateLessonRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Lesson $lesson */
            $lesson = Lesson::find($id);

            if (empty($lesson)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.lessons.index',['unit_id' => \request('unit_id')]));
            }

            $request_data = $request->except('_token');

            $lesson->fill($request_data);
            $lesson->save();


            Alert::success(trans('EBook/lessons.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/lessons.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Lesson
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $lesson = Lesson::find($id);
            // Delete lesson
            $lesson->delete();

            DB::commit();
            Alert::success(trans('EBook/lessons.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.lessons.index',['unit_id' => \request('unit_id')]);

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/lessons.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
