<?php

namespace App\Http\Controllers\Admin\EventCalendars;

use App\DataTables\Admin\EventcalendarDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EventCalendars\CreateEventcalendarRequest;
use App\Http\Requests\Admin\EventCalendars\UpdateEventcalendarRequest;
use App\Models\EventCalendar;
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
         $this->middleware('permission:read_eventcalendars|create_eventcalendars|update_eventcalendars|delete_eventcalendars', ['only' => ['index']]);
         $this->middleware('permission:create_eventcalendars', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_eventcalendars', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_eventcalendars', ['only' => ['delete']]);
    }


    /**
     * List
     * @param EventcalendarDataTable $eventcalendarDataTable
     * @return mixed
     */
    public function index(EventcalendarDataTable $eventcalendarDataTable)
    {

        return $eventcalendarDataTable->render('admin.settings.eventcalendars.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.settings.eventcalendars.create');
    }

    /**
     * Store
     * @param CreateEventcalendarRequest $request
     * @return RedirectResponse
     */
    public function store(CreateEventcalendarRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $eventcalendar = EventCalendar::create($request_data);
            Alert::success(trans('eventcalendars.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('eventcalendars.plural'), $exception->getMessage());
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
        /** @var EventCalendar $Eventcalendar */
        $eventcalendar = EventCalendar::find($id);


        if (empty($eventcalendar)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('eventcalendars.index'));
        }
        return view('admin.settings.eventcalendars.edit', compact('eventcalendar'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateEventcalendarRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateEventcalendarRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var EventCalendar $Eventcalendar */
            $eventcalendar = EventCalendar::find($id);

            if (empty($eventcalendar)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $eventcalendar->fill($request_data);
            $eventcalendar->save();

            Alert::success(trans('eventcalendars.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('eventcalendars.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete EventCalendar
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $eventcalendar = EventCalendar::find($id);
            // Delete eventcalendar
            $eventcalendar->delete();

            DB::commit();
            Alert::success(trans('eventcalendars.plural'), __('lang.deleted_successfully'));
            return redirect()->route('eventcalendars.index');

        } catch (\Throwable $th) {
            Alert::error(trans('eventcalendars.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
