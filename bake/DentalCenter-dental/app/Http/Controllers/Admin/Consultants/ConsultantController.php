<?php

namespace App\Http\Controllers\Admin\Consultants;

use App\DataTables\Admin\ConsultantDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Consultants\CreateConsultantRequest;
use App\Http\Requests\Admin\Consultants\UpdateConsultantRequest;
use App\Models\Consultant;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ConsultantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_consultants|create_consultants|update_consultants|delete_consultants', ['only' => ['index']]);
        $this->middleware('permission:create_consultants', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_consultants', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_consultants', ['only' => ['delete']]);
    }


    /**
     * List Consultant
     * @param ConsultantDataTable $consultantDataTable
     * @return mixed
     */
    public function index(ConsultantDataTable $consultantDataTable)
    {

        return $consultantDataTable->render('admin.consultants.index');

    }

    /**
     * Create Consultant
     *
     */
    public function create()
    {

        return view('admin.consultants.create');
    }

    /**
     * Store Consultant
     * @param CreateConsultantRequest $request
     * @return RedirectResponse
     */
    public function store(CreateConsultantRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $consultant = Consultant::create($request_data);

            Alert::success(trans('consultants.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('consultants.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit Consultant
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Consultant $consultant */
        $consultant = Consultant::find($id);


        if (empty($consultant)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('consultants.index'));
        }
        return view('admin.consultants.edit', compact('consultant'));
    }

    /**
     * Update Consultant
     * @param $id
     * @param UpdateConsultantRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateConsultantRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Consultant $consultant */
            $consultant = Consultant::find($id);

            if (empty($consultant)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('consultants.index'));
            }

            $request_data = $request->except('_token');

            $consultant->fill($request_data);
            $consultant->save();


            Alert::success(trans('consultants.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('consultants.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Consultant
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $consultant = Consultant::find($id);
            // Delete consultant
            $consultant->delete();

            DB::commit();
            Alert::success(trans('consultants.plural'), __('lang.deleted_successfully'));
            return redirect()->route('consultants.index');

        } catch (\Throwable $th) {
            Alert::error(trans('consultants.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
