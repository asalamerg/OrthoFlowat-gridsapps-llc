<?php

namespace App\Http\Controllers\Admin\EBook\SchoolPrivacies;

use App\DataTables\Admin\EBook\SchoolPrivacyDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\SchoolPrivacies\CreateSchoolPrivacyRequest;
use App\Http\Requests\Admin\EBook\SchoolPrivacies\UpdateSchoolPrivacyRequest;
use App\Models\EBook\SchoolPrivacy;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class SchoolPrivacyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_school_privacies|create_e_books_school_privacies|update_e_books_school_privacies|delete_e_books_school_privacies', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_school_privacies', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_school_privacies', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_school_privacies', ['only' => ['delete']]);
    }


    /**
     * List
     * @param SchoolPrivacyDataTable $levelDataTable
     * @return mixed
     */
    public function index(SchoolPrivacyDataTable $levelDataTable)
    {

        return $levelDataTable->render('admin.e-books.school_privacies.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.school_privacies.create');
    }

    /**
     * Store
     * @param CreateSchoolPrivacyRequest $request
     * @return RedirectResponse
     */
    public function store(CreateSchoolPrivacyRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $level = SchoolPrivacy::create($request_data);

            Alert::success(trans('EBook/school_privacies.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/school_privacies.plural'), $exception->getMessage());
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
        /** @var SchoolPrivacy $level */
        $level = SchoolPrivacy::find($id);


        if (empty($level)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.school_privacies.index'));
        }
        return view('admin.e-books.school_privacies.edit', compact('level'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateSchoolPrivacyRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateSchoolPrivacyRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var SchoolPrivacy $level */
            $level = SchoolPrivacy::find($id);

            if (empty($level)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.school_privacies.index'));
            }

            $request_data = $request->except('_token');

            $level->fill($request_data);
            $level->save();


            Alert::success(trans('EBook/school_privacies.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/school_privacies.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete SchoolPrivacy
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $level = SchoolPrivacy::find($id);
            // Delete level
            $level->delete();

            DB::commit();
            Alert::success(trans('EBook/school_privacies.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.school_privacies.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/school_privacies.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
