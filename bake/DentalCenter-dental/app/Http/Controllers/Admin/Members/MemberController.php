<?php

namespace App\Http\Controllers\Admin\Members;

use App\DataTables\Admin\MemberDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Members\CreateMemberRequest;
use App\Http\Requests\Admin\Members\UpdateMemberRequest;
use App\Models\User as Member;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class MemberController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_members|create_members|update_members|delete_members', ['only' => ['index']]);
        $this->middleware('permission:create_members', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_members', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_members', ['only' => ['delete']]);
    }


    /**
     * List
     * @param MemberDataTable $memberDataTable
     * @return mixed
     */
    public function index(MemberDataTable $memberDataTable)
    {

        return $memberDataTable->render('admin.members.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.members.create');
    }

    /**
     * Store
     * @param CreateMemberRequest $request
     * @return RedirectResponse
     */
    public function store(CreateMemberRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $member = Member::create($request_data);
            Alert::success(trans('members.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('members.plural'), $exception->getMessage());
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
        /** @var Member $Member */
        $member = Member::find($id);


        if (empty($member)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('members.index'));
        }
        return view('admin.members.edit', compact('member'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateMemberRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateMemberRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Member $Member */
            $member = Member::find($id);

            if (empty($member)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $member->fill($request_data);
            $member->save();

            Alert::success(trans('members.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('members.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Member
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $member = Member::find($id);
            // Delete member
            $member->delete();

            DB::commit();
            Alert::success(trans('members.plural'), __('lang.deleted_successfully'));
            return redirect()->route('members.index');

        } catch (\Throwable $th) {
            Alert::error(trans('members.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
