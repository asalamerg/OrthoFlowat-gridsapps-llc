<?php

namespace App\Http\Controllers\Admin\EBook\Schools;

use App\DataTables\Admin\EBook\SchoolDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Schools\CreateSchoolRequest;
use App\Http\Requests\Admin\EBook\Schools\UpdateSchoolRequest;
use App\Models\EBook\School;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class SchoolController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_schools|create_e_books_schools|update_e_books_schools|delete_e_books_schools', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_schools', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_schools', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_schools', ['only' => ['delete']]);
    }


    /**
     * List
     * @param SchoolDataTable $schoolDataTable
     * @return mixed
     */
    public function index(SchoolDataTable $schoolDataTable)
    {

        return $schoolDataTable->render('admin.e-books.schools.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.schools.create');
    }

    /**
     * Store
     * @param CreateSchoolRequest $request
     * @return RedirectResponse
     */
    public function store(CreateSchoolRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','password','level_ids']);
            $request_data['password'] = bcrypt($request->password);
            $request_data['social_media'] = json_encode($request->social_media);


            // Store Data
            $school = School::create($request_data);

            Alert::success(trans('EBook/schools.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            dd($request->all(),$exception->getTrace());
            Alert::error(trans('EBook/schools.plural'), $exception->getMessage());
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
        /** @var School $school */
        $school = School::find($id);


        if (empty($school)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.schools.index'));
        }
        return view('admin.e-books.schools.edit', compact('school'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateSchoolRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateSchoolRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var School $school */
            $school = School::find($id);

            if (empty($school)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.schools.index'));
            }

            $request_data = $request->except(['_token','level_ids']);
            if ($request->has('password') && $request->password != null) {
                $request_data['password'] = bcrypt($request->password);
            }
            $request_data['social_media'] = json_encode($request->social_media);

            $school->fill($request_data);
            $school->save();


            Alert::success(trans('EBook/schools.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/schools.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete School
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $school = School::find($id);
            // Delete school
            $school->delete();

            DB::commit();
            Alert::success(trans('EBook/schools.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.schools.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/schools.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
