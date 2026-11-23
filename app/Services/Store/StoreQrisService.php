<?php

namespace App\Services\Store;

use App\Models\Core\Store;
use App\Models\Transaction\StoreQrisSetting;
use App\Support\StoragePath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Illuminate\Support\Str;
use Zxing\QrReader;
use Illuminate\Support\Facades\Cache;

class StoreQrisService
{

    public function saveFromImage(
        Store $store,
        UploadedFile $image
    ): StoreQrisSetting {
        // Baca payload QRIS dari gambar.
        $payload = $this->decode($image->getRealPath());

        // Pastikan payload valid dan merupakan QRIS statis.
        QrisConverter::assertStatic($payload);

        $path = $image->storeAs(
            StoragePath::category($store, 'qris', false),
            StoragePath::filename('qris-' . $store->name, $image->extension()),
            'public'
        );

        if (!$path) {
            throw new \RuntimeException(
                'Gagal menyimpan gambar QRIS.'
            );
        }

        try {
            // Simpan payload dan path melalui service.
            return $this->persist($store, $payload, $path);
        } catch (\Throwable $e) {
            // Bersihkan file baru jika penyimpanan database gagal.
            Storage::disk('public')->delete($path);

            throw $e;
        }
    }


    public function saveFromPayload(
        Store $store,
        string $payload
    ): StoreQrisSetting {
        $payload = trim($payload);

        QrisConverter::assertStatic($payload);

        return $this->persist($store, $payload, null);
    }

    public function dynamicFor(Store $store, int $amount): string
    {
        if ($amount < 1) {
            throw new InvalidArgumentException(
                'Nominal pembayaran harus lebih dari nol.'
            );
        }

        $setting = StoreQrisSetting::query()
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->first();

        if (!$setting || empty($setting->qris_payload)) {
            throw new InvalidArgumentException(
                'QRIS toko belum diatur atau belum aktif.'
            );
        }

        return QrisConverter::toDynamic(
            $setting->qris_payload,
            $amount
        );
    }

    public function dynamicForCached(
        Store $store,
        string $paymentAttemptId,
        int $amount
    ): string {
        if ($amount < 1) {
            throw new \InvalidArgumentException(
                'Nominal pembayaran tidak valid.'
            );
        }

        $cacheKey = sprintf(
            'qris:dynamic:%s:%s:%d',
            $store->id,
            $paymentAttemptId,
            $amount
        );

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(5),
            fn() => $this->dynamicFor($store, $amount)
        );
    }

    public function remove(Store $store): void
    {
        $oldPath = null;

        DB::transaction(function () use ($store, &$oldPath) {
            $setting = StoreQrisSetting::query()
                ->where('store_id', $store->id)
                ->lockForUpdate()
                ->first();

            if (!$setting) {
                return;
            }

            $oldPath = $setting->image_path;

            $setting->image_path = null;
            $setting->qris_payload = null;
            $setting->save();
        });

        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }
    }

    private function decode(string $realPath): string
    {
        $text = (new QrReader($realPath))->text();

        if (!is_string($text) || trim($text) === '') {
            throw new InvalidArgumentException(
                'QRIS tidak terbaca. Gunakan gambar yang lebih jelas.'
            );
        }

        return trim($text);
    }

    private function persist(
        Store $store,
        string $payload,
        ?string $newImagePath
    ): StoreQrisSetting {
        $oldPath = null;

        $setting = DB::transaction(function () use (
            $store,
            $payload,
            $newImagePath,
            &$oldPath
        ) {
            $setting = StoreQrisSetting::query()
                ->where('store_id', $store->id)
                ->lockForUpdate()
                ->first();

            if (!$setting) {
                $setting = new StoreQrisSetting();
                $setting->store_id = $store->id;
            }

            $oldPath = $setting->image_path;

            $setting->qris_payload = $payload;
            $setting->merchant_name =
                QrisConverter::merchantName($payload)
                ?? $setting->merchant_name;

            if ($newImagePath !== null) {
                $setting->image_path = $newImagePath;
            }

            $setting->is_active = true;
            $setting->save();

            return $setting;
        });

        if (
            $newImagePath !== null &&
            $oldPath &&
            $oldPath !== $newImagePath
        ) {
            Storage::disk('public')->delete($oldPath);
        }

        return $setting;
    }
}
