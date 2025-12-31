<h1>All Pages</h1>
<ul>
    @foreach ($pages as $page)
        <li>
            <a href="{{ route('pages.show', $page->slug) }}">{{ $page->title }}</a>
        </li>
    @endforeach
</ul>

{{ $pages->links() }}
