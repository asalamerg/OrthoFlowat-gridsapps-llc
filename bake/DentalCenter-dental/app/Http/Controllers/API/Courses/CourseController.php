<?php

namespace App\Http\Controllers\API\Courses;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\API\BookingCourse;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\CourseBooking;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends AppBaseController
{
    public function getAllCourses()
    {
        try {
            $courses = Course::with('category')->paginate(10);
            $courses_resources = CourseResource::collection($courses)->response()->getData(true);;
            return $this->sendResponse(
                $this->formatDataAPI('courses', $courses_resources),
                __('lang.api.retrieved', ['model' => __('courses.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getCourseDetails($id)
    {
        try {
            $course = Course::with(['reviews','category'])->find($id);
            if (empty($course)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('courses.singular')])
                );
            }
            return $this->sendResponse(
                new CourseResource($course),
                __('lang.api.retrieved', ['model' => __('courses.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function bookingCourse(BookingCourse $request)
    {
        try {
            $request->validated();
            $courseBooking = CourseBooking::create([
                'order_number' => rand(),
                'user_id' => $request->user_id,
                'course_id' => $request->course_id,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status
            ]);


            return $this->sendSuccess(__('lang.api.saved', ['model' => __('courses.singular')]));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function make_review($id, Request $request)
    {
        /** @var Course $course */
        $course = Course::find($id);


        if (empty($course)) {
            return $this->sendError(
                __('lang.api.not_found', ['model' => __('models/courses.singular')])
            );
        }


        $author = User::find($request->user()->id);
        $review = $request->review;
        $rate = $request->rate;


        $course->review($review, $author, $rate);
        return $this->sendResponse(
            new CourseResource(Course::with('reviews')->find($id)),
            __('lang.api.retrieved', ['model' => __('models/courses.singular')])
        );
    }

}
