<?php

namespace App\Http\Controllers\Admin\RewardPoints;

use App\DataTables\Admin\RewardPointDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RewardPoints\CreateRewardPointRequest;
use App\Http\Requests\Admin\RewardPoints\UpdateRewardPointRequest;
use App\Models\RewardPoint;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class RewardPointController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_reward_points|create_reward_points|update_reward_points|delete_reward_points', ['only' => ['index']]);
        $this->middleware('permission:create_reward_points', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_reward_points', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_reward_points', ['only' => ['destroy']]);
    }

    /**
     * List Reward Points
     *
     * @param RewardPointDataTable $rewardPointDataTable
     * @return mixed
     */
    public function index()
    {
        $rewardPoints        = \App\Models\RewardPoint::orderByDesc('is_active')->orderBy('type')->get();
        $recentTransactions  = \App\Models\RewardTransaction::with('patient')
            ->latest()->limit(20)->get();
        $totalPointsIssued   = \App\Models\RewardTransaction::where('type','earn')->sum('points');
        $totalPointsRedeemed = \App\Models\RewardTransaction::where('type','redeem')->sum(\Illuminate\Support\Facades\DB::raw('ABS(points)'));

        return view('admin.reward_points.index', compact(
            'rewardPoints', 'recentTransactions',
            'totalPointsIssued', 'totalPointsRedeemed'
        ));
    }

    /**
     * Create Reward Point
     */
    public function create()
    {
        return view('admin.reward_points.create');
    }

    /**
     * Store Reward Point
     *
     * @param CreateRewardPointRequest $request
     * @return RedirectResponse
     */
    public function store(CreateRewardPointRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');
            $request_data['is_active'] = $request->has('is_active');

            RewardPoint::create($request_data);
            Alert::success(trans('reward_points.plural'), __('lang.added_successfully'));
            DB::commit();
            return redirect()->route('reward-points.index');
        } catch (\Exception $exception) {
            DB::rollBack();
            Alert::error(trans('reward_points.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Edit Reward Point
     *
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        $rewardPoint = RewardPoint::find($id);

        if (empty($rewardPoint)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('reward-points.index'));
        }
        return view('admin.reward_points.edit', compact('rewardPoint'));
    }

    /**
     * Update Reward Point
     *
     * @param $id
     * @param UpdateRewardPointRequest $request
     * @return RedirectResponse
     */
    public function update($id, UpdateRewardPointRequest $request)
    {
        try {
            DB::beginTransaction();
            $rewardPoint = RewardPoint::find($id);

            if (empty($rewardPoint)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');
            $request_data['is_active'] = $request->has('is_active');

            $rewardPoint->fill($request_data);
            $rewardPoint->save();

            Alert::success(trans('reward_points.plural'), __('lang.updated_successfully'));
            DB::commit();
            return redirect()->route('reward-points.index');
        } catch (\Exception $exception) {
            Alert::error(trans('reward_points.plural'), $exception->getMessage());
            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Reward Point
     *
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $rewardPoint = RewardPoint::find($id);

            if (empty($rewardPoint)) {
                Alert::error(trans('reward_points.plural'), __('lang.not_found'));
                return redirect()->back();
            }

            $rewardPoint->delete();

            DB::commit();
            Alert::success(trans('reward_points.plural'), __('lang.deleted_successfully'));
            return redirect()->route('reward-points.index');

        } catch (\Throwable $th) {
            Alert::error(trans('reward_points.plural'), $th->getMessage());
            DB::rollBack();
            return redirect()->back();
        }
    }
}
