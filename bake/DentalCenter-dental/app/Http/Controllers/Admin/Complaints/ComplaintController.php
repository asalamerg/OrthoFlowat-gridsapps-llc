<?php

namespace App\Http\Controllers\Admin\Complaints;

use App\DataTables\Admin\ComplaintDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Complaints\CreateComplaintRequest;
use App\Http\Requests\Admin\Complaints\UpdateComplaintRequest;
use App\Models\Complaint;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ComplaintController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_complaints|create_complaints|update_complaints|delete_complaints', ['only' => ['index']]);
         $this->middleware('permission:create_complaints', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_complaints', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_complaints', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param ComplaintDataTable $ComplaintDataTable
     * @return mixed
     */
    public function index(ComplaintDataTable $complaintDataTable)
    {

        return $complaintDataTable->render('admin.complaints.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.complaints.create');
    }

    /**
     * Store Investor
     * @param CreateComplaintRequest $request
     * @return RedirectResponse
     */
    public function store(CreateComplaintRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $complaint = Complaint::create($request_data);
            Alert::success(trans('complaints.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('complaints.plural'), $exception->getMessage());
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
        /** @var Complaint $Complaint */
        $complaint = Complaint::find($id);


        if (empty($complaint)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('complaints.index'));
        }
        return view('admin.complaints.edit', compact('complaint'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateComplaintRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateComplaintRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Complaint $Complaint */
            $complaint = Complaint::find($id);

            if (empty($complaint)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $complaint->fill($request_data);
            $complaint->save();

            Alert::success(trans('complaints.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('complaints.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Complaint
     * @param Complaint $Complaint
     * @return RedirectResponse
     */
    public function destroy(Complaint $complaint, $id)
    {
        DB::beginTransaction();
        try {

            $complaint = Complaint::find($id);
            // Delete complaint
            $complaint->delete();

            DB::commit();
            Alert::success(trans('complaints.plural'), __('lang.deleted_successfully'));
            return redirect()->route('complaints.index');

        } catch (\Throwable $th) {
            Alert::error(trans('complaints.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
