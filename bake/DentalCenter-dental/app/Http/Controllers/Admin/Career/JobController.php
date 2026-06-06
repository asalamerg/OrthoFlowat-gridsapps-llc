<?php

namespace App\Http\Controllers\Admin\Career;

use App\DataTables\Admin\JobDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Career\Jobs\CreateJobRequest;
use App\Http\Requests\Admin\Career\Jobs\UpdateJobRequest;
use App\Models\Job;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class JobController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_jobs|create_jobs|update_jobs|delete_jobs', ['only' => ['index']]);
         $this->middleware('permission:create_jobs', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_jobs', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_jobs', ['only' => ['delete']]);
    }


    /**
     * List
     * @param JobDataTable $jobDataTable
     * @return mixed
     */
    public function index(JobDataTable $jobDataTable)
    {

        return $jobDataTable->render('admin.career.jobs.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.career.jobs.create');
    }

    /**
     * Store
     * @param CreateJobRequest $request
     * @return RedirectResponse
     */
    public function store(CreateJobRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $job = Job::create($request_data);
            Alert::success(trans('jobs.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('jobs.plural'), $exception->getMessage());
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
        /** @var Job $job */
        $job = Job::find($id);


        if (empty($job)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('jobs.index'));
        }
        return view('admin.career.jobs.edit', compact('job'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateJobRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateJobRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Job $Job */
            $job = Job::find($id);

            if (empty($job)) {
                session()->flash('error', __('lang.not_found'));

                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $job->fill($request_data);
            $job->save();

            Alert::success(trans('jobs.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('jobs.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Job
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $job = Job::find($id);
            // Delete job
            $job->delete();

            DB::commit();
            Alert::success(trans('jobs.plural'), __('lang.deleted_successfully'));
            return redirect()->route('jobs.index');

        } catch (\Throwable $th) {
            Alert::error(trans('jobs.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
