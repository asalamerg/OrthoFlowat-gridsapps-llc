<?php

namespace App\Http\Controllers\Admin\Plans;

use App\DataTables\Admin\PlanDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Plans\CreatePlanRequest;
use App\Http\Requests\Admin\Plans\UpdatePlanRequest;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Rinvex\Subscriptions\Models\Plan;


class PlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_plans|create_plans|update_plans|delete_plans', ['only' => ['index']]);
        $this->middleware('permission:create_plans', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_plans', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_plans', ['only' => ['delete']]);
    }


    /**
     * List Plan
     * @param PlanDataTable $planDataTable
     * @return mixed
     */
    public function index(PlanDataTable $planDataTable)
    {

        return $planDataTable->render('admin.plans.index');

    }

    /**
     * Create Plan
     *
     */
    public function create()
    {

        return view('admin.plans.create');
    }

    /**
     * Store Plan
     * @param CreatePlanRequest $request
     * @return RedirectResponse
     */
    public function store(CreatePlanRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = array_merge($request->validated(), [
                'description' => $request->short_description,
                'is_active' => $request->is_active,
                'currency' => 'USD',
                'signup_fee' => 0,
            ]);

            // Store Data
            $plan = Plan::create($request_data);

            Alert::success(trans('plans.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('plans.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit Plan
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Plan $plan */
        $plan = Plan::find($id);


        if (empty($plan)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('plans.index'));
        }
        return view('admin.plans.edit', compact('plan'));
    }

    /**
     * Update Plan
     * @param $id
     * @param UpdatePlanRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdatePlanRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Plan $plan */
            $plan = Plan::find($id);

            if (empty($plan)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('plans.index'));
            }

            $request_data = array_merge($request->validated(), [
                'is_active' => $request->is_active,
                'description' => $request->short_description,
                'currency' => 'USD',
                'signup_fee' => 0,
            ]);

            $plan->fill($request_data);
            $plan->save();


            Alert::success(trans('plans.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('plans.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Plan
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $plan = Plan::find($id);
            // Delete plan
            $plan->delete();

            DB::commit();
            Alert::success(trans('plans.plural'), __('lang.deleted_successfully'));
            return redirect()->route('plans.index');

        } catch (\Throwable $th) {
            Alert::error(trans('plans.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
