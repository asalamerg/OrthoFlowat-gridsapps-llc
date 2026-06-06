<?php

namespace App\Http\Controllers\Admin\Donors;

use App\DataTables\Admin\DonorDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Donors\CreateDonorRequest;
use App\Http\Requests\Admin\Donors\UpdateDonorRequest;
use App\Models\Donor;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class DonorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_donors|create_donors|update_donors|delete_donors', ['only' => ['index']]);
         $this->middleware('permission:create_donors', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_donors', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_donors', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param DonorDataTable $DonorDataTable
     * @return mixed
     */
    public function index(DonorDataTable $donorDataTable)
    {

        return $donorDataTable->render('admin.donors.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.donors.create');
    }

    /**
     * Store Investor
     * @param CreateDonorRequest $request
     * @return RedirectResponse
     */
    public function store(CreateDonorRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $donor = Donor::create($request_data);
            Alert::success(trans('donors.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('donors.plural'), $exception->getMessage());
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
        /** @var Donor $Donor */
        $donor = Donor::find($id);


        if (empty($donor)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('donors.index'));
        }
        return view('admin.donors.edit', compact('donor'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateDonorRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateDonorRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Donor $Donor */
            $donor = Donor::find($id);

            if (empty($donor)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $donor->fill($request_data);
            $donor->save();

            Alert::success(trans('donors.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('donors.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Donor
     * @param Donor $Donor
     * @return RedirectResponse
     */
    public function destroy(Donor $donor, $id)
    {
        DB::beginTransaction();
        try {

            $donor = Donor::find($id);
            // Delete donor
            $donor->delete();

            DB::commit();
            Alert::success(trans('donors.plural'), __('lang.deleted_successfully'));
            return redirect()->route('donors.index');

        } catch (\Throwable $th) {
            Alert::error(trans('donors.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
