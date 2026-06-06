<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\EventCalendarCategoryResource;
use App\Models\EventCalendar;

class EventCalendarController extends AppBaseController
{
    public function getEventCalendars()
    {
        try {
            $eventCalendars = EventCalendar::paginate(10);
            $eventCalendars_resources = EventCalendarCategoryResource::collection($eventCalendars)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('eventCalendars', $eventCalendars_resources),
                __('lang.api.retrieved', ['model' => __('eventCalendars.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getEventCalendarDetails($id)
    {
        try {
            $event = EventCalendar::find($id);

            if (empty($event)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('eventCalendars.singular')])
                );
            }
            return $this->sendResponse(
                new EventCalendarCategoryResource($event),
                __('lang.api.retrieved', ['model' => __('eventCalendars.singular')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
