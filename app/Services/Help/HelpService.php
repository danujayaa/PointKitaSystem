<?php

namespace App\Services\Help;

use App\Models\Help\HelpArticle;
use App\Models\Help\HelpFaq;
use App\Models\Help\HelpVideo;
use App\Traits\HasCurrentStore;
use Illuminate\Http\Request;

class HelpService
{
    use HasCurrentStore;

    /**
     * Data utama halaman bantuan — filter by tipe bisnis.
     */
    public function index(Request $request): array
    {
        $search = trim($request->input('q', ''));

        // Ambil business_type_id dari toko aktif
        $businessTypeId = $this->currentBusinessTypeId();

        $faqs = HelpFaq::query()
            ->where('is_active', true)
            ->forBusinessType($businessTypeId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->get();

        $videos = HelpVideo::query()
            ->where('is_active', true)
            ->forBusinessType($businessTypeId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->get();

        $articles = HelpArticle::query()
            ->where('is_active', true)
            ->forBusinessType($businessTypeId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->get();

        return [
            'faqs'          => $faqs,
            'videos'        => $videos,
            'articles'      => $articles,
            'search'        => $search,
            'businessTypeId' => $businessTypeId,
        ];
    }

    public function currentBusinessTypeId(): ?string
    {
        try {
            $member = $this->currentStoreMember();
            return $member->store?->business_type_id;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
