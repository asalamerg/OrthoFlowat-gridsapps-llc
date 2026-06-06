<?php

namespace App\Http\Controllers\Admin\MarketingCampaigns;

use App\DataTables\Admin\MarketingCampaignDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MarketingCampaigns\CreateMarketingCampaignRequest;
use App\Http\Requests\Admin\MarketingCampaigns\UpdateMarketingCampaignRequest;
use App\Models\MarketingCampaign;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class MarketingCampaignController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_marketing_campaigns|create_marketing_campaigns|update_marketing_campaigns|delete_marketing_campaigns', ['only' => ['index']]);
        $this->middleware('permission:create_marketing_campaigns', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_marketing_campaigns', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_marketing_campaigns', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param MarketingCampaignDataTable $dataTable
     * @return mixed
     */
    public function index(MarketingCampaignDataTable $dataTable)
    {
        return $dataTable->render('admin.marketing_campaigns.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Factory|View
     */
    public function create()
    {
        return view('admin.marketing_campaigns.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CreateMarketingCampaignRequest $request
     * @return RedirectResponse
     */
    public function store(CreateMarketingCampaignRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->except('_token');

            MarketingCampaign::create($data);

            DB::commit();
            Alert::success(trans('marketing_campaigns.plural'), __('lang.added_successfully'));
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('marketing_campaigns.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        $marketing_campaign  = MarketingCampaign::find($id);

        if (!$marketing_campaign ) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('marketing_campaigns.index'));
        }

        return view('admin.marketing_campaigns.edit', compact('marketing_campaign'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @param UpdateMarketingCampaignRequest $request
     * @return RedirectResponse
     */
    public function update($id, UpdateMarketingCampaignRequest $request)
    {
        try {
            DB::beginTransaction();

            $campaign = MarketingCampaign::find($id);

            if (!$campaign) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $data = $request->except('_token');

            $campaign->update($data);

            DB::commit();
            Alert::success(trans('marketing_campaigns.plural'), __('lang.updated_successfully'));
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('marketing_campaigns.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $campaign = MarketingCampaign::find($id);

            if (!$campaign) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->route('marketing_campaigns.index');
            }

            $campaign->delete();

            DB::commit();
            Alert::success(trans('marketing_campaigns.plural'), __('lang.deleted_successfully'));
            return redirect()->route('marketing_campaigns.index');
        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::error(trans('marketing_campaigns.plural'), $e->getMessage());
            return redirect()->back();
        }
    }
}
