<?php

namespace App\Http\Controllers\Admin\Cards;

use App\Http\Controllers\Controller;

use App\Models\Card;

use App\Models\Project;
use Illuminate\Http\Request;


class CardController extends Controller
{
    public function store(Request $request, $projectId, $columnId)
    {
        $card = Card::create([
            'title' => $request->title,
            'description' => $request->description,
            'list_column_id' => $columnId,
            'position' => $request->position ?? 0,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'priority' => $request->priority,
            'assigned_to' => $request->assigned_to
        ]);

        return response()->json($card);
    }

    public function update(Request $request,Project $project, Card $card)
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

        return response()->json($card);
    }

    public function destroy(Project $project,Card $card)
    {
        $card->delete();
        return response()->json(['success' => true]);
    }
}
