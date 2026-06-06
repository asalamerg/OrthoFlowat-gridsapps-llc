<?php

namespace App\Http\Controllers\Admin\Branches;

use App\DataTables\Admin\BranchDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Branches\CreateBranchRequest;
use App\Http\Requests\Admin\Branches\UpdateBranchRequest;
use App\Models\Branch;
use App\Models\BranchTranslation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class BranchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_branches|create_branches|update_branches|delete_branches', ['only' => ['index']]);
         $this->middleware('permission:create_branches', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_branches', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_branches', ['only' => ['destroy']]);
    }


    /**
     * List Investor
     * @param BranchDataTable $branchDataTable
     * @return mixed
     */
    public function index(BranchDataTable $branchDataTable)
    {

        return $branchDataTable->render('admin.branches.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.branches.create');
    }




    public function store(CreateBranchRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');

            // Store Data
            $branch = Branch::create($request_data);
            //$branchTranslation = BranchTranslation::create($request_data); echo '4';
            Alert::success(trans('branches.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('branches.plural'), $exception->getMessage());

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
        /** @var Branch $branch */
        $branch = Branch::find($id);


        if (empty($branch)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('branches.index'));
        }
        return view('admin.branches.edit', compact('branch'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateBranchRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateBranchRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Branch $Branch */
            $branch = Branch::find($id);

            if (empty($branch)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('branches.index'));
            }

            $request_data = $request->except('_token');

            $branch->fill($request_data);
            $branch->save();

            Alert::success(trans('branches.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect(route('branches.index'));
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('branches.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Branch
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $branch = Branch::find($id);
            // Delete branch
            $branch->delete();

            DB::commit();
            Alert::success(trans('branches.plural'), __('lang.deleted_successfully'));
            return redirect()->route('branches.index');

        } catch (\Throwable $th) {
            Alert::error(trans('branches.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
