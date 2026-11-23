<?php

namespace App\Http\Controllers\Superadmin\Help;

use App\Http\Controllers\Controller;
use App\Models\Help\HelpFaq;
use App\Services\Superadmin\Help\HelpFaqService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HelpFaqController extends Controller
{
    public function __construct(
        protected HelpFaqService $faqService
    ) {}

    public function index(Request $request)
    {
        $faqs = $this->faqService->index($request);

        return view('superadmin.help.faqs.index', $faqs);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $this->faqService->store($data);

        return back()->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function update(Request $request, HelpFaq $faq)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $this->faqService->update($faq, $data);

        return back()->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(HelpFaq $faq)
    {
        $result = $this->faqService->deactivate($faq);

        return back()->with(
            $result['updated']
                ? 'success'
                : 'info',
            $result['message']
        );
    }
    public function activate(HelpFaq $faq)
    {
        $result = $this->faqService->activate($faq);

        return back()->with(
            $result['updated']
                ? 'success'
                : 'info',
            $result['message']
        );
    }
}
