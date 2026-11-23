<?php

namespace App\Services\Page;

use App\Models\Core\PageSection;
use Illuminate\Support\Facades\Cache;

class SidebarMenuService
{
    public function getMenu(string $panel)
    {
        return Cache::remember(
            "sidebar_menu:{$panel}",
            now()->addHour(),
            function () use ($panel) {
                $activePages = function ($query) use ($panel) {
                    $query->where('is_active', true)
                        ->where('panel', $panel);
                };

                return PageSection::query()
                    ->where('is_active', true)
                    ->whereHas('pages', $activePages)
                    ->with([
                        'pages' => function ($query) use ($activePages) {
                            $activePages($query);

                            $query->orderBy('sort_order')
                                ->with([
                                    'children' => function ($query) use ($activePages) {
                                        $activePages($query);
                                        $query->orderBy('sort_order');
                                    },
                                ]);
                        },
                    ])
                    ->orderBy('sort_order')
                    ->get();
            }
        );
    }

    public function clearMenuCache(): void
    {
        Cache::forget('sidebar_menu:user');
        Cache::forget('sidebar_menu:superadmin');
    }
}
