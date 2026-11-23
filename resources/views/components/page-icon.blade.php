@props([
    'name',
    'active' => false,
    'size' => 20,
    'class' => '',
])

@php
    $icons = [
        'dashboard' => 'dashboard',
        'cashier' => 'point_of_sale',
        'product' => 'inventory_2',
        'order' => 'shopping_cart',
        'order-item' => 'receipt_long',
        'x-circle' => 'cancel',
        'rotate-ccw' => 'undo',
        'inventory' => 'warehouse',
        'inventory-item' => 'inventory',
        'inventory-setting' => 'inventory_2',
        'clipboard' => 'assignment_turned_in',
        'stock-mutation' => 'swap_horiz',
        'pengadaan' => 'request_quote',
        'supplier' => 'local_shipping',
        'customer' => 'person',
        'employee' => 'groups',
        'table' => 'table_restaurant',
        'shift' => 'schedule',
        'package' => 'package_2',
        'purchase' => 'shopping_bag',
        'store' => 'storefront',
        'setting' => 'settings',
        'megaphone' => 'campaign',
        'help' => 'help',
        'page' => 'description',
        'help_admin' => 'support',
        'faq_admin' => 'quiz',
        'panduan_admin' => 'menu_book',
        'help_setting_admin' => 'settings',
    ];
@endphp

<span
    class="material-symbols-rounded"
    style="
        font-size: {{ $size }}px;
        font-variation-settings:
            'FILL' {{ $active ? 1 : 0 }},
            'wght' {{ $active ? 600 : 400 }},
            'GRAD' 0,
            'opsz' {{ $size }};
    "
    aria-hidden="true"
>
    {{ $icons[$name] ?? 'help' }}
</span>
