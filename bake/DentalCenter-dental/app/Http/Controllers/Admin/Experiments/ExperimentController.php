<?php

namespace App\Http\Controllers\Admin\Experiments;

use App\DataTables\Admin\ExperimentDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Experiments\CreateExperimentRequest;
use App\Http\Requests\Admin\Experiments\UpdateExperimentRequest;
use App\Models\Experiment;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ExperimentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_experiments|create_experiments|update_experiments|delete_experiments', ['only' => ['index']]);
        $this->middleware('permission:create_experiments', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_experiments', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_experiments', ['only' => ['delete']]);
    }


    /**
     * List Experiment
     * @param ExperimentDataTable $experimentDataTable
     * @return mixed
     */
    public function index(ExperimentDataTable $experimentDataTable)
    {

        return $experimentDataTable->render('admin.experiments.index');

    }

    /**
     * Create Experiment
     *
     */
    public function create()
    {

        return view('admin.experiments.create');
    }

    /**
     * Store Experiment
     * @param CreateExperimentRequest $request
     * @return RedirectResponse
     */
    public function store(CreateExperimentRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $experiment = Experiment::create($request_data);

            Alert::success(trans('experiments.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('experiments.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit Experiment
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Experiment $experiment */
        $experiment = Experiment::find($id);


        if (empty($experiment)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('experiments.index'));
        }
        return view('admin.experiments.edit', compact('experiment'));
    }

    /**
     * Update Experiment
     * @param $id
     * @param UpdateExperimentRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateExperimentRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Experiment $experiment */
            $experiment = Experiment::find($id);

            if (empty($experiment)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('experiments.index'));
            }

            $request_data = $request->except('_token');

            $experiment->fill($request_data);
            $experiment->save();


            Alert::success(trans('experiments.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('experiments.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Experiment
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $experiment = Experiment::find($id);
            // Delete experiment
            $experiment->delete();

            DB::commit();
            Alert::success(trans('experiments.plural'), __('lang.deleted_successfully'));
            return redirect()->route('experiments.index');

        } catch (\Throwable $th) {
            Alert::error(trans('experiments.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
