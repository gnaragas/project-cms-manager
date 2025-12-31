<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
      public function index()
      {
            $projects = Project::all();
            return view('projects.index', compact('projects'));
      }

      public function create()
      {
            return view('projects.create');
      }

      public function store(Request $request)
      {
            $request->validate([
                  'name' => 'required|unique:projects,name',
                  'description' => 'nullable|string',
            ]);

            Project::create([
                  'name' => $request->name,
                  'slug' => \Str::slug($request->name),
                  'description' => $request->description,
                  'created_by' => auth()->id(),
            ]);

            return redirect()->route('projects.index')->with('success', 'Project created.');
      }

      public function edit(Project $project)
      {
            return view('projects.edit', compact('project'));
      }

      public function update(Request $request, Project $project)
      {
            $request->validate([
                  'name' => 'required|unique:projects,name,' . $project->id,
                  'description' => 'nullable|string',
            ]);

            $project->update([
                  'name' => $request->name,
                  'slug' => \Str::slug($request->name),
                  'description' => $request->description,
            ]);

            return redirect()->route('projects.index')->with('success', 'Project updated.');
      }

      public function destroy(Project $project)
      {
            $project->delete();
            return redirect()->route('projects.index')->with('success', 'Project deleted.');
      }
}
