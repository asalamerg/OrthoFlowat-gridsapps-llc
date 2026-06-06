<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\BookingEvent;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Models\EventBooking;
use Illuminate\Http\Request;

class EventController extends AppBaseController
{
    public function getAllEvents()
    {
        try {
            $events = Event::with('category')->paginate(10);
            $events_resources = EventResource::collection($events)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('events', $events_resources),
                __('lang.api.retrieved', ['model' => __('events.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getAllEventDetails($id)
    {
        try {
            $event = Event::find($id);
            if (empty($event)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('events.singular')])
                );
            }
            return $this->sendResponse(
                new EventResource($event),
                __('lang.api.retrieved', ['model' => __('events.singular')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function bookingEvent(BookingEvent $request)
    {
        try {
            $request->validated();
            $eventBooking = EventBooking::create([
                'ticket_id' => uniqid(),
                'user_id' => $request->user_id,
                'event_id' => $request->event_id,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status
            ]);

            return $this->sendSuccess(__('lang.api.saved', ['model' => __('events.singular')]));
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
