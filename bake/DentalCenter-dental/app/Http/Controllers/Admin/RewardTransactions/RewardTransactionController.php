<?php

namespace App\Http\Controllers\Admin\RewardTransactions;

use App\DataTables\Admin\RewardTransactionDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RewardTransactions\CreateRewardTransactionRequest;
use App\Models\Patient;
use App\Models\RewardPoint;
use App\Models\RewardTransaction;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class RewardTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_reward_transactions|create_reward_transactions', ['only' => ['index']]);
        $this->middleware('permission:create_reward_transactions', ['only' => ['create', 'store']]);
    }

    /**
     * List all Reward Transactions
     *
     * @param RewardTransactionDataTable $dataTable
     * @return mixed
     */
    public function index(RewardTransactionDataTable $dataTable)
    {
        return $dataTable->render('admin.reward_transactions.index');
    }

    /**
     * Create Reward Transaction (Award/Deduct Points)
     *
     * @return Factory|View
     */
    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $rewardPoints = RewardPoint::active()->get();

        return view('admin.reward_transactions.create', compact('patients', 'rewardPoints'));
    }

    /**
     * Store Reward Transaction
     *
     * @param CreateRewardTransactionRequest $request
     * @return RedirectResponse
     */
    public function store(CreateRewardTransactionRequest $request)
    {
        try {
            DB::beginTransaction();

            $patient = Patient::find($request->patient_id);

            if (empty($patient)) {
                Alert::error(trans('reward_points.plural'), __('lang.not_found'));
                return redirect()->back();
            }

            $points = $request->points;
            $type = $request->type;
            $rewardPointId = $request->reward_point_id;
            $notes = $request->notes;

            if ($type === 'earn') {
                $patient->awardPoints(abs($points), $rewardPointId, $notes);
            } elseif ($type === 'redeem') {
                $patient->deductPoints(abs($points), $notes);
            } else {
                // adjustment can be positive or negative
                $patient->adjustPoints($points, $notes);
            }

            Alert::success(trans('reward_points.plural'), __('reward_points.transaction_created'));
            DB::commit();
            return redirect()->route('reward-transactions.index');
        } catch (\Exception $exception) {
            DB::rollBack();
            Alert::error(trans('reward_points.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Show specific transaction details
     *
     * @param $id
     * @return Factory|View|RedirectResponse
     */
    public function show($id)
    {
        $transaction = RewardTransaction::with(['patient', 'rewardPoint', 'createdBy'])->find($id);

        if (empty($transaction)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('reward-transactions.index'));
        }

        return view('admin.reward_transactions.show', compact('transaction'));
    }
}
