<?php

namespace App\Http\Controllers\Admin\Courses;

use App\DataTables\Admin\CourseBookingDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Courses\Bookings\CreateCourseBookingRequest;
use App\Http\Requests\Admin\Courses\Bookings\UpdateCourseBookingRequest;
use App\Models\CourseBooking;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_courseBookings|create_courseBookings|update_courseBookings|delete_courseBookings', ['only' => ['index']]);
         $this->middleware('permission:create_courseBookings', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_courseBookings', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_courseBookings', ['only' => ['delete']]);
    }


    /**
     * List
     * @param courseBookingDataTable $courseBookingDataTable
     * @return mixed
     */
    public function index(CourseBookingDataTable $courseBookingDataTable)
    {

        return $courseBookingDataTable->render('admin.courses.bookings.index');

    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $courseBooking = CourseBooking::find($id);
            // Delete courseBooking
            $courseBooking->delete();

            DB::commit();
            Alert::success(trans('courseBookings.plural'), __('lang.deleted_successfully'));

             return redirect()->back();

        } catch (\Throwable $th) {
            Alert::error(trans('courseBookings.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
