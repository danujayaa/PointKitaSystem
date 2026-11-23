<?php

namespace Database\Factories\Transaction;

use App\Models\Core\Store;
use App\Models\Transaction\StoreQrisSetting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StoreQrisSettingFactory extends Factory
{
    protected $model = StoreQrisSetting::class;

    public function definition(): array
    {
        return [
            'id'          => (string) Str::uuid(),
            'store_id'    => Store::factory(),
            'qris_payload' => '00020101021226...',
            'image_path'   => null,
            'is_active'    => true,
        ];
    }
}
