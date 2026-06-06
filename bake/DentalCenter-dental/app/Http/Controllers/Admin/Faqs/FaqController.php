<?php

namespace App\Http\Controllers\Admin\Faqs;

use App\DataTables\Admin\FaqDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Faqs\CreateFaqRequest;
use App\Http\Requests\Admin\Faqs\UpdateFaqRequest;
use App\Models\Faq;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class FaqController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_faqs|create_faqs|update_faqs|delete_faqs', ['only' => ['index']]);
         $this->middleware('permission:create_faqs', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_faqs', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_faqs', ['only' => ['delete']]);
    }


    /**
     * List
     * @param FaqDataTable $faqDataTable
     * @return mixed
     */
    public function index(FaqDataTable $faqDataTable)
    {

        return $faqDataTable->render('admin.faqs.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.faqs.create');
    }

    /**
     * Store
     * @param CreateFaqRequest $request
     * @return RedirectResponse
     */
    public function store(CreateFaqRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $faq = Faq::create($request_data);
            Alert::success(trans('faqs.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('faqs.plural'), $exception->getMessage());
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
        /** @var Faq $faq */
        $faq = Faq::find($id);


        if (empty($faq)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('faqs.index'));
        }
        return view('admin.faqs.edit', compact('faq'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateFaqRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateFaqRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Faq $faq */
            $faq = Faq::find($id);

            if (empty($faq)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $faq->fill($request_data);
            $faq->save();

            Alert::success(trans('faqs.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('faqs.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete faq
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $faq = Faq::find($id);
            // Delete faq
            $faq->delete();

            DB::commit();
            Alert::success(trans('faqs.plural'), __('lang.deleted_successfully'));
            return redirect()->route('faqs.index');

        } catch (\Throwable $th) {
            Alert::error(trans('faqs.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
