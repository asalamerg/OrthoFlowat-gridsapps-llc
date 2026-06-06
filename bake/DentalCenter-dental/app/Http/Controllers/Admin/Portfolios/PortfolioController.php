<?php

namespace App\Http\Controllers\Admin\Portfolios;

use App\DataTables\Admin\PortfolioDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Portfolios\CreatePortfolioRequest;
use App\Http\Requests\Admin\Portfolios\UpdatePortfolioRequest;
use App\Models\Portfolio;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class PortfolioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_portfolios|create_portfolios|update_portfolios|delete_portfolios', ['only' => ['index']]);
         $this->middleware('permission:create_portfolios', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_portfolios', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_portfolios', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param PortfolioDataTable $portfolioDataTable
     * @return mixed
     */
    public function index(PortfolioDataTable $portfolioDataTable)
    {

        return $portfolioDataTable->render('admin.portfolios.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.portfolios.create');
    }

    /**
     * Store Investor
     * @param CreateportfolioRequest $request
     * @return RedirectResponse
     */
    public function store(CreatePortfolioRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $portfolio = Portfolio::create($request_data);
            Alert::success(trans('portfolios.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('portfolios.plural'), $exception->getMessage());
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
        /** @var Portfolio $Portfolio */
        $portfolio = Portfolio::find($id);


        if (empty($portfolio)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('portfolios.index'));
        }
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdatePortfolioRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdatePortfolioRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var portfolio $portfolio */
            $portfolio = Portfolio::find($id);

            if (empty($portfolio)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $portfolio->fill($request_data);
            $portfolio->save();

            Alert::success(trans('portfolios.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('portfolios.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete portfolio
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $portfolio = Portfolio::find($id);
            // Delete portfolio
            $portfolio->delete();

            DB::commit();
            Alert::success(trans('portfolios.plural'), __('lang.deleted_successfully'));
            return redirect()->route('portfolios.index');

        } catch (\Throwable $th) {
            Alert::error(trans('portfolios.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
