<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ProjectPermission
{
      public function handle(Request $request, Closure $next, string $permission)
      {
            $projectId = $request->route('project');

            if (!$projectId || !$request->user()) {
                  abort(403);
            }

            if (!$request->user()->hasPermission($permission, $projectId)) {
                  abort(403, 'Unauthorized');
            }

            return $next($request);
      }
}
