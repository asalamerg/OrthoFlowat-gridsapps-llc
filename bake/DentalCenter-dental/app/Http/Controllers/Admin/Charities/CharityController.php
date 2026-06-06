<?php

namespace App\Http\Controllers\Admin\Charities;

use App\DataTables\Admin\CharityDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Charities\CreateCharityRequest;
use App\Http\Requests\Admin\Charities\UpdateCharityRequest;
use App\Models\Charity;
use App\Models\CharityTranslation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class CharityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_charities|create_charities|update_charities|delete_charities', ['only' => ['index']]);
         $this->middleware('permission:create_charities', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_charities', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_charities', ['only' => ['destroy']]);
    }


    /**
     * List Investor
     * @param CharityDataTable $charityDataTable
     * @return mixed
     */
    public function index(CharityDataTable $charityDataTable)
    {

        return $charityDataTable->render('admin.charities.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.charities.create');
    }




    public function store(CreateCharityRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');

            // Store Data
            $charity = Charity::create($request_data);
            //$charityTranslation = CharityTranslation::create($request_data); echo '4';
            Alert::success(trans('charities.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('charities.plural'), $exception->getMessage());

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
        /** @var Charity $charity */
        $charity = Charity::find($id);


        if (empty($charity)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('charities.index'));
        }
        return view('admin.charities.edit', compact('charity'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateCharityRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateCharityRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Charity $Charity */
            $charity = Charity::find($id);

            if (empty($charity)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('charities.index'));
            }

            $request_data = $request->except('_token');

            $charity->fill($request_data);
            $charity->save();

            Alert::success(trans('charities.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect(route('charities.index'));
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('charities.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Charity
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $charity = Charity::find($id);
            // Delete charity
            $charity->delete();

            DB::commit();
            Alert::success(trans('charities.plural'), __('lang.deleted_successfully'));
            return redirect()->route('charities.index');

        } catch (\Throwable $th) {
            Alert::error(trans('charities.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
