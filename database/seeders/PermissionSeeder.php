<?php

namespace Database\Seeders;

use App\Models\Core\Page;
use App\Models\Core\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Definisi permission → route_name halaman
        |--------------------------------------------------------------------------
        | action_name => [label, route_name]
        |
        | route_name HARUS match dengan yang ada di PageSeeder.
        | Hanya page dengan panel = 'user' yang relevan.
        */
        $definitions = [
            'product.manage'            => ['Kelola Produk',            'product.index'],
            'product.variant.manage'    => ['Kelola Pilihan Varian',    'product.index'],
            'product.modifier.manage'   => ['Kelola Tambahan',          'product.index'],
            'inventory.manage'          => ['Kelola Item Inventori',    'inventory.index'],
            'inventory.stock.adjust'    => ['Kelola Stok',              'inventory.index'],
            'inventory.category.manage' => ['Kelola Kategori',          'inventory-settings.index'],
            'inventory.unit.manage'     => ['Kelola Satuan',            'inventory-settings.index'],
            'purchase.order.create'     => ['Buat Purchase Order',      'purchase-order.index'],
            'purchase.order.update'     => ['Ubah Purchase Order',      'purchase-order.index'],
            'purchase.order.delete'     => ['Hapus Purchase Order',     'purchase-order.index'],
            'goods.receipt.create'      => ['Buat Penerimaan Barang',   'goods-receipt.index'],
            'stock.opname.create'       => ['Buat Stock Opname',        'stock-opname.index'],
            'stock.opname.approve'      => ['Setujui Stock Opname',     'stock-opname.index'],
            'supplier.manage'           => ['Kelola Supplier',          'supplier.index'],
            'customer.manage'           => ['Kelola Pelanggan',         'customer.index'],
            'employee.manage'           => ['Kelola Karyawan',          'employee.index'],
            'dining.manage'             => ['Kelola Meja & Area',       'dining.index'],
            'promotion.manage'          => ['Kelola Promosi',           'promotion.index'],
        ];

        // Kumpulkan action yang valid di definitions
        $validActions = array_keys($definitions);

        foreach ($definitions as $action => [$label, $routeName]) {
            $permission = Permission::updateOrCreate(
                ['action_name' => $action],
                [
                    'label'     => $label,
                    'is_active' => true,
                ]
            );

            $page = Page::query()
                ->where('route_name', $routeName)
                ->where('panel', 'user')
                ->first();

            if (!$page) {
                $this->command->warn(
                    "Page dengan route_name '{$routeName}' tidak ditemukan. "
                        . "Permission '{$action}' tidak terhubung ke menu."
                );

                // Bersihkan relasi lama kalau page tidak ditemukan
                $permission->pages()->sync([]);
                continue;
            }

            // Sync ke page yang benar (hapus relasi lama ke page lain)
            $permission->pages()->sync([$page->id]);
        }

        /*
        |--------------------------------------------------------------------------
        | Bersihkan permission lama yang tidak ada di definitions
        |--------------------------------------------------------------------------
        | Jangan hapus (mungkin masih dipakai histori store_member_permissions).
        | Cukup nonaktifkan agar tidak muncul di form.
        */
        $obsoletePermissions = Permission::query()
            ->whereNotIn('action_name', $validActions)
            ->where('is_active', true)
            ->get();

        foreach ($obsoletePermissions as $permission) {
            $permission->update(['is_active' => false]);

            $this->command->info(
                "Permission '{$permission->action_name}' dinonaktifkan (tidak ada di seeder)."
            );
        }
    }
}
