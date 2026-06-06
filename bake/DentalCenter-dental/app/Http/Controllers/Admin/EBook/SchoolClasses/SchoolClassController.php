<?php
namespace App\Http\Controllers\Admin\EBook\SchoolClasses;

use App\DataTables\Admin\EBook\SchoolClassDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\SchoolClasses\CreateSchoolClassRequest;
use App\Http\Requests\Admin\EBook\SchoolClasses\UpdateSchoolClassRequest;
use App\Models\EBook\SchoolClass;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class SchoolClassController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_school_classes|create_e_books_school_classes|update_e_books_school_classes|delete_e_books_school_classes', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_school_classes', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_school_classes', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_school_classes', ['only' => ['delete']]);
    }


    /**
     * List
     * @param SchoolClassDataTable $school_classDataTable
     * @return mixed
     */
    public function index(SchoolClassDataTable $school_classDataTable)
    {

        return $school_classDataTable->render('admin.e-books.school_classes.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.school_classes.create');
    }

    /**
     * Store
     * @param CreateSchoolClassRequest $request
     * @return RedirectResponse
     */
    public function store(CreateSchoolClassRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $school_class = SchoolClass::create($request_data);

            Alert::success(trans('EBook/school_classes.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/school_classes.plural'), $exception->getMessage());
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
        /** @var SchoolClass $school_class */
        $school_class = SchoolClass::find($id);


        if (empty($school_class)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.school_classes.index'));
        }
        return view('admin.e-books.school_classes.edit', compact('school_class'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateSchoolClassRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateSchoolClassRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var SchoolClass $school_class */
            $school_class = SchoolClass::find($id);

            if (empty($school_class)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.school_classes.index'));
            }

            $request_data = $request->except('_token');

            $school_class->fill($request_data);
            $school_class->save();


            Alert::success(trans('EBook/school_classes.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/school_classes.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete SchoolClass
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $school_class = SchoolClass::find($id);
            // Delete school_class
            $school_class->delete();

            DB::commit();
            Alert::success(trans('EBook/school_classes.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.school_classes.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/school_classes.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }
    public function ajax_get_school_classes($id)
    {

        $school_classes = SchoolClass::where('level_id', $id)->listsTranslations('title')->pluck('title', 'id')->toArray();

        return view('admin.e-books.includes.ajax_options', ['data' => $school_classes, 'name' => 'school_class_id', 'placeholder' => '']);
    }

}
