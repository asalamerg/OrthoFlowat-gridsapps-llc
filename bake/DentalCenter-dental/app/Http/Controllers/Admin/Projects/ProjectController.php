<?php

namespace App\Http\Controllers\Admin\Projects;

use App\DataTables\Admin\ProjectDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projects\CreateProjectRequest;
use App\Http\Requests\Admin\Projects\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_projects|create_projects|update_projects|delete_projects', ['only' => ['index']]);
        $this->middleware('permission:create_projects', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_projects', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_projects', ['only' => ['destroy']]);
    }

    public function index(ProjectDataTable $projectDataTable)
    {
        return $projectDataTable->render('admin.projects.index');
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(CreateProjectRequest $request)
    {
        try {
            DB::beginTransaction();

            $project = Project::create($request->except('_token'));

            Alert::success(trans('projects.plural'), __('lang.added_successfully'));

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('projects.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $project = Project::find($id);

        if (!$project) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('projects.index'));
        }

        return view('admin.projects.edit', compact('project'));
    }

    public function update($id, UpdateProjectRequest $request)
    {
        try {
            DB::beginTransaction();

            $project = Project::find($id);

            if (!$project) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $project->fill($request->except('_token'))->save();

            Alert::success(trans('projects.plural'), __('lang.updated_successfully'));

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('projects.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $project = Project::find($id);
            $project->delete();

            DB::commit();
            Alert::success(trans('projects.plural'), __('lang.deleted_successfully'));
            return redirect()->route('projects.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error(trans('projects.plural'), $th->getMessage());
            return redirect()->back();
        }
    }
}
