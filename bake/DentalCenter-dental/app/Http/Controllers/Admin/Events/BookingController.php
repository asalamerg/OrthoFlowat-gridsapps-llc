<?php

namespace App\Http\Controllers\Admin\Events;

use App\DataTables\Admin\EventbookingDataTable;
use App\DataTables\Admin\EventreportDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Event\bookings\UpdateEventbookingRequest;
use App\Http\Requests\Admin\Eventbookings\CreateEventbookingRequest;

use App\Models\EventBooking;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_eventbookings|create_eventbookings|update_eventbookings|delete_eventbookings', ['only' => ['index']]);
         $this->middleware('permission:create_eventbookings', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_eventbookings', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_eventbookings', ['only' => ['delete']]);
    }


    /**
     * List
     * @param eventbookingDataTable $eventbookingDataTable
     * @return mixed
     */
    public function index(EventbookingDataTable $eventbookingDataTable)
    {

        return $eventbookingDataTable->render('admin.events.bookings.index');

    }


    public function getReport(EventreportDataTable $eventreportDataTable){
        try{
            return $eventreportDataTable->render('admin.events.reports.index');
        }catch (\Exception $exception){
            Alert::error('error message',$exception->getMessage());
            return redirect()->back();
        }
    }

    public function getEventReport(Request $request){
        try{
            $booking = EventBooking::whereHas('event',function ($q) use($request){
                $q->whereBetween('date',[$request->from,$request->to]);
            })
                ->where('payment_status',$request->payment_status)
                ->get();
                return view('admin.events.report')->withDetails($booking);
        }catch (\Exception $exception){
            Alert::error('error message',$exception->getMessage());
            return redirect()->back();
        }
    }


    public function store(CreateEventbookingRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $eventbooking = Eventbooking::create($request_data);
            Alert::success(trans('eventbookings.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('eventbookings.plural'), $exception->getMessage());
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
        /** @var eventbooking $eventbooking */
        $eventbooking = EventBooking::find($id);


        if (empty($eventbooking)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('eventbookings.index'));
        }
        return view('admin.events.bookings.edit', compact('eventbooking'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateeventbookingRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateEventbookingRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var eventbooking $eventbooking */
            $eventbooking = Eventbooking::find($id);

            if (empty($eventbooking)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $eventbooking->fill($request_data);
            $eventbooking->save();

            Alert::success(trans('eventbookings.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('eventbookings.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete eventbooking
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $eventbooking = Eventbooking::find($id);
            // Delete eventbooking
            $eventbooking->delete();

            DB::commit();
            Alert::success(trans('eventbookings.plural'), __('lang.deleted_successfully'));
            return redirect()->route('eventbookings.index');

        } catch (\Throwable $th) {
            Alert::error(trans('eventbookings.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}

