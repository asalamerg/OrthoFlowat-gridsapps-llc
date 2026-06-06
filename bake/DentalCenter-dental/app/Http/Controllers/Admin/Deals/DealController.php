<?php

namespace App\Http\Controllers\Admin\Deals;

use App\DataTables\Admin\DealDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Deals\CreateDealRequest;
use App\Http\Requests\Admin\Deals\UpdateDealRequest;
use App\Models\Deal;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class DealController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_deals|create_deals|update_deals|delete_deals', ['only' => ['index']]);
        $this->middleware('permission:create_deals', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_deals', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_deals', ['only' => ['destroy']]);
    }

    public function index(DealDataTable $dealDataTable)
    {
        return $dealDataTable->render('admin.deals.index');
    }

    public function create()
    {
        return view('admin.deals.create');
    }

    public function store(CreateDealRequest $request)
    {
        try {
            DB::beginTransaction();

            $deal = Deal::create($request->except('_token'));

            Alert::success(trans('deals.plural'), __('lang.added_successfully'));

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('deals.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $deal = Deal::find($id);

        if (!$deal) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('deals.index'));
        }

        return view('admin.deals.edit', compact('deal'));
    }

    public function update($id, UpdateDealRequest $request)
    {
        try {
            DB::beginTransaction();

            $deal = Deal::find($id);

            if (!$deal) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $deal->fill($request->except('_token'))->save();

            Alert::success(trans('deals.plural'), __('lang.updated_successfully'));

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('deals.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $deal = Deal::find($id);
            $deal->delete();

            DB::commit();
            Alert::success(trans('deals.plural'), __('lang.deleted_successfully'));
            return redirect()->route('deals.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error(trans('deals.plural'), $th->getMessage());
            return redirect()->back();
        }
    }
}
