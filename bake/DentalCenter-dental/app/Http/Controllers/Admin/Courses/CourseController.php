<?php

namespace App\Http\Controllers\Admin\Courses;

use App\DataTables\Admin\CourseDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Courses\CreateCourseRequest;
use App\Http\Requests\Admin\Courses\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_courses|create_courses|update_courses|delete_courses', ['only' => ['index']]);
         $this->middleware('permission:create_courses', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_courses', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_courses', ['only' => ['delete']]);
    }


    /**
     * List
     * @param CourseDataTable $courseDataTable
     * @return mixed
     */
    public function index(CourseDataTable $courseDataTable)
    {

        return $courseDataTable->render('admin.courses.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.courses.create');
    }

    /**
     * Store
     * @param CreateCourseRequest $request
     * @return RedirectResponse
     */
    public function store(CreateCourseRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $course = Course::create($request_data);
            Alert::success(trans('courses.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('courses.plural'), $exception->getMessage());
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
        /** @var Course $Course */
        $course = Course::find($id);


        if (empty($course)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('courses.index'));
        }
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateCourseRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateCourseRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Course $Course */
            $course = Course::find($id);

            if (empty($course)) {
                session()->flash('error', __('lang.not_found'));

                return redirect()->back();

            }

            $request_data = $request->except('_token');

            $course->fill($request_data);
            $course->save();

            Alert::success(trans('courses.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('courses.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Course
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $course = Course::find($id);
            // Delete course
            $course->delete();

            DB::commit();
            Alert::success(trans('courses.plural'), __('lang.deleted_successfully'));
            return redirect()->route('courses.index');

        } catch (\Throwable $th) {
            Alert::error(trans('courses.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
