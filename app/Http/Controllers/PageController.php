<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Project;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Project $project)
    {
        $pages = $project->pages()->get();
        return view('pages.index', compact('project', 'pages'));
    }

    public function create(Project $project)
    {
        return view('pages.create', compact('project'));
    }

    public function store(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
        ]);

        $project->pages()->create([
            'title' => $request->title,
            'slug' => \Str::slug($request->title),
            'content' => $request->content,
            'status' => 'draft',
        ]);

        return redirect()->route('pages.index', $project)->with('success', 'Page created.');
    }

    public function edit(Project $project, Page $page)
    {
        return view('pages.edit', compact('project', 'page'));
    }

    public function update(Request $request, Project $project, Page $page)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
        ]);

        $page->update([
            'title' => $request->title,
            'slug' => \Str::slug($request->title),
            'content' => $request->content,
        ]);

        return redirect()->route('pages.index', $project)->with('success', 'Page updated.');
    }

    public function destroy(Project $project, Page $page)
    {
        $page->delete();
        return redirect()->route('pages.index', $project)->with('success', 'Page deleted.');
    }
}
