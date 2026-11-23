<?php

namespace App\Http\Controllers\Help;

use App\Http\Controllers\Controller;
use App\Models\Help\HelpArticle;
use App\Services\Help\HelpService;
use Illuminate\Http\Request;

class HelpController extends Controller
{
    public function __construct(
        protected HelpService $helpService
    ) {}

    public function index(Request $request)
    {
        $data = $this->helpService->index($request);

        return view('help.index', $data);
    }

    public function article(Request $request, string $slug)
    {
        $businessTypeId = $this->helpService->currentBusinessTypeId();

        $article = HelpArticle::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->forBusinessType($businessTypeId)
            ->firstOrFail();

        $article->increment('views');
        $article->refresh();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'article' => [
                    'id'      => $article->id,
                    'title'   => $article->title,
                    'content' => $article->content,
                    'views'   => $article->views,
                ],
            ]);
        }

        return view('help.article', compact('article'));
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas pertanyaannya. Saya akan membantu Anda menemukan informasi yang sesuai di Pusat Bantuan PointKita.',
        ]);
    }
}
