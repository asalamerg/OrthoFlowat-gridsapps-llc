<?php

namespace App\Http\Controllers\Admin\LabTypes;

use App\DataTables\Admin\LabTypeDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\LabTypes\CreateLabTypeRequest;
use App\Http\Requests\Admin\LabTypes\UpdateLabTypeRequest;
use App\Models\LabType;
use App\Models\LabTypeTranslation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class LabTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_lab_types|create_lab_types|update_lab_types|delete_lab_types', ['only' => ['index']]);
        $this->middleware('permission:create_lab_types', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_lab_types', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_lab_types', ['only' => ['delete']]);
    }


    /**
     * List LabType
     * @param LabTypeDataTable $lab_typeDataTable
     * @return mixed
     */
    public function index(LabTypeDataTable $lab_typeDataTable)
    {

        return $lab_typeDataTable->render('admin.lab_types.index');

    }

    /**
     * Create LabType
     *
     */
    public function create()
    {

        return view('admin.lab_types.create');
    }

    /**
     * Store LabType
     * @param CreateLabTypeRequest $request
     * @return RedirectResponse
     */
    public function store(CreateLabTypeRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $lab_type = LabType::create($request_data);

            Alert::success(trans('lab_types.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('lab_types.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit LabType
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var LabType $lab_type */
        $lab_type = LabType::find($id);


        if (empty($lab_type)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('lab_types.index'));
        }
        return view('admin.lab_types.edit', compact('lab_type'));
    }

    /**
     * Update LabType
     * @param $id
     * @param UpdateLabTypeRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateLabTypeRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var LabType $lab_type */
            $lab_type = LabType::find($id);

            if (empty($lab_type)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('lab_types.index'));
            }

            $request_data = $request->except('_token');

            $lab_type->fill($request_data);
            $lab_type->save();


            Alert::success(trans('lab_types.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('lab_types.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete LabType
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $lab_type = LabType::find($id);
            // Delete lab_type
            $lab_type->delete();

            DB::commit();
            Alert::success(trans('lab_types.plural'), __('lang.deleted_successfully'));
            return redirect()->route('lab_types.index');

        } catch (\Throwable $th) {
            Alert::error(trans('lab_types.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
