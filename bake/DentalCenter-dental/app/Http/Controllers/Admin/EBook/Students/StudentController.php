<?php

namespace App\Http\Controllers\Admin\EBook\Students;

use App\DataTables\Admin\EBook\StudentDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Students\CreateStudentRequest;
use App\Http\Requests\Admin\EBook\Students\UpdateStudentRequest;
use App\Models\EBook\Student;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_students|create_e_books_students|update_e_books_students|delete_e_books_students', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_students', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_students', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_students', ['only' => ['delete']]);
    }


    /**
     * List
     * @param StudentDataTable $studentDataTable
     * @return mixed
     */
    public function index(StudentDataTable $studentDataTable)
    {

        return $studentDataTable->render('admin.e-books.students.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.students.create');
    }

    /**
     * Store
     * @param CreateStudentRequest $request
     * @return RedirectResponse
     */
    public function store(CreateStudentRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token', 'password']);
            $request_data['password'] = bcrypt($request->password);
            $request_data['social_media'] = json_encode($request->social_media);


            // Store Data
            $student = Student::create($request_data);
            Alert::success(trans('EBook/students.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/students.plural'), $exception->getMessage());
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
        /** @var Student $student */
        $student = Student::find($id);


        if (empty($student)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.students.index'));
        }
        return view('admin.e-books.students.edit', compact('student'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateStudentRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateStudentRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Student $student */
            $student = Student::find($id);

            if (empty($student)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.students.index'));
            }

            $request_data = $request->except(['_token']);
            if ($request->has('password') && $request->password != null) {
                $request_data['password'] = bcrypt($request->password);
            }
            $request_data['social_media'] = json_encode($request->social_media);

            $student->fill($request_data);
            $student->save();


            Alert::success(trans('EBook/students.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/students.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Student
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $student = Student::find($id);
            // Delete student
            $student->delete();

            DB::commit();
            Alert::success(trans('EBook/students.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.students.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/students.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    public function ajax_school_class_form(Request $request)
    {
        $school_ids = $request->school_ids;
        $schools = School::whereIn('id', $school_ids)->get();
        return view('admin.e-books.includes.ajax_school_class_form', ['schools' => $schools]);

    }


}
