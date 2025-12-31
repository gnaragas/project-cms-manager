<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
      public function index(Project $project)
      {
            $clients = $project->clients()->get();
            return view('clients.index', compact('project', 'clients'));
      }

      public function store(Request $request, Project $project)
      {
            $request->validate([
                  'name' => 'required|string',
                  'email' => 'nullable|email',
                  'phone' => 'nullable|string',
            ]);

            $slug = \Str::slug($request->name);
            $folder = "projects/{$project->slug}/clients/{$slug}";
            Storage::makeDirectory($folder);

            $client = $project->clients()->create([
                  'name' => $request->name,
                  'slug' => $slug,
                  'email' => $request->email,
                  'phone' => $request->phone,
                  'folder_path' => $folder,
            ]);

            // Optionally, create basic files
            Storage::put("$folder/index.blade.php", "<h1>{$client->name}</h1>");

            return redirect()->route('project.clients.index', $project)->with('success', 'Client created.');
      }

      public function update(Request $request, Project $project, Client $client)
      {
            $request->validate([
                  'name' => 'required|string',
                  'email' => 'nullable|email',
                  'phone' => 'nullable|string',
            ]);

            $client->update($request->only('name', 'email', 'phone'));

            return redirect()->route('project.clients.index', $project)->with('success', 'Client updated.');
      }

      public function destroy(Project $project, Client $client)
      {
            Storage::deleteDirectory($client->folder_path);
            $client->delete();

            return redirect()->route('project.clients.index', $project)->with('success', 'Client deleted.');
      }
}
