<?php

namespace App\Http\Controllers\Admin\MainLessons;

use App\DataTables\Admin\MainLessonDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\MainLessons\CreateMainLessonRequest;
use App\Http\Requests\Admin\MainLessons\UpdateMainLessonRequest;
use App\Models\MainLesson;
use App\Models\MainLessonTranslation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class MainLessonController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_main_lessons|create_main_lessons|update_main_lessons|delete_main_lessons', ['only' => ['index']]);
        $this->middleware('permission:create_main_lessons', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_main_lessons', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_main_lessons', ['only' => ['delete']]);
    }


    /**
     * List MainLesson
     * @param MainLessonDataTable $MainLessonDataTable
     * @return mixed
     */
    public function index(MainLessonDataTable $MainLessonDataTable)
    {

        return $MainLessonDataTable->render('admin.main_lessons.index');

    }

    /**
     * Create MainLesson
     *
     */
    public function create()
    {

        return view('admin.main_lessons.create');
    }

    /**
     * Store MainLesson
     * @param CreateMainLessonRequest $request
     * @return RedirectResponse
     */
    public function store(CreateMainLessonRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $main_lesson = MainLesson::create($request_data);

            Alert::success(trans('main_lessons.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('main_lessons.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit MainLesson
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var MainLesson $main_lesson */
        $main_lesson = MainLesson::find($id);


        if (empty($main_lesson)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('main_lessons.index'));
        }
        return view('admin.main_lessons.edit', compact('main_lesson'));
    }

    /**
     * Update MainLesson
     * @param $id
     * @param UpdateMainLessonRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateMainLessonRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var MainLesson $main_lesson */
            $main_lesson = MainLesson::find($id);

            if (empty($main_lesson)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('main_lessons.index'));
            }

            $request_data = $request->except('_token');

            $main_lesson->fill($request_data);
            $main_lesson->save();


            Alert::success(trans('main_lessons.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('main_lessons.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete MainLesson
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $main_lesson = MainLesson::find($id);
            // Delete main_lesson
            $main_lesson->delete();

            DB::commit();
            Alert::success(trans('main_lessons.plural'), __('lang.deleted_successfully'));
            return redirect()->route('main_lessons.index');

        } catch (\Throwable $th) {
            Alert::error(trans('main_lessons.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
