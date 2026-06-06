<?php

namespace App\Http\Controllers\Admin\Doctors;

use App\DataTables\Admin\DoctorDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Doctors\CreateDoctorRequest;
use App\Http\Requests\Admin\Doctors\UpdateDoctorRequest;
use App\Models\Doctor;
use App\Models\Services;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class DoctorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        // $this->middleware('permission:read_doctors|create_doctors|update_doctors|delete_doctors', ['only' => ['index']]);
        // $this->middleware('permission:create_doctors', ['only' => ['create', 'store']]);
        // $this->middleware('permission:update_doctors', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:delete_doctors', ['only' => ['destroy']]);
    }

    /**
     * List Doctor
     * @param DoctorDataTable $doctorDataTable
     * @return mixed
     */
    public function index(DoctorDataTable $doctorDataTable)
    {
        return $doctorDataTable->render('admin.doctors.index');
    }

    /**
     * Create Doctor
     */
    public function create()
    {
        $services = Services::all();
        return view('admin.doctors.create', compact('services'));
    }

    /**
     * Store Doctor
     * @param CreateDoctorRequest $request
     * @return RedirectResponse
     */
    public function store(CreateDoctorRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token', 'services', 'schedules']);

            // Store Data
            $doctor = Doctor::create($request_data);
            
            if ($request->has('services')) {
                $doctor->services()->sync($request->services);
            }

            if ($request->has('schedules') && is_array($request->schedules)) {
                foreach ($request->schedules as $schedule) {
                    if (!empty($schedule['start_time']) && !empty($schedule['end_time'])) {
                        $doctor->schedules()->create([
                            'day_of_week' => (int) $schedule['day_of_week'],
                            'start_time' => $schedule['start_time'],
                            'end_time' => $schedule['end_time'],
                            'duration' => !empty($schedule['duration']) ? (int) $schedule['duration'] : 30,
                            'buffer_time' => !empty($schedule['buffer_time']) ? (int) $schedule['buffer_time'] : 0,
                        ]);
                    }
                }
            }

            Alert::success(trans('lang.doctor'), __('lang.added_successfully'));
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            DB::rollBack();
            Alert::error(trans('lang.doctor'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Edit Doctor
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Doctor $doctor */
        $doctor = Doctor::find($id);

        if (empty($doctor)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('doctors.index'));
        }
        
        $services = Services::all();
        return view('admin.doctors.edit', compact('doctor', 'services'));
    }

    /**
     * Update Doctor
     * @param $id
     * @param UpdateDoctorRequest $request
     * @return RedirectResponse
     */
    public function update($id, UpdateDoctorRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Doctor $doctor */
            $doctor = Doctor::find($id);

            if (empty($doctor)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('doctors.index'));
            }

            $request_data = $request->except(['_token', 'services', 'schedules']);

            $doctor->update($request_data);
            
            if ($request->has('services')) {
                $doctor->services()->sync($request->services);
            } else {
                $doctor->services()->sync([]);
            }

            if ($request->has('schedules') && is_array($request->schedules)) {
                $doctor->schedules()->delete();
                foreach ($request->schedules as $schedule) {
                    if (!empty($schedule['start_time']) && !empty($schedule['end_time'])) {
                        $doctor->schedules()->create([
                            'day_of_week' => (int) $schedule['day_of_week'],
                            'start_time' => $schedule['start_time'],
                            'end_time' => $schedule['end_time'],
                            'duration' => !empty($schedule['duration']) ? (int) $schedule['duration'] : 30,
                            'buffer_time' => !empty($schedule['buffer_time']) ? (int) $schedule['buffer_time'] : 0,
                        ]);
                    }
                }
            } else {
                $doctor->schedules()->delete();
            }

            Alert::success(trans('lang.doctor'), __('lang.updated_successfully'));
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            Alert::error(trans('lang.doctor'), $exception->getMessage());
            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Doctor
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $doctor = Doctor::find($id);
            $doctor->delete();

            DB::commit();
            Alert::success(trans('lang.doctor'), __('lang.deleted_successfully'));
            return redirect()->route('doctors.index');
        } catch (\Throwable $th) {
            Alert::error(trans('lang.doctor'), $th->getMessage());
            DB::rollBack();
            return redirect()->back();
        }
    }
}
