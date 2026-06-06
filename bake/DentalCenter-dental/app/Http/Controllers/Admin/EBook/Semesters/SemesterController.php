<?php

namespace App\Http\Controllers\Admin\EBook\Semesters;

use App\DataTables\Admin\EBook\SemesterDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Semesters\CreateSemesterRequest;
use App\Http\Requests\Admin\EBook\Semesters\UpdateSemesterRequest;
use App\Models\EBook\Semester;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class SemesterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_semesters|create_e_books_semesters|update_e_books_semesters|delete_e_books_semesters', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_semesters', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_semesters', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_semesters', ['only' => ['delete']]);
    }


    /**
     * List
     * @param SemesterDataTable $semesterDataTable
     * @return mixed
     */
    public function index(SemesterDataTable $semesterDataTable)
    {

        return $semesterDataTable->render('admin.e-books.semesters.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.semesters.create');
    }

    /**
     * Store
     * @param CreateSemesterRequest $request
     * @return RedirectResponse
     */
    public function store(CreateSemesterRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $semester = Semester::create($request_data);

            Alert::success(trans('EBook/semesters.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/semesters.plural'), $exception->getMessage());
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
        /** @var Semester $semester */
        $semester = Semester::find($id);


        if (empty($semester)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.semesters.index'));
        }
        return view('admin.e-books.semesters.edit', compact('semester'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateSemesterRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateSemesterRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Semester $semester */
            $semester = Semester::find($id);

            if (empty($semester)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.semesters.index'));
            }

            $request_data = $request->except('_token');

            $semester->fill($request_data);
            $semester->save();


            Alert::success(trans('EBook/semesters.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/semesters.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Semester
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $semester = Semester::find($id);
            // Delete semester
            $semester->delete();

            DB::commit();
            Alert::success(trans('EBook/semesters.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.semesters.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/semesters.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
