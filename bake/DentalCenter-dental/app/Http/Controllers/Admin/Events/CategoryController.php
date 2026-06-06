<?php

namespace App\Http\Controllers\Admin\Events;

use App\DataTables\Admin\EventCategoryDataTable;
use App\Http\Controllers\Controller;


use App\Http\Requests\Admin\Events\Categories\CreateEventCategoryRequest;
use App\Http\Requests\Admin\Events\Categories\UpdateEventCategoryRequest;
use App\Models\EventCategory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_eventcategories|create_eventcategories|update_eventcategories|delete_eventcategories', ['only' => ['index']]);
         $this->middleware('permission:create_eventcategories', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_eventcategories', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_eventcategories', ['only' => ['delete']]);
    }


    /**
     * List
     * @param EventCategoryDataTable $eventcategoryDataTable
     * @return mixed
     */
    public function index(EventCategoryDataTable $eventcategoryDataTable)
    {

        return $eventcategoryDataTable->render('admin.events.categories.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.events.categories.create');
    }

    /**
     * Store
     * @param CreateEventCategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateEventCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $eventcategory = EventCategory::create($request_data);
            Alert::success(trans('eventcategories.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('eventcategories.plural'), $exception->getMessage());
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
        /** @var EventCategory $EventCategory */
        $eventcategory = EventCategory::find($id);


        if (empty($eventcategory)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('eventcategories.index'));
        }
        return view('admin.events.categories.edit', compact('eventcategory'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateEventCategoryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateEventCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var EventCategory $EventCategory */
            $eventcategory = EventCategory::find($id);

            if (empty($eventcategory)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $eventcategory->fill($request_data);
            $eventcategory->save();

            Alert::success(trans('eventcategories.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('eventcategories.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete EventCategory
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $eventcategory = EventCategory::find($id);
            // Delete eventcategory
            $eventcategory->delete();

            DB::commit();
            Alert::success(trans('eventcategories.plural'), __('lang.deleted_successfully'));
            return redirect()->route('eventcategories.index');

        } catch (\Throwable $th) {
            Alert::error(trans('eventcategories.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
