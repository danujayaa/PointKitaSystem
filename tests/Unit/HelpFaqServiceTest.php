<?php

use App\Models\Help\HelpFaq;
use App\Services\Superadmin\Help\HelpFaqService;
use Illuminate\Http\Request;

it('index mengembalikan faq terurut sort_order', function () {
    HelpFaq::factory()->create(['sort_order' => 2, 'question' => 'B']);
    HelpFaq::factory()->create(['sort_order' => 1, 'question' => 'A']);

    $result = app(HelpFaqService::class)->index(new Request());

    expect($result['faqs']->first()->question)->toBe('A');
});

it('index memfilter by search', function () {
    HelpFaq::factory()->create(['question' => 'Cara reset password']);
    HelpFaq::factory()->create(['question' => 'Cara tambah produk']);

    $request = new Request(['q' => 'password']);
    $result = app(HelpFaqService::class)->index($request);

    expect($result['faqs'])->toHaveCount(1);
});

it('store membuat faq baru', function () {
    $faq = app(HelpFaqService::class)->store([
        'question' => 'Apa itu PointKita?',
        'answer'   => 'Aplikasi POS.',
        'sort_order' => 1,
    ]);

    expect($faq->question)->toBe('Apa itu PointKita?');
    expect($faq->sort_order)->toBe(1);
});

it('update mengubah faq', function () {
    $faq = HelpFaq::factory()->create(['question' => 'Lama']);

    $updated = app(HelpFaqService::class)->update($faq, [
        'question' => 'Baru',
        'answer'   => 'Jawaban',
    ]);

    expect($updated->question)->toBe('Baru');
});

it('deactivate & activate mengubah is_active', function () {
    $faq = HelpFaq::factory()->create(['is_active' => true]);
    $service = app(HelpFaqService::class);

    $service->deactivate($faq);
    expect($faq->fresh()->is_active)->toBeFalse();

    $service->activate($faq);
    expect($faq->fresh()->is_active)->toBeTrue();
});
