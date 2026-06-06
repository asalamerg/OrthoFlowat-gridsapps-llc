<?php

namespace App\Http\Controllers\API\Projects;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\BoardResource;
use App\Models\Board;
use App\Models\Project;
use Illuminate\Http\Request;

class BoardController extends AppBaseController
{
    public function index(Project $project)
    {
        $boards = BoardResource::collection($project->boards);
        return $this->sendResponse($boards, 'Boards retrieved successfully');
    }

    public function store(Request $request, Project $project)
    {
        $board = $project->boards()->create($request->only('name', 'description'));
        return $this->sendResponse(new BoardResource($board), 'Board created successfully');
    }

    public function show(Project $project, Board $board)
    {
        return $this->sendResponse(new BoardResource($board->load('lists.cards')), 'Board retrieved successfully');
    }

    public function update(Request $request, Project $project, Board $board)
    {
        $board->update($request->only('name', 'description'));
        return $this->sendResponse(new BoardResource($board), 'Board updated successfully');
    }

    public function destroy(Project $project, Board $board)
    {
        $board->delete();
        return $this->sendSuccess('Board deleted successfully');
    }
}
