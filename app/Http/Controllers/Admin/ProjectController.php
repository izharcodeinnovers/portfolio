<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('order')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'results' => 'nullable|string',
            'technologies' => 'nullable|string',
            'emoji' => 'nullable|string|max:5',
            'order' => 'nullable|integer',
        ]);

        $data['technologies'] = array_filter(array_map('trim', explode(',', $request->input('technologies',''))));

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success','Project created.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'results' => 'nullable|string',
            'technologies' => 'nullable|string',
            'emoji' => 'nullable|string|max:5',
            'order' => 'nullable|integer',
        ]);

        $data['technologies'] = array_filter(array_map('trim', explode(',', $request->input('technologies',''))));

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success','Project updated.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return back()->with('success','Project deleted.');
    }
}
