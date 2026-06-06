<?php

namespace App\Http\Controllers\API\Projects;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\BoardResource;
use App\Http\Resources\ProjectResource;
use App\Models\Board;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController  extends AppBaseController
{
    public function index()
    {
        $projects = ProjectResource::collection(Project::with('boards')->where('user_id', auth()->id())->get());
        return $this->sendResponse($projects, 'Projects retrieved successfully');
    }

    public function store(Request $request)
    {
        $data = $request->only('name', 'description');
        $data['user_id'] =   auth()->id();
        $project = Project::create($data);
        return $this->sendResponse(new ProjectResource($project), 'Project created successfully');
    }

    public function show(Project $project)
    {
        return $this->sendResponse(new ProjectResource($project->load('boards')), 'Project retrieved successfully');
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->only('name', 'description'));
        return $this->sendResponse(new ProjectResource($project), 'Project updated successfully');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return $this->sendSuccess('Project deleted successfully');
    }
}
