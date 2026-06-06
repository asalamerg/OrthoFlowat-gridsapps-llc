<?php

namespace App\Http\Controllers\Admin\EBook\EducationDirectorates;

use App\DataTables\Admin\EBook\EducationDirectorateDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\EducationDirectorates\CreateEducationDirectorateRequest;
use App\Http\Requests\Admin\EBook\EducationDirectorates\UpdateEducationDirectorateRequest;
use App\Models\EBook\EducationDirectorate;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class EducationDirectorateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_education_directorates|create_e_books_education_directorates|update_e_books_education_directorates|delete_e_books_education_directorates', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_education_directorates', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_education_directorates', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_education_directorates', ['only' => ['delete']]);
    }


    /**
     * List
     * @param EducationDirectorateDataTable $education_directorateDataTable
     * @return mixed
     */
    public function index(EducationDirectorateDataTable $education_directorateDataTable)
    {

        return $education_directorateDataTable->render('admin.e-books.education_directorates.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.education_directorates.create');
    }

    /**
     * Store
     * @param CreateEducationDirectorateRequest $request
     * @return RedirectResponse
     */
    public function store(CreateEducationDirectorateRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','password']);
            $request_data['password'] = bcrypt($request->password);
            $request_data['social_media'] = json_encode($request->social_media);


            // Store Data
            $education_directorate = EducationDirectorate::create($request_data);

            Alert::success(trans('EBook/education_directorates.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();

            Alert::error(trans('EBook/education_directorates.plural'), $exception->getMessage());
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
        /** @var EducationDirectorate $education_directorate */
        $education_directorate = EducationDirectorate::find($id);


        if (empty($education_directorate)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.education_directorates.index'));
        }
        return view('admin.e-books.education_directorates.edit', compact('education_directorate'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateEducationDirectorateRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateEducationDirectorateRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var EducationDirectorate $education_directorate */
            $education_directorate = EducationDirectorate::find($id);

            if (empty($education_directorate)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.education_directorates.index'));
            }

            $request_data = $request->except(['_token']);
            if ($request->has('password') && $request->password != null) {
                $request_data['password'] = bcrypt($request->password);
            }
            $request_data['social_media'] = json_encode($request->social_media);

            $education_directorate->fill($request_data);
            $education_directorate->save();


            Alert::success(trans('EBook/education_directorates.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/education_directorates.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete EducationDirectorate
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $education_directorate = EducationDirectorate::find($id);
            // Delete education_directorate
            $education_directorate->delete();

            DB::commit();
            Alert::success(trans('EBook/education_directorates.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.education_directorates.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/education_directorates.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
