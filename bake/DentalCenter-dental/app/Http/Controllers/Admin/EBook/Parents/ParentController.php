<?php

namespace App\Http\Controllers\Admin\EBook\Parents;

use App\DataTables\Admin\EBook\ParentDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Parents\CreateParentRequest;
use App\Http\Requests\Admin\EBook\Parents\UpdateParentRequest;
use App\Models\EBook\StudentParent;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ParentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_parents|create_e_books_parents|update_e_books_parents|delete_e_books_parents', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_parents', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_parents', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_parents', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ParentDataTable $parentDataTable
     * @return mixed
     */
    public function index(ParentDataTable $parentDataTable)
    {

        return $parentDataTable->render('admin.e-books.parents.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.parents.create');
    }

    /**
     * Store
     * @param CreateParentRequest $request
     * @return RedirectResponse
     */
    public function store(CreateParentRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','password','student_ids']);
            $request_data['password'] = bcrypt($request->password);
            $request_data['social_media'] = json_encode($request->social_media);


            // Store Data
            $parent = StudentParent::create($request_data);
            $parent->students()->sync($request->student_ids);//sync school_ids
            Alert::success(trans('EBook/parents.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/parents.plural'), $exception->getMessage());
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
        /** @var Parent $parent */
        $parent = StudentParent::find($id);


        if (empty($parent)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.parents.index'));
        }
        return view('admin.e-books.parents.edit', compact('parent'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateParentRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateParentRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Parent $parent */
            $parent = StudentParent::find($id);

            if (empty($parent)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.parents.index'));
            }

            $request_data = $request->except(['_token','student_ids']);
            if ($request->has('password') && $request->password != null) {
                $request_data['password'] = bcrypt($request->password);
            }
            $request_data['social_media'] = json_encode($request->social_media);

            $parent->fill($request_data);
            $parent->save();

            $parent->students()->sync($request->student_ids);//sync school_ids

            Alert::success(trans('EBook/parents.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/parents.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Parent
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $parent = StudentParent::find($id);
            // Delete parent
            $parent->delete();

            DB::commit();
            Alert::success(trans('EBook/parents.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.parents.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/parents.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }




}
