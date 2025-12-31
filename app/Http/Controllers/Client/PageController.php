<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Page;

class PageController extends Controller
{
      public function index()
      {
            $pages = Page::where('status', 'published')->paginate(10);
            return view('client.pages.index', compact('pages'));
      }

      public function show(Page $page)
      {
            if ($page->status !== 'published') {
                  abort(404);
            }
            return view('client.pages.show', compact('page'));
      }
}
