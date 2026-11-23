<?php

namespace App\Services\Superadmin\Help;

use App\Models\Help\HelpFaq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HelpFaqService
{
    public function index(Request $request): array
    {
        $query = HelpFaq::query()
            ->orderBy('sort_order');

        if ($request->filled('q')) {
            $search = $request->input('q');

            $query->where(function ($faqQuery) use ($search) {
                $faqQuery
                    ->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%");
            });
        }

        $faqs = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return ['faqs' => $faqs];
    }

    public function store(array $data): HelpFaq
    {
        return DB::transaction(function () use ($data) {
            return HelpFaq::create([
                'question' => $data['question'],
                'answer' => $data['answer'],
                'sort_order' => $data['sort_order'] ?? 0,
            ]);
        });
    }

    public function update(HelpFaq $faq, array $data): HelpFaq
    {
        $faq->update([
            'question' => $data['question'],
            'answer' => $data['answer'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return $faq->refresh();
    }

    public function deactivate(
        HelpFaq $faq
    ): array {
        return DB::transaction(function () use ($faq) {
            $faq->update([
                'is_active' => false,
            ]);

            return [
                'updated' => true,
                'message' => 'FAQ berhasil dinonaktifkan'
            ];
        });
    }

    public function activate(
        HelpFaq $faq
    ): array {
        return DB::transaction(function () use ($faq) {
            $faq->update([
                'is_active' => true,
            ]);

            return [
                'updated' => true,
                'message' => 'FAQ berhasil diaktifkan kembali'
            ];
        });
    }
}
