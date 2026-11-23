<?php

use App\Models\Core\BusinessType;
use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Help\HelpArticle;
use App\Models\Help\HelpFaq;
use App\Models\Help\HelpVideo;
use App\Services\Help\HelpService;
use Illuminate\Http\Request;

it('index memfilter by business type', function () {
    $store = Store::factory()->create();
    $store->businessType()->associate(BusinessType::factory()->create(['slug' => 'restoran']))->save();

    $member = StoreMember::factory()->create(['store_id' => $store->id]);
    $this->actingAs($member->user);

    HelpFaq::factory()->create(['business_type_id' => $store->business_type_id]);
    HelpFaq::factory()->create(['business_type_id' => null]);   // global

    $result = app(HelpService::class)->index(new Request());

    expect($result['faqs'])->toHaveCount(2);
});

it('index memfilter by search', function () {
    $store = Store::factory()->create();
    $member = StoreMember::factory()->create(['store_id' => $store->id]);
    $this->actingAs($member->user);

    HelpFaq::factory()->create(['question' => 'Cara reset password']);
    HelpFaq::factory()->create(['question' => 'Cara tambah produk']);

    $result = app(HelpService::class)->index(new Request(['q' => 'password']));

    expect($result['faqs'])->toHaveCount(1);
});
