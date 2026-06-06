<?php

namespace App\Http\Controllers\Admin\Donations;

use App\DataTables\Admin\DonationDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Donations\CreateDonationRequest;
use App\Http\Requests\Admin\Donations\UpdateDonationRequest;
use App\Models\Donation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class DonationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_donations|create_donations|update_donations|delete_donations', ['only' => ['index']]);
         $this->middleware('permission:create_donations', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_donations', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_donations', ['only' => ['delete']]);
    }


    /**
     * List
     * @param DonationDataTable $donationDataTable
     * @return mixed
     */
    public function index(DonationDataTable $donationDataTable)
    {

        return $donationDataTable->render('admin.donations.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.donations.create');
    }

    /**
     * Store
     * @param CreateDonationRequest $request
     * @return RedirectResponse
     */
    public function store(CreateDonationRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $donation = Donation::create($request_data);
            Alert::success(trans('donations.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('donations.plural'), $exception->getMessage());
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
        /** @var Donation $Donation */
        $donation = Donation::find($id);


        if (empty($donation)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('donations.index'));
        }
        return view('admin.donations.edit', compact('donation'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateDonationRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateDonationRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Donation $Donation */
            $donation = Donation::find($id);

            if (empty($donation)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $donation->fill($request_data);
            $donation->save();

            Alert::success(trans('donations.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('donations.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Donation
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $donation = Donation::find($id);
            // Delete donation
            $donation->delete();

            DB::commit();
            Alert::success(trans('donations.plural'), __('lang.deleted_successfully'));
            return redirect()->route('donations.index');

        } catch (\Throwable $th) {
            Alert::error(trans('donations.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
