<?php

namespace App\Services\Page;

use App\Models\Core\Page;
use Illuminate\Support\Facades\DB;

class PageService
{

    public function create(array $data): Page
    {
        $page = DB::transaction(function () use ($data) {
            return Page::create([
                'section_id' => $data['section_id'],
                'panel' => $data['panel'] ?? 'user',
                'parent_id' => $data['parent_id'] ?? null,
                'name' => $data['name'],
                'route_name' => $data['route_name'] ?? null,
                'icon' => $data['icon'] ?? null,
                'badge_type' => $data['badge_type'] ?? null,
                'sort_order' => $data['sort_order'] ?? 0,
            ]);
        });

        // Bersihkan cache setelah transaksi berhasil
        app(SidebarMenuService::class)->clearMenuCache();

        return $page;
    }

    public function update(Page $page, array $data): array
    {
        $result = DB::transaction(function () use ($page, $data) {
            // Cegah halaman menjadi parent bagi dirinya sendiri
            if (
                isset($data['parent_id']) &&
                $data['parent_id'] === $page->id
            ) {
                return [
                    'updated' => false,
                    'message' => 'Halaman tidak dapat menjadi parent untuk dirinya sendiri.',
                ];
            }

            $updateData = [
                'section_id' => $data['section_id'],
                'panel' => $data['panel'] ?? 'user',
                'parent_id' => $data['parent_id'] ?? null,
                'name' => $data['name'],
                'route_name' => $data['route_name'] ?? null,
                'icon' => $data['icon'] ?? null,
                'badge_type' => $data['badge_type'] ?? null,
                'sort_order' => $data['sort_order'] ?? 0,
            ];

            $updated = $page->update($updateData);

            return [
                'updated' => $updated,
                'message' => $updated
                    ? 'Halaman berhasil diperbarui.'
                    : 'Tidak ada perubahan pada halaman.',
            ];
        });

        // Bersihkan cache hanya jika ada perubahan
        if ($result['updated']) {
            app(SidebarMenuService::class)->clearMenuCache();
        }

        return $result;
    }
}
