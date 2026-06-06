<?php

namespace App\Http\Controllers\Admin\SpeakLanguages;

use App\DataTables\Admin\SpeakLanguageDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\SpeakLanguages\CreateSpeakLanguageRequest;
use App\Http\Requests\Admin\SpeakLanguages\UpdateSpeakLanguageRequest;
use App\Models\SpeakLanguage;
use App\Models\SpeakLanguageTranslation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class SpeakLanguageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_speak_languages|create_speak_languages|update_speak_languages|delete_speak_languages', ['only' => ['index']]);
        $this->middleware('permission:create_speak_languages', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_speak_languages', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_speak_languages', ['only' => ['delete']]);
    }


    /**
     * List SpeakLanguage
     * @param SpeakLanguageDataTable $speak_languageDataTable
     * @return mixed
     */
    public function index(SpeakLanguageDataTable $speak_languageDataTable)
    {

        return $speak_languageDataTable->render('admin.speak_languages.index');

    }

    /**
     * Create SpeakLanguage
     *
     */
    public function create()
    {

        return view('admin.speak_languages.create');
    }

    /**
     * Store SpeakLanguage
     * @param CreateSpeakLanguageRequest $request
     * @return RedirectResponse
     */
    public function store(CreateSpeakLanguageRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $speak_language = SpeakLanguage::create($request_data);

            Alert::success(trans('speak_languages.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('speak_languages.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit SpeakLanguage
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var SpeakLanguage $speak_language */
        $speak_language = SpeakLanguage::find($id);


        if (empty($speak_language)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('speak_languages.index'));
        }
        return view('admin.speak_languages.edit', compact('speak_language'));
    }

    /**
     * Update SpeakLanguage
     * @param $id
     * @param UpdateSpeakLanguageRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateSpeakLanguageRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var SpeakLanguage $speak_language */
            $speak_language = SpeakLanguage::find($id);

            if (empty($speak_language)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('speak_languages.index'));
            }

            $request_data = $request->except('_token');

            $speak_language->fill($request_data);
            $speak_language->save();


            Alert::success(trans('speak_languages.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('speak_languages.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete SpeakLanguage
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $speak_language = SpeakLanguage::find($id);
            // Delete speak_language
            $speak_language->delete();

            DB::commit();
            Alert::success(trans('speak_languages.plural'), __('lang.deleted_successfully'));
            return redirect()->route('speak_languages.index');

        } catch (\Throwable $th) {
            Alert::error(trans('speak_languages.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
