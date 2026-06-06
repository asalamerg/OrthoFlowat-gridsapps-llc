<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;


class TestimonialController extends AppBaseController
{
    public function getAllTestimonials()
    {
        try {
            $query = Testimonial::approved()->with(['service', 'doctor', 'patient']);

            if (request()->has('service_id')) {
                $query->where('service_id', request('service_id'));
            }

            if (request()->has('doctor_id')) {
                $query->where('doctor_id', request('doctor_id'));
            }

            if (request()->has('featured')) {
                $query->featured();
            }

            $testimonials = $query->paginate(10);
            $testimonials_resources = TestimonialResource::collection($testimonials)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('testimonials', $testimonials_resources),
                __('lang.api.retrieved', ['model' => __('testimonials.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getFeaturedTestimonials()
    {
        try {
            $testimonials = Testimonial::approved()->featured()->with(['service', 'doctor', 'patient'])->latest()->take(5)->get();
            
            return $this->sendResponse(
                TestimonialResource::collection($testimonials),
                __('lang.api.retrieved', ['model' => __('testimonials.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getTestimonialDetails($id)
    {
        try {
            /** @var  Testimonial $page */
            $page = Testimonial::approved()->with(['service', 'doctor', 'patient'])->find($id);

            if (empty($page)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('testimonials.singular')])
                );
            }
            return $this->sendResponse(
                new TestimonialResource($page),
                __('lang.api.retrieved', ['model' => __('testimonials.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
