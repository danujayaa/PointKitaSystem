<?php

namespace Database\Seeders;

use App\Models\Core\Page;
use App\Models\Core\PageSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Sections
        |--------------------------------------------------------------------------
        */

        $utama       = PageSection::where('name', 'Utama')->firstOrFail();
        $transaction = PageSection::where('name', 'Transaksi')->firstOrFail();
        $pengelolaan = PageSection::where('name', 'Pengelolaan')->firstOrFail();
        $marketing   = PageSection::where('name', 'Marketing')->firstOrFail();
        $lainnya     = PageSection::where('name', 'Lainnya')->firstOrFail();
        $sistem      = PageSection::where('name', 'Sistem')->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | UTAMA - Panel User
        |--------------------------------------------------------------------------
        */

        $this->page(
            section: $utama,
            panel: 'user',
            name: 'Dashboard',
            route: 'dashboard.index',
            icon: 'dashboard',
            sort: 1,
            isReady: true,
        );

        $this->page(
            section: $transaction,
            panel: 'user',
            name: 'Kasir',
            route: 'cashier.index',
            icon: 'cashier',
            sort: 2,
            isReady: true,
        );

        $order = $this->page(
            section: $transaction,
            panel: 'user',
            name: 'Pesanan',
            route: null,
            icon: 'order',
            sort: 3,
            badgeType: 'order_pending'
        );

        $this->page(
            section: $transaction,
            panel: 'user',
            parent: $order,
            name: 'Pesanan',
            route: 'order.index',
            icon: 'order-item',
            sort: 1,
            badgeType: 'order_pending'
        );

        $this->page(
            section: $transaction,
            panel: 'user',
            parent: $order,
            name: 'Daftar Void',
            route: 'order.voids.index',
            icon: 'x-circle',
            sort: 2,
            requiresCapability: null,
        );

        $this->page(
            section: $transaction,
            panel: 'user',
            parent: $order,
            name: 'Daftar Refund',
            route: 'order.refunds.index',
            icon: 'rotate-ccw',
            sort: 3,
            requiresCapability: null,
        );

        /*
        |--------------------------------------------------------------------------
        | PENGELOLAAN - Panel User
        |--------------------------------------------------------------------------
        */

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            name: 'Produk',
            route: 'product.index',
            icon: 'product',
            sort: 1,
            isReady: true,
        );

        $inventory = $this->page(
            section: $pengelolaan,
            panel: 'user',
            name: 'Stok & Inventori',
            route: null,
            icon: 'inventory',
            sort: 2,
            badgeType: 'stock_alert'
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            parent: $inventory,
            name: 'Inventory',
            route: 'inventory.index',
            icon: 'inventory-item',
            sort: 1,
            badgeType: 'stock_alert'
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            parent: $inventory,
            name: 'Pengaturan Inventori',
            route: 'inventory-settings.index',
            icon: 'inventory-setting',
            sort: 2
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            parent: $inventory,
            name: 'Stock Opname',
            route: 'stock-opname.index',
            icon: 'clipboard',
            sort: 3,
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            parent: $inventory,
            name: 'Mutasi Stok',
            route: 'stock-mutations.index',
            icon: 'stock-mutation',
            sort: 4,
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            name: 'Pelanggan',
            route: 'customer.index',
            icon: 'customer',
            sort: 3
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            name: 'Karyawan',
            route: 'employee.index',
            icon: 'employee',
            sort: 4
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            name: 'Meja & Area',
            route: 'dining.index',
            icon: 'table',
            sort: 5,
            isReady: true,
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            name: 'Riwayat Shift Kasir',
            route: 'cashier-shift.index',
            icon: 'shift',
            sort: 6,
            requiresCapability: null,
            isReady: true,
        );

        $pengadaan = $this->page(
            section: $pengelolaan,
            panel: 'user',
            name: 'Pengadaan',
            route: null,
            icon: 'pengadaan',
            sort: 7
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            parent: $pengadaan,
            name: 'Supplier',
            route: 'supplier.index',
            icon: 'supplier',
            sort: 1
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            parent: $pengadaan,
            name: 'Purchase Order',
            route: 'purchase-order.index',
            icon: 'purchase',
            sort: 2,
        );

        $this->page(
            section: $pengelolaan,
            panel: 'user',
            parent: $pengadaan,
            name: 'Penerimaan Barang',
            route: 'goods-receipt.index',
            icon: 'package',
            sort: 3,
        );

        $this->page(
            section: $marketing,
            panel: 'user',
            name: 'Promosi & Diskon',
            route: 'promotion.index',
            icon: 'megaphone',
            sort: 1,
        );

        /*
        |--------------------------------------------------------------------------
        | LAINNYA - Panel User
        |--------------------------------------------------------------------------
        */

        $this->page(
            section: $lainnya,
            panel: 'user',
            name: 'Pengaturan',
            route: 'setting.index',
            icon: 'setting',
            sort: 1
        );

        $this->page(
            section: $lainnya,
            panel: 'user',
            name: 'Bantuan',
            route: 'help.index',
            icon: 'help',
            sort: 2
        );

        /*
        |--------------------------------------------------------------------------
        | SISTEM - Panel Superadmin
        |--------------------------------------------------------------------------
        */

        $this->page(
            section: $sistem,
            panel: 'superadmin',
            name: 'Dashboard',
            route: 'superadmin.dashboard.index',
            icon: 'dashboard',
            sort: 1
        );

        $this->page(
            section: $sistem,
            panel: 'superadmin',
            name: 'Kelola Toko',
            route: 'superadmin.store.index',
            icon: 'store',
            sort: 2
        );

        $this->page(
            section: $sistem,
            panel: 'superadmin',
            name: 'Kelola Menu',
            route: 'superadmin.page.index',
            icon: 'page',
            sort: 3
        );

        $this->page(
            section: $sistem,
            panel: 'superadmin',
            name: 'Kelola Pengguna',
            route: 'superadmin.user.index',
            icon: 'employee',
            sort: 4
        );

        $bantuan = $this->page(
            section: $sistem,
            panel: 'superadmin',
            name: 'Bantuan',
            route: null,
            icon: 'help_admin',
            sort: 5
        );

        $this->page(
            section: $sistem,
            panel: 'superadmin',
            parent: $bantuan,
            name: 'Kelola FAQ',
            route: 'superadmin.help.faqs.index',
            icon: 'faq_admin',
            sort: 1
        );

        $this->page(
            section: $sistem,
            panel: 'superadmin',
            parent: $bantuan,
            name: 'Kelola Panduan',
            route: 'superadmin.help.guides.index',
            icon: 'panduan_admin',
            sort: 2
        );

        $this->page(
            section: $sistem,
            panel: 'superadmin',
            name: 'Monitoring Sistem',
            route: 'superadmin.help.settings.index',
            icon: 'help_setting_admin',
            sort: 6
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    private function page(
        PageSection $section,
        string $panel,
        string $name,
        ?string $route,
        ?string $icon,
        int $sort,
        ?Page $parent = null,
        ?string $badgeType = null,
        bool $isReady = true,
        ?string $requiresCapability = null,
    ): Page {
        return Page::updateOrCreate(
            [
                'section_id' => $section->id,
                'panel'      => $panel,
                'parent_id'  => $parent?->id,
                'name'       => $name,
            ],
            [
                'route_name'          => $route,
                'icon'                => $icon,
                'badge_type'          => $badgeType,
                'sort_order'          => $sort,
                'is_active'           => true,
                'is_ready'            => $isReady,
                'requires_capability' => $requiresCapability,
            ]
        );
    }
}
