<?php

namespace App\Http\Controllers\Admin\Career;

use App\DataTables\Admin\JobCategoryDataTable;
use App\Http\Controllers\Controller;


use App\Http\Requests\Admin\Career\JobCategory\CreateJobCategoryRequest;
use App\Http\Requests\Admin\Career\JobCategory\UpdateJobCategoryRequest;
use App\Models\JobCategory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class JobCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_jobcategories|create_jobcategories|update_jobcategories|delete_jobcategories', ['only' => ['index']]);
         $this->middleware('permission:create_jobcategories', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_jobcategories', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_jobcategories', ['only' => ['delete']]);
    }


    /**
     * List
     * @param JobCategoryDataTable $jobcategoryDataTable
     * @return mixed
     */
    public function index(JobCategoryDataTable $jobcategoryDataTable)
    {

        return $jobcategoryDataTable->render('admin.career.categories.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.career.categories.create');
    }

    /**
     * Store
     * @param CreateJobCategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateJobCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $jobcategory = JobCategory::create($request_data);
            Alert::success(trans('jobcategories.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('jobcategories.plural'), $exception->getMessage());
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
        /** @var JobCategory $jobcategory */
        $jobcategory = JobCategory::find($id);


        if (empty($jobcategory)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('jobcategories.index'));
        }
        return view('admin.career.categories.edit', compact('jobcategory'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateJobCategoryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateJobCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var JobCategory $jobcategory */
            $jobcategory = JobCategory::find($id);

            if (empty($jobcategory)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $jobcategory->fill($request_data);
            $jobcategory->save();

            Alert::success(trans('jobcategories.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('jobcategories.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete jobcategory
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $jobcategory = JobCategory::find($id);
            // Delete jobcategory
            $jobcategory->delete();

            DB::commit();
            Alert::success(trans('jobcategories.plural'), __('lang.deleted_successfully'));
            return redirect()->route('jobcategories.index');

        } catch (\Throwable $th) {
            Alert::error(trans('jobcategories.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
