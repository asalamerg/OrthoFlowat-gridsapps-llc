<?php

namespace App\Http\Controllers\Admin\Volunteers;

use App\DataTables\Admin\VolunteerDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Volunteers\CreateVolunteerRequest;
use App\Http\Requests\Admin\Volunteers\UpdateVolunteerRequest;
use App\Models\Volunteer;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class VolunteerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_volunteers|create_volunteers|update_volunteers|delete_volunteers', ['only' => ['index']]);
         $this->middleware('permission:create_volunteers', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_volunteers', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_volunteers', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param VolunteerDataTable $VolunteerDataTable
     * @return mixed
     */
    public function index(VolunteerDataTable $volunteerDataTable)
    {

        return $volunteerDataTable->render('admin.volunteers.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.volunteers.create');
    }

    /**
     * Store Investor
     * @param CreateVolunteerRequest $request
     * @return RedirectResponse
     */
    public function store(CreateVolunteerRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $volunteer = Volunteer::create($request_data);
            Alert::success(trans('volunteers.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('volunteers.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit Investor
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Volunteer $Volunteer */
        $volunteer = Volunteer::find($id);


        if (empty($volunteer)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('volunteers.index'));
        }
        return view('admin.volunteers.edit', compact('volunteer'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateVolunteerRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateVolunteerRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Volunteer $Volunteer */
            $volunteer = Volunteer::find($id);

            if (empty($volunteer)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $volunteer->fill($request_data);
            $volunteer->save();

            Alert::success(trans('volunteers.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('volunteers.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Volunteer
     * @param Volunteer $Volunteer
     * @return RedirectResponse
     */
    public function destroy(Volunteer $volunteer, $id)
    {
        DB::beginTransaction();
        try {

            $volunteer = Volunteer::find($id);
            // Delete volunteer
            $volunteer->delete();

            DB::commit();
            Alert::success(trans('volunteers.plural'), __('lang.deleted_successfully'));
            return redirect()->route('volunteers.index');

        } catch (\Throwable $th) {
            Alert::error(trans('volunteers.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
