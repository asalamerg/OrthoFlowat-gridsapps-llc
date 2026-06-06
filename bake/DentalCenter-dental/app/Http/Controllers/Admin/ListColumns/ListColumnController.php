<?php

namespace App\Http\Controllers\Admin\ListColumns;

use App\DataTables\Admin\BoardDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Boards\CreateBoardRequest;
use App\Http\Requests\Admin\Boards\UpdateBoardRequest;
use App\Models\Board;
use App\Models\ListColumn;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class ListColumnController extends Controller
{
    public function store(Request $request, $projectId, $boardId)
    {
        $column = ListColumn::create([
            'title' => $request->title,
            'board_id' => $boardId,
            'position' => $request->position ?? 0
        ]);

        return response()->json($column);
    }

    public function update(Request $request, Project $project, ListColumn $column)
    {
        $column->update($request->only('title', 'position'));
        return response()->json($column);
    }

    public function destroy(Project $project,ListColumn $column)
    {
        $column->delete();
        return response()->json(['success' => true]);
    }
}
