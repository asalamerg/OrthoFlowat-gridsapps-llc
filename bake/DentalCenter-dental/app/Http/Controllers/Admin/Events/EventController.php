<?php

namespace App\Http\Controllers\Admin\Events;

use App\DataTables\Admin\EventDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Events\CreateEventRequest;
use App\Http\Requests\Admin\Events\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_events|create_events|update_events|delete_events', ['only' => ['index']]);
         $this->middleware('permission:create_events', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_events', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_events', ['only' => ['delete']]);
    }


    /**
     * List
     * @param EventDataTable $eventDataTable
     * @return mixed
     */
    public function index(EventDataTable $eventDataTable)
    {

        return $eventDataTable->render('admin.events.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.events.create');
    }

    /**
     * Store
     * @param CreateEventRequest $request
     * @return RedirectResponse
     */
    public function store(CreateEventRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $event = Event::create($request_data);
            Alert::success(trans('events.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('events.plural'), $exception->getMessage());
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
        /** @var Event $Event */
        $event = Event::find($id);


        if (empty($event)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('events.index'));
        }
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateEventRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateEventRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Event $Event */
            $event = Event::find($id);

            if (empty($event)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $event->fill($request_data);
            $event->save();

            Alert::success(trans('events.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('events.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Event
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $event = Event::find($id);
            // Delete event
            $event->delete();

            DB::commit();
            Alert::success(trans('events.plural'), __('lang.deleted_successfully'));
            return redirect()->route('events.index');

        } catch (\Throwable $th) {
            Alert::error(trans('events.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
