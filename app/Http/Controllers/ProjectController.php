<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function technologies()
    {
        return $this->belongsToMany(Technology::class);
    }

    public function details($id)
    {
        $project = Project::with('technologies')->find($id);
        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        return response()->json([
            'id' => $project->id,
            'name' => $project->name,
            'link' => $project->link,
            'description' => $project->description,
            'technologies' => $project->technologies->pluck('name')->join(', '),
            'thumbnail' => $project->thumbnails,
        ]);
    }

    public function index()
    {
        $projects = Project::with('technologies')->get();
        $technologies = Technology::all();
        return view('projects.index', compact('projects', 'technologies'));
    }
    public function addProject()
    {
        return view('admin.projects.add');
    }

}
