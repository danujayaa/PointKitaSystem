<?php

namespace App\Http\Controllers\Help;

use App\Http\Controllers\Controller;
use App\Models\Help\HelpArticle;
use App\Models\Help\HelpFaq;
use Illuminate\Http\Request;

class HelpController extends Controller
{
    /**
     * Halaman utama bantuan
     */
    public function index()
    {

        $popularArticles = HelpArticle::query()
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        $faqs = HelpFaq::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(10)
            ->get();

        return view('help.index', compact(
            'popularArticles',
            'faqs'
        ));
    }

    /**
     * Daftar artikel per kategori
     */
    // public function category(string $slug)
    // {
    //     $category = HelpCategory::where(
    //         'slug',
    //         $slug
    //     )->firstOrFail();

    //     $articles = HelpArticle::query()
    //         ->where(
    //             'help_category_id',
    //             $category->id
    //         )
    //         ->where(
    //             'is_published',
    //             true
    //         )
    //         ->latest()
    //         ->paginate(12);

    //     return view('help.category', compact(
    //         'category',
    //         'articles'
    //     ));
    // }

    /**
     * Detail artikel
     */
    // public function article(string $slug)
    // {
    //     $article = HelpArticle::query()
    //         ->where('slug', $slug)
    //         ->where('is_published', true)
    //         ->firstOrFail();

    //     $relatedArticles = HelpArticle::query()
    //         ->where(
    //             'help_category_id',
    //             $article->help_category_id
    //         )
    //         ->where('id', '!=', $article->id)
    //         ->where('is_published', true)
    //         ->take(5)
    //         ->get();

    //     return view('help.article', compact(
    //         'article',
    //         'relatedArticles'
    //     ));
    // }

    /**
     * Semua FAQ
     */
    public function faq()
    {
        $faqs = HelpFaq::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('help.faq', compact(
            'faqs'
        ));
    }

    /**
     * Pencarian bantuan
     */
    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $articles = HelpArticle::query()
            ->where('is_published', true)
            ->where(function ($query) use ($keyword) {

                $query->where(
                    'title',
                    'like',
                    "%{$keyword}%"
                )
                ->orWhere(
                    'content',
                    'like',
                    "%{$keyword}%"
                );
            })
            ->paginate(10);

        return view('help.search', compact(
            'articles',
            'keyword'
        ));
    }
}
