<?php

namespace App\Services\Superadmin\Help;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class HealthCheckService
{
    /**
     * Jalankan seluruh health check.
     */
    public function checkAll(): array
    {
        return [
            $this->checkApplication(),
            $this->checkDatabase(),
            $this->checkCache(),
            $this->checkStorage(),
            $this->checkQueue(),
        ];
    }

    /**
     * Application
     */
    protected function checkApplication(): array
    {
        $start = microtime(true);

        try {
            app()->version();

            return $this->success(
                'application',
                'Aplikasi',
                'Aplikasi berjalan normal.',
                $start
            );
        } catch (Throwable $e) {
            return $this->failed(
                'application',
                'Aplikasi',
                'Aplikasi mengalami masalah.',
                $start,
                $e
            );
        }
    }

    /**
     * Database
     */
    protected function checkDatabase(): array
    {
        $start = microtime(true);

        try {
            DB::connection()->getPdo();

            DB::select('SELECT 1');

            return $this->success(
                'database',
                'Database',
                'Koneksi database berjalan normal.',
                $start
            );
        } catch (Throwable $e) {
            return $this->failed(
                'database',
                'Database',
                'Tidak dapat terhubung ke database.',
                $start,
                $e
            );
        }
    }

    /**
     * Cache
     */
    protected function checkCache(): array
    {
        $start = microtime(true);

        try {
            $key = 'health_check_' . uniqid();

            Cache::put($key, 'ok', 10);

            $value = Cache::get($key);

            Cache::forget($key);

            if ($value !== 'ok') {
                throw new \RuntimeException(
                    'Cache tidak dapat membaca data yang disimpan.'
                );
            }

            return $this->success(
                'cache',
                'Cache',
                'Cache berjalan normal.',
                $start
            );
        } catch (Throwable $e) {
            return $this->failed(
                'cache',
                'Cache',
                'Cache tidak dapat digunakan.',
                $start,
                $e
            );
        }
    }

    /**
     * Storage
     */
    protected function checkStorage(): array
    {
        $start = microtime(true);

        try {
            $disk = Storage::disk('public');

            $file = 'health-check-' . uniqid() . '.txt';

            $disk->put($file, 'ok');

            $exists = $disk->exists($file);

            $disk->delete($file);

            if (! $exists) {
                throw new \RuntimeException(
                    'Storage tidak dapat membaca file yang dibuat.'
                );
            }

            return $this->success(
                'storage',
                'Storage',
                'Penyimpanan file berjalan normal.',
                $start
            );
        } catch (Throwable $e) {
            return $this->failed(
                'storage',
                'Storage',
                'Penyimpanan file tidak dapat digunakan.',
                $start,
                $e
            );
        }
    }

    /**
     * Queue
     */
    protected function checkQueue(): array
    {
        $start = microtime(true);

        try {
            $connection = config('queue.default');

            /**
             * Jika menggunakan sync,
             * job memang tidak membutuhkan worker.
             */
            if ($connection === 'sync') {
                return $this->success(
                    'queue',
                    'Queue',
                    'Queue menggunakan mode synchronous.',
                    $start
                );
            }

            /**
             * Worker harus mengirim heartbeat.
             */
            $heartbeat = Cache::get('system:queue:heartbeat');

            if (! $heartbeat) {
                return $this->warning(
                    'queue',
                    'Queue',
                    'Queue worker belum mengirim heartbeat.',
                    $start
                );
            }

            $lastHeartbeat = now()->createFromTimestamp($heartbeat);

            if ($lastHeartbeat->diffInSeconds(now()) > 90) {
                return $this->warning(
                    'queue',
                    'Queue',
                    'Queue worker tidak terdeteksi aktif.',
                    $start
                );
            }

            return $this->success(
                'queue',
                'Queue',
                'Queue worker berjalan normal.',
                $start
            );
        } catch (Throwable $e) {
            return $this->failed(
                'queue',
                'Queue',
                'Queue tidak dapat diperiksa.',
                $start,
                $e
            );
        }
    }

    /**
     * Status operational.
     */
    protected function success(
        string $code,
        string $name,
        string $message,
        float $start
    ): array {
        return [
            'code' => $code,
            'name' => $name,
            'status' => 'operational',
            'status_label' => 'Beroperasi',
            'message' => $message,
            'response_time' => $this->responseTime($start),
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Status degraded.
     */
    protected function warning(
        string $code,
        string $name,
        string $message,
        float $start
    ): array {
        return [
            'code' => $code,
            'name' => $name,
            'status' => 'degraded',
            'status_label' => 'Gangguan',
            'message' => $message,
            'response_time' => $this->responseTime($start),
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Status down.
     */
    protected function failed(
        string $code,
        string $name,
        string $message,
        float $start,
        ?Throwable $exception = null
    ): array {
        return [
            'code' => $code,
            'name' => $name,
            'status' => 'down',
            'status_label' => 'Tidak Tersedia',
            'message' => $message,
            'response_time' => $this->responseTime($start),
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Hitung waktu pemeriksaan dalam ms.
     */
    protected function responseTime(float $start): float
    {
        return round((microtime(true) - $start) * 1000, 2);
    }
}
