<?php

namespace App\Http\Controllers\Admin\Boards;

use App\DataTables\Admin\BoardDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Boards\CreateBoardRequest;
use App\Http\Requests\Admin\Boards\UpdateBoardRequest;
use App\Models\Board;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class BoardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_boards|create_boards|update_boards|delete_boards', ['only' => ['index']]);
        $this->middleware('permission:create_boards', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_boards', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_boards', ['only' => ['destroy']]);
        if (!(\request('project_id') && Project::find(\request('project_id'))))
            abort(404);
    }

    public function index(BoardDataTable $boardDataTable)
    {
        $project_id = request('project_id');
        $project = Project::find($project_id);
        return $boardDataTable->render('admin.boards.index', compact('project'));
    }

    public function create()
    {
        return view('admin.boards.create');
    }

    public function store(CreateBoardRequest $request)
    {
        try {
            DB::beginTransaction();

            $board = Board::create($request->except('_token'));

            Alert::success(trans('boards.plural'), __('lang.added_successfully'));

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('boards.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function show($id)
    {
        $board = Board::where('project_id', request('project_id'))->find($id);

        if (!$board) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('boards.index'));
        }
        $board->load(['lists.cards']);
        $boardData = $board->lists->map(function ($col) {
            return [
                'id' => '_' . $col->id,
                'title' => $col->title,
                'class' => 'bg-primary',
                'item' => $col->cards->map(function ($card) {
                    return [
                        'id' => '_' . $card->id,
                        'title' => $card->title,
                    ];
                })->toArray(),
            ];
        })->toArray();

        $project=$board->project;
        return view('admin.boards.view', compact('project','board', 'boardData'));
    }

    public function edit($id)
    {
        $board = Board::where('project_id', request('project_id'))->find($id);

        if (!$board) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('boards.index'));
        }

        return view('admin.boards.edit', compact('board'));
    }

    public function update($id, UpdateBoardRequest $request)
    {
        try {
            DB::beginTransaction();

            $board = Board::find($id);

            if (!$board) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $board->fill($request->except('_token'))->save();

            Alert::success(trans('boards.plural'), __('lang.updated_successfully'));

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('boards.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $board = Board::find($id);
            $board->delete();

            DB::commit();
            Alert::success(trans('boards.plural'), __('lang.deleted_successfully'));
            return redirect()->route('boards.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error(trans('boards.plural'), $th->getMessage());
            return redirect()->back();
        }
    }

    // for apis
    public function storeAPI(Request $request, $projectId)
    {
        $board = Board::create([
            'name' => $request->name,
            'project_id' => $projectId
        ]);
        return response()->json($board);
    }

    public function updateAPI(Request $request, Board $board)
    {
        $board->update(['name' => $request->name]);
        return response()->json($board);
    }

    public function destroyAPI(Board $board)
    {
        $board->delete();
        return response()->json(['success' => true]);
    }
}
