<?php

namespace App\Http\Controllers\API\Projects;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\BoardResource;
use App\Http\Resources\ListColumnResource;
use App\Models\Board;
use App\Models\ListColumn;
use App\Models\Project;
use Illuminate\Http\Request;

class ListColumnController  extends AppBaseController
{
    public function store(Request $request, Board $board)
    {
        $column = $board->lists()->create($request->only('title', 'position'));
        return $this->sendResponse(new ListColumnResource($column), 'Column created successfully');
    }

    public function update(Request $request,Board $board, ListColumn $column)
    {
        $column->update($request->only('title', 'position'));
        return $this->sendResponse(new ListColumnResource($column), 'Column updated successfully');
    }

    public function destroy(Board $board,ListColumn $column)
    {
        $column->delete();
        return $this->sendSuccess('Column deleted successfully');
    }
}
