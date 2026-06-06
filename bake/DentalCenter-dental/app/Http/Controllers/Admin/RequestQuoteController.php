<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\RequestQuoteDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\RequestQuotes\CreateRequestQuoteRequest;
use App\Http\Requests\Admin\RequestQuotes\UpdateRequestQuoteRequest;
use App\Models\RequestQuote;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class RequestQuoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_request_quotes|create_request_quotes|update_request_quotes|delete_request_quotes', ['only' => ['index']]);
         $this->middleware('permission:create_request_quotes', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_request_quotes', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_request_quotes', ['only' => ['delete']]);
    }


    /**
     * List
     * @param RequestQuoteDataTable $request_quoteDataTable
     * @return mixed
     */
    public function index(RequestQuoteDataTable $request_quoteDataTable)
    {
        return $request_quoteDataTable->render('admin.request_quotes.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.request_quotes.create');
    }

    /**
     * Store
     * @param CreateRequestQuoteRequest $request
     * @return RedirectResponse
     */
    public function store(CreateRequestQuoteRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $request_quote = RequestQuote::create($request_data);
            Alert::success(trans('request_quotes.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('request_quotes.plural'), $exception->getMessage());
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
        /** @var RequestQuote $request_quote */
        $request_quote = RequestQuote::find($id);


        if (empty($request_quote)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('request_quotes.index'));
        }
        return view('admin.request_quotes.edit', compact('request_quote'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateRequestQuoteRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateRequestQuoteRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var RequestQuote $RequestQuote */
            $request_quote = RequestQuote::find($id);

            if (empty($request_quote)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $request_quote->fill($request_data);
            $request_quote->save();

            Alert::success(trans('request_quotes.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('request_quotes.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete request_quote
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $request_quote = RequestQuote::find($id);
            // Delete request_quote
            $request_quote->delete();

            DB::commit();
            Alert::success(trans('request_quotes.plural'), __('lang.deleted_successfully'));
            return redirect()->route('request_quotes.index');

        } catch (\Throwable $th) {
            Alert::error(trans('request_quotes.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
