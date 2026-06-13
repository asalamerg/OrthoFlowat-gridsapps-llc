<?php

namespace App\Http\Controllers\Admin\Patients;

use App\DataTables\Admin\PatientDataTable;
use App\DataTables\Admin\RewardTransactionDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Patients\CreatePatientRequest;
use App\Http\Requests\Admin\Patients\UpdatePatientRequest;
use App\Models\Patient;
use App\Models\RewardPoint;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_patients|create_patients|update_patients|delete_patients', ['only' => ['index']]);
        $this->middleware('permission:create_patients', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_patients', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_patients', ['only' => ['destroy']]);
    }

    /**
     * List Patients
     *
     * @param PatientDataTable $patientDataTable
     * @return mixed
     */
    public function index(PatientDataTable $patientDataTable)
    {
        return $patientDataTable->render('admin.patients.index');
    }

    /**
     * Create Patient
     */
    public function create()
    {
        return view('admin.patients.create');
    }

    /**
     * Store Patient
     *
     * @param CreatePatientRequest $request
     * @return RedirectResponse
     */
    public function store(CreatePatientRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');

            if (!empty($request_data['password'])) {
                $request_data['password'] = Hash::make($request_data['password']);
            }

            Patient::create($request_data);
            Alert::success(trans('patients.plural'), __('lang.added_successfully'));
            DB::commit();
            return redirect()->route('patients.index');
        } catch (\Exception $exception) {
            DB::rollBack();
            Alert::error(trans('patients.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Edit Patient
     *
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        $patient = Patient::find($id);

        if (empty($patient)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('patients.index'));
        }
        return view('admin.patients.edit', compact('patient'));
    }

    /**
     * Update Patient
     *
     * @param $id
     * @param UpdatePatientRequest $request
     * @return RedirectResponse
     */
    public function update($id, UpdatePatientRequest $request)
    {
        try {
            DB::beginTransaction();
            $patient = Patient::find($id);

            if (empty($patient)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            if (!empty($request_data['password'])) {
                $request_data['password'] = Hash::make($request_data['password']);
            } else {
                unset($request_data['password']);
            }

            $patient->fill($request_data);
            $patient->save();

            Alert::success(trans('patients.plural'), __('lang.updated_successfully'));
            DB::commit();
            return redirect()->route('patients.index');
        } catch (\Exception $exception) {
            Alert::error(trans('patients.plural'), $exception->getMessage());
            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Patient
     *
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $patient = Patient::find($id);

            if (empty($patient)) {
                Alert::error(trans('patients.plural'), __('lang.not_found'));
                return redirect()->back();
            }

            $patient->delete();

            DB::commit();
            Alert::success(trans('patients.plural'), __('lang.deleted_successfully'));
            return redirect()->route('patients.index');

        } catch (\Throwable $th) {
            Alert::error(trans('patients.plural'), $th->getMessage());
            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Show Patient Points History
     *
     * @param $id
     * @param RewardTransactionDataTable $dataTable
     * @return mixed
     */
    public function showPoints($id, RewardTransactionDataTable $dataTable)
    {
        $patient = Patient::find($id);

        if (empty($patient)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('patients.index'));
        }

        $rewardPoints = RewardPoint::active()->get();

        return $dataTable->forPatient($id)->render('admin.patients.points', compact('patient', 'rewardPoints'));
    }

    /**
     * Award Points to Patient
     *
     * @param $id
     * @return RedirectResponse
     */
    public function awardPoints($id)
    {
        try {
            DB::beginTransaction();

            $patient = Patient::find($id);
            if (empty($patient)) {
                Alert::error(trans('patients.plural'), __('lang.not_found'));
                return redirect()->back();
            }

            $points = abs(request('points'));
            $rewardPointId = request('reward_point_id');
            $notes = request('notes');

            $patient->awardPoints($points, $rewardPointId, $notes);

            Alert::success(trans('patients.plural'), __('reward_points.points_awarded'));
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            DB::rollBack();
            Alert::error(trans('patients.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Deduct Points from Patient
     *
     * @param $id
     * @return RedirectResponse
     */
    public function deductPoints($id)
    {
        try {
            DB::beginTransaction();

            $patient = Patient::find($id);
            if (empty($patient)) {
                Alert::error(trans('patients.plural'), __('lang.not_found'));
                return redirect()->back();
            }

            $points = abs(request('points'));
            $notes = request('notes');

            $patient->deductPoints($points, $notes);

            Alert::success(trans('patients.plural'), __('reward_points.points_deducted'));
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            DB::rollBack();
            Alert::error(trans('patients.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Activate a pending patient
     *
     * @param $id
     * @return RedirectResponse
     */
    public function activatePatient($id)
    {
        try {
            $patient = Patient::find($id);
            if (empty($patient)) {
                Alert::error(trans('patients.plural'), __('lang.not_found'));
                return redirect()->back();
            }

            if ($patient->isActive()) {
                Alert::info(trans('patients.plural'), __('lang.already_activated'));
                return redirect()->back();
            }

            $patient->activate();
            Alert::success(trans('patients.plural'), __('lang.activated_successfully'));
            return redirect()->back();
        } catch (\Exception $exception) {
            Alert::error(trans('patients.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Reject a pending patient
     *
     * @param $id
     * @return RedirectResponse
     */
    public function rejectPatient($id)
    {
        try {
            $patient = Patient::find($id);
            if (empty($patient)) {
                Alert::error(trans('patients.plural'), __('lang.not_found'));
                return redirect()->back();
            }

            $patient->update([
                'status'                     => 'rejected',
                'activation_token'           => null,
                'activation_token_expires_at' => null,
            ]);

            Alert::success(trans('patients.plural'), __('lang.rejected_successfully'));
            return redirect()->back();
        } catch (\Exception $exception) {
            Alert::error(trans('patients.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }
}
