<?php

namespace App\Http\Controllers\Admin\Courses;

use App\DataTables\Admin\CourseCategoryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Courses\Categories\CreateCourseCategoryRequest;
use App\Http\Requests\Admin\Courses\Categories\UpdateCourseCategoryRequest;
use App\Models\CourseCategory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_courseCategories|create_courseCategories|update_courseCategories|delete_courseCategories', ['only' => ['index']]);
         $this->middleware('permission:create_courseCategories', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_courseCategories', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_courseCategories', ['only' => ['delete']]);
    }


    /**
     * List
     * @param courseCategoryDataTable $courseCategoryDataTable
     * @return mixed
     */
    public function index(CourseCategoryDataTable $courseCategoryDataTable)
    {

        return $courseCategoryDataTable->render('admin.courses.categories.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.courses.categories.create');
    }

    /**
     * Store
     * @param CreatecourseCategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateCourseCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $courseCategory = CourseCategory::create($request_data);
            Alert::success(trans('courseCategories.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('courseCategories.plural'), $exception->getMessage());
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
        /** @var courseCategory $courseCategory */
        $courseCategory = CourseCategory::find($id);


        if (empty($courseCategory)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('courseCategories.index'));
        }
        return view('admin.courses.categories.edit', compact('courseCategory'));
    }

    /**
     * Update
     * @param $id
     * @param UpdatecourseCategoryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateCourseCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var courseCategory $courseCategory */
            $courseCategory = CourseCategory::find($id);

            if (empty($courseCategory)) {
                session()->flash('error', __('lang.not_found'));

                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $courseCategory->fill($request_data);
            $courseCategory->save();

            Alert::success(trans('courseCategories.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('courseCategories.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete courseCategory
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $courseCategory = CourseCategory::find($id);
            // Delete courseCategory
            $courseCategory->delete();

            DB::commit();
            Alert::success(trans('courseCategories.plural'), __('lang.deleted_successfully'));
            return redirect()->route('courseCategories.index');

        } catch (\Throwable $th) {
            Alert::error(trans('courseCategories.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
