<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
      public function index(Project $project)
      {
            $media = $project->media()->get();
            return view('media.index', compact('project', 'media'));
      }

      public function store(Request $request, Project $project)
      {
            $request->validate([
                  'file' => 'required|file|mimes:jpg,png,jpeg,gif,mp4,mov,avi',
            ]);

            $file = $request->file('file');
            $path = $file->store("projects/{$project->slug}/media");

            $project->media()->create([
                  'type' => in_array($file->extension(), ['mp4', 'mov', 'avi']) ? 'video' : 'image',
                  'path' => $path,
                  'mime_type' => $file->getMimeType(),
                  'size' => $file->getSize(),
            ]);

            return redirect()->route('project.media.index', $project)->with('success', 'File uploaded.');
      }

      public function destroy(Project $project, Media $media)
      {
            Storage::delete($media->path);
            $media->delete();

            return redirect()->route('project.media.index', $project)->with('success', 'File deleted.');
      }
}
