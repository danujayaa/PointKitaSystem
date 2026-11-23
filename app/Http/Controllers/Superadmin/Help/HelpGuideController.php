<?php

namespace App\Http\Controllers\Superadmin\Help;

use App\Http\Controllers\Controller;
use App\Models\Help\HelpArticle;
use App\Models\Help\HelpVideo;
use App\Services\Superadmin\Help\HelpGuideService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HelpGuideController extends Controller
{
    public function __construct(
        protected HelpGuideService $guideService
    ) {}

    public function index()
    {
        $articles = $this->guideService->getArticles();
        $videos = $this->guideService->getVideos();

        return view(
            'superadmin.help.guides.index',
            compact('articles', 'videos')
        );
    }

    public function store(Request $request)
    {
        $type = $request->validate([
            'type' => ['required', Rule::in(['article', 'video'])],
        ])['type'];

        if ($type === 'article') {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'content' => ['required', 'string'],
            ]);

            $this->guideService->storeArticle($data);
        } else {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'category' => ['nullable', 'string', 'max:255'],
                'video_url' => ['required', 'url', 'max:255'],
                'duration' => ['nullable', 'integer', 'min:0'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
                'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ]);

            $this->guideService->storeVideo(
                $data,
                $request->file('thumbnail')
            );
        }

        return back()->with('success', 'Panduan berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        string $type,
        string $id
    ) {
        abort_unless(in_array($type, ['article', 'video']), 404);

        if ($type === 'article') {
            $article = HelpArticle::findOrFail($id);

            $data = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'content' => ['required', 'string'],
            ]);

            $this->guideService->updateArticle($article, $data);
        } else {
            $video = HelpVideo::findOrFail($id);

            $data = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'category' => ['nullable', 'string', 'max:255'],
                'video_url' => ['required', 'url', 'max:255'],
                'duration' => ['nullable', 'integer', 'min:0'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
                'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ]);

            $this->guideService->updateVideo(
                $video,
                $data,
                $request->file('thumbnail')
            );
        }

        return back()->with('success', 'Panduan berhasil diperbarui.');
    }

    public function toggle(string $type, string $id)
    {
        abort_unless(in_array($type, ['article', 'video']), 404);

        $this->guideService->toggle($type, $id);

        return back()->with('success', 'Status panduan berhasil diubah.');
    }
}
