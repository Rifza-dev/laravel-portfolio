<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.add', compact('projects'));
    }

    public function store(Request $request)
    {
        $data = $request->except('thumbnail');

        if ($request->hasFile('thumbnail')) {
            $paths = [];

            foreach ($request->file('thumbnail') as $file) {
                // Save to 'uploads' folder in public disk
                $paths[] = $file->store('uploads', 'public');
            }

            $data['thumbnails'] = $paths; // Save array directly
        }
        Project::create($data);

        return redirect()->back()->with('success', 'Project created successfully!');
    }


    public function edit(Project $project)
    {
        $projects = Project::latest()->get();
        return view('admin.projects.add', compact('project', 'projects'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->except('thumbnail');
        if ($request->hasFile('thumbnail')) {
            $paths = [];

            foreach ($request->file('thumbnail') as $file) {
                // Save to 'uploads' folder in public disk
                $paths[] = $file->store('uploads', 'public');
            }
            $data['thumbnails'] = $paths;
        }
        $project->update($data);
        $projects = Project::latest()->get();
        return view('admin.projects.add', compact('projects', 'projects'));
    }

    public function destroy(Project $project)
    {
        foreach (json_decode($project->thumbnails ?? '[]', true) as $image) {
            Storage::disk('uploads')->delete($image);
        }

        $project->delete();

        return redirect()->back()->with('success', 'Project deleted!');
    }
}
