<?php

namespace App\Http\Controllers\Admin\Languages;

use App\DataTables\Admin\LanguageDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Languages\CreateLanguageRequest;
use App\Http\Requests\Admin\Languages\UpdateLanguageRequest;
use App\Models\Language;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class LanguageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_languages|create_languages|update_languages|delete_languages', ['only' => ['index']]);
         $this->middleware('permission:create_languages', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_languages', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_languages', ['only' => ['delete']]);
    }


    /**
     * List
     * @param LanguageDataTable $languageDataTable
     * @return mixed
     */
    public function index(LanguageDataTable $languageDataTable)
    {

        return $languageDataTable->render('admin.settings.languages.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.settings.languages.create');
    }

    /**
     * Store
     * @param CreateLanguageRequest $request
     * @return RedirectResponse
     */
    public function store(CreateLanguageRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $language = Language::create($request_data);
            Alert::success(trans('languages.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('languages.plural'), $exception->getMessage());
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
        /** @var Language $Language */
        $language = Language::find($id);


        if (empty($language)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('languages.index'));
        }
        return view('admin.settings.languages.edit', compact('language'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateLanguageRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateLanguageRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Language $Language */
            $language = Language::find($id);

            if (empty($language)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $language->fill($request_data);
            $language->save();

            Alert::success(trans('languages.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('languages.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Language
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $language = Language::find($id);
            // Delete language
            $language->delete();

            DB::commit();
            Alert::success(trans('languages.plural'), __('lang.deleted_successfully'));
            return redirect()->route('languages.index');

        } catch (\Throwable $th) {
            Alert::error(trans('languages.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
