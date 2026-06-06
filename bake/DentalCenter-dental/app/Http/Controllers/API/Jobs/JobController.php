<?php

namespace App\Http\Controllers\API\Jobs;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\ApplyJobRequest;
use App\Http\Resources\JobResource;
use App\Models\ApplyJob;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends AppBaseController
{
    public function getAllJobs()
    {
        try {
            $jobs = Job::with('category')->paginate(10);
            $jobs_resources = JobResource::collection($jobs)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('jobs', $jobs_resources),
                __('lang.api.retrieved', ['model' => __('jobs.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getJobDetails($id)
    {
        try {
            $job = Job::find($id);
            if (empty($job)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('jobs.singular')])
                );
            }
            return $this->sendResponse(
                new JobResource($job),
                __('lang.api.retrieved', ['model' => __('jobs.singular')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function applyJob(ApplyJobRequest $request)
    {
        try {
            $job = Job::find($request->job_id);
            if (empty($job)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('jobs.singular')])
                );
            }
            $request_data = $request->except('_token');
            $request_data['user_id']=$request->user()->id;

            ApplyJob::create($request_data);
            return $this->sendSuccess(__('lang.api.saved', ['model' => __('courses.singular')]));


        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
