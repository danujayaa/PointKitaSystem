<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\PageRequest;
use App\Models\Core\Page;
use App\Models\Core\PageSection;
use App\Services\Page\PageService;

class PageController extends Controller
{

    public function __construct(
        protected PageService $pageService,
    ) {}

    public function index()
    {
        $pageSections = PageSection::with([
            'pages' => function ($query) {
                $query->whereNull('parent_id')
                    ->orderBy('sort_order');
            },
            'pages.children' => function ($query) {
                $query->orderBy('sort_order');
            },
        ])
            ->orderBy('sort_order')
            ->get();

        return view('superadmin.page.index', compact('pageSections'));
    }

    public function store(PageRequest $request)
    {
        $this->pageService->create($request->validated());

        return redirect()->route('superadmin.page.index')->with('success', 'Halaman berhasil ditambahkan');
    }

    public function update(PageRequest $request, Page $page)
    {
        $result = $this->pageService->update(
            $page,
            $request->validated()
        );

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }
}
