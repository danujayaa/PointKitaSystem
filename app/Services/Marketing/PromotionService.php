<?php

namespace App\Services\Marketing;

use App\Models\Core\Store;
use App\Models\Marketing\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PromotionService
{
    public function paginate(Store $store, Request $request)
    {
        return Promotion::query()
            ->where('store_id', $store->id)
            ->when(
                $request->filled('q'),
                fn($q) => $q
                    ->where(
                        fn($w) => $w
                            ->where('name', 'like', '%' . trim($request->input('q')) . '%')
                            ->orWhere('code', 'like', '%' . trim($request->input('q')) . '%')
                    )
            )
            ->when($request->filled('type'), fn($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('is_active'), fn($q) => $q->where('is_active', $request->boolean('is_active')))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();
    }

    public function create(Store $store, array $data): Promotion
    {
        return DB::transaction(function () use ($store, $data) {
            $this->assertUniqueCode($store->id, $data['code'] ?? null);

            return Promotion::create([
                'store_id'     => $store->id,
                'name'         => trim($data['name']),
                'code'         => filled($data['code'] ?? null) ? strtoupper(trim($data['code'])) : null,
                'type'         => $data['type'],
                'value'        => (float) ($data['value'] ?? 0),
                'min_purchase' => (float) ($data['min_purchase'] ?? 0),
                'max_discount' => (float) ($data['max_discount'] ?? 0),
                'start_date'   => $data['start_date'] ?? null,
                'end_date'     => $data['end_date'] ?? null,
                'usage_limit'  => $data['usage_limit'] ?? null,
                'usage_count'  => 0,
                'is_active'    => (bool) ($data['is_active'] ?? true),
            ]);
        });
    }

    public function update(Promotion $promotion, array $data): Promotion
    {
        return DB::transaction(function () use ($promotion, $data) {
            $this->assertUniqueCode($promotion->store_id, $data['code'] ?? null, $promotion->id);

            $promotion->update([
                'name'         => trim($data['name']),
                'code'         => filled($data['code'] ?? null) ? strtoupper(trim($data['code'])) : null,
                'type'         => $data['type'],
                'value'        => (float) ($data['value'] ?? 0),
                'min_purchase' => (float) ($data['min_purchase'] ?? 0),
                'max_discount' => (float) ($data['max_discount'] ?? 0),
                'start_date'   => $data['start_date'] ?? null,
                'end_date'     => $data['end_date'] ?? null,
                'usage_limit'  => $data['usage_limit'] ?? null,
                'is_active'    => (bool) ($data['is_active'] ?? true),
            ]);

            return $promotion->fresh();
        });
    }

    public function delete(Promotion $promotion): void
    {
        $promotion->update(['is_active' => false]);
    }

    private function assertUniqueCode(string $storeId, ?string $code, ?string $ignoreId = null): void
    {
        if (blank($code)) {
            return;
        }

        $exists = Promotion::where('store_id', $storeId)
            ->where('code', strtoupper(trim($code)))
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'code' => 'Kode promo sudah digunakan di toko ini.',
            ]);
        }
    }
}
