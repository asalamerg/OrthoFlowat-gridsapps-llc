<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\UnitResource;
use App\Models\EBook\Book;
use App\Models\EBook\Unit;
use Illuminate\Http\Request;


class UnitAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $book_id = $request->input('book_id');

            if (!Book::find($book_id))
                return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.book')]));

            $units = Unit::with(['book.level', 'book.school_class', 'book.semester'])
                ->where('book_id', $book_id)
                ->orderby('sort', 'asc')
                ->paginate(env('BACKEND_PAGINATION'));
            $units_resources = UnitResource::collection($units)->response()->getData(true);


            return $this->sendResponse($this->formatDataAPI('units', $units_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $unit = Unit::with(['book.level', 'book.school_class', 'book.semester'])->find($id);

            if (!$unit)
                return $this->sendError(trans('backend.api.not_found'));

            $unit_resources = new UnitResource($unit);
            return $this->sendResponse(
                $unit_resources,
                __('lang.api.retrieved', ['model' => __('units.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
