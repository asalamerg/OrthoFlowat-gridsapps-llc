<?php

namespace App\Http\Controllers\API\Projects;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\BoardResource;
use App\Http\Resources\CardResource;
use App\Http\Resources\ListColumnResource;
use App\Models\Board;
use App\Models\Card;
use App\Models\ListColumn;
use App\Models\Project;
use Illuminate\Http\Request;

class CardController  extends AppBaseController
{
    public function store(Request $request, ListColumn $column)
    {
        $card = $column->cards()->create($request->only(
            'title',
            'description',
            'position',
            'due_date',
            'status',
            'priority',
            'assigned_to'
        ));
        return $this->sendResponse(new CardResource($card), 'Card created successfully');
    }

    public function show(ListColumn $column, Card $card)
    {
        return $this->sendResponse(new CardResource($card->load('comments')), 'Card retrieved successfully');
    }


    public function update(Request $request,ListColumn $column, Card $card)
    {
        $card->update($request->only(
            'title',
            'description',
            'position',
            'due_date',
            'status',
            'priority',
            'assigned_to'
        ));
        return $this->sendResponse(new CardResource($card), 'Card updated successfully');
    }

    public function destroy(ListColumn $column,Card $card)
    {
        $card->delete();
        return $this->sendSuccess('Card deleted successfully');
    }
}
