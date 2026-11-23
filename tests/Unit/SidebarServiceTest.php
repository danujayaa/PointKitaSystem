<?php

use App\Models\Core\Page;
use App\Models\Core\PageSection;
use App\Services\Page\SidebarMenuService;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    Cache::flush();
});

it('getMenu mengembalikan section dengan page aktif sesuai panel', function () {
    $section = PageSection::factory()->create(['is_active' => true]);

    Page::factory()->create([
        'section_id' => $section->id,
        'panel'      => 'user',
        'is_active'  => true,
        'parent_id'  => null,
    ]);
    Page::factory()->create([
        'section_id' => $section->id,
        'panel'      => 'superadmin',
        'is_active'  => true,
    ]);

    $menu = app(SidebarMenuService::class)->getMenu('user');

    expect($menu)->toHaveCount(1);
    expect($menu->first()->pages)->toHaveCount(1);
});

it('getMenu menyertakan children yang aktif', function () {
    $section = PageSection::factory()->create(['is_active' => true]);
    $parent = Page::factory()->create([
        'section_id' => $section->id,
        'panel'      => 'user',
        'is_active'  => true,
    ]);

    Page::factory()->create([
        'section_id' => $section->id,
        'parent_id'  => $parent->id,
        'panel'      => 'user',
        'is_active'  => true,
    ]);
    Page::factory()->create([
        'section_id' => $section->id,
        'parent_id'  => $parent->id,
        'panel'      => 'user',
        'is_active'  => false,
    ]);

    $menu = app(SidebarMenuService::class)->getMenu('user');

    expect($menu->first()->pages->first()->children)->toHaveCount(1);
});

it('getMenu cache hasilnya', function () {
    PageSection::factory()->create(['is_active' => true]);

    $service = app(SidebarMenuService::class);
    $first = $service->getMenu('user');

    // Tambah section baru — tidak boleh muncul karena cache
    PageSection::factory()->create(['is_active' => true]);

    $second = $service->getMenu('user');

    expect($second->count())->toBe($first->count());
});

it('clearMenuCache menghapus cache user & superadmin', function () {
    Cache::put('sidebar_menu:user', 'x', 3600);
    Cache::put('sidebar_menu:superadmin', 'y', 3600);

    app(SidebarMenuService::class)->clearMenuCache();

    expect(Cache::has('sidebar_menu:user'))->toBeFalse();
    expect(Cache::has('sidebar_menu:superadmin'))->toBeFalse();
});
