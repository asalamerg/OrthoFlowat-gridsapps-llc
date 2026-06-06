<?php

namespace App\Http\Controllers\Admin\Partners;

use App\DataTables\Admin\PartnerDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Partners\CreatePartnerRequest;
use App\Http\Requests\Admin\Partners\UpdatePartnerRequest;
use App\Models\Partner;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class PartnerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_partners|create_partners|update_partners|delete_partners', ['only' => ['index']]);
        $this->middleware('permission:create_partners', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_partners', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_partners', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param PartnerDataTable $partnerDataTable
     * @return mixed
     */
    public function index(PartnerDataTable $partnerDataTable)
    {

        return $partnerDataTable->render('admin.partners.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.partners.create');
    }

    /**
     * Store Investor
     * @param CreatePartnerRequest $request
     * @return RedirectResponse
     */
    public function store(CreatePartnerRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $partner = Partner::create($request_data);
            Alert::success(trans('partners.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('partners.plural'), $exception->getMessage());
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
        /** @var Partner $Partner */
        $partner = Partner::find($id);


        if (empty($partner)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('partners.index'));
        }
        return view('admin.partners.edit', compact('partner'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdatePartnerRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdatePartnerRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Partner $Partner */
            $partner = Partner::find($id);

            if (empty($partner)) {
                session()->flash('error', __('lang.not_found'));

                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $partner->fill($request_data);
            $partner->save();

            Alert::success(trans('partners.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('partners.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Partner
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $partner = Partner::find($id);
            // Delete partner
            $partner->delete();

            DB::commit();
            Alert::success(trans('partners.plural'), __('lang.deleted_successfully'));
            return redirect()->route('partners.index');

        } catch (\Throwable $th) {
            Alert::error(trans('partners.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
