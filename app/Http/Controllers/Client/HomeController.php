<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Page;

class HomeController extends Controller
{
    public function index()
    {
        // Show all published pages
        $pages = Page::where('status', Page::STATUS_PUBLISHED)
            ->orderBy('created_at', 'desc')
            ->paginate(10); // optional pagination

        return view('client.pages.index', compact('pages'));
    }

    public function show(Page $page)
    {
        // Route model binding with slug
        if ($page->status !== Page::STATUS_PUBLISHED) {
            abort(404);
        }

        return view('client.pages.show', compact('page'));
    }
}
