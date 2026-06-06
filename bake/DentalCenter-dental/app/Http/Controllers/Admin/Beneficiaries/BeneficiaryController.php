<?php

namespace App\Http\Controllers\Admin\Beneficiaries;

use App\DataTables\Admin\BeneficiaryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Beneficiaries\CreateBeneficiaryRequest;
use App\Http\Requests\Admin\Beneficiaries\UpdateBeneficiaryRequest;
use App\Models\Beneficiary;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class BeneficiaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_beneficiaries|create_beneficiaries|update_beneficiaries|delete_beneficiaries', ['only' => ['index']]);
         $this->middleware('permission:create_beneficiaries', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_beneficiaries', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_beneficiaries', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param BeneficiaryDataTable $BeneficiaryDataTable
     * @return mixed
     */
    public function index(BeneficiaryDataTable $beneficiaryDataTable)
    {

        return $beneficiaryDataTable->render('admin.beneficiaries.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.beneficiaries.create');
    }

    /**
     * Store Investor
     * @param CreateBeneficiaryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateBeneficiaryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $beneficiary = Beneficiary::create($request_data);
            Alert::success(trans('beneficiaries.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('beneficiaries.plural'), $exception->getMessage());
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
        /** @var Beneficiary $Beneficiary */
        $beneficiary = Beneficiary::find($id);


        if (empty($beneficiary)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('beneficiaries.index'));
        }
        return view('admin.beneficiaries.edit', compact('beneficiary'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateBeneficiaryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateBeneficiaryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Beneficiary $Beneficiary */
            $beneficiary = Beneficiary::find($id);

            if (empty($beneficiary)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $beneficiary->fill($request_data);
            $beneficiary->save();

            Alert::success(trans('beneficiaries.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('beneficiaries.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Beneficiary
     * @param Beneficiary $Beneficiary
     * @return RedirectResponse
     */
    public function destroy(Beneficiary $beneficiary, $id)
    {
        DB::beginTransaction();
        try {

            $beneficiary = Beneficiary::find($id);
            // Delete beneficiary
            $beneficiary->delete();

            DB::commit();
            Alert::success(trans('beneficiaries.plural'), __('lang.deleted_successfully'));
            return redirect()->route('beneficiaries.index');

        } catch (\Throwable $th) {
            Alert::error(trans('beneficiaries.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
