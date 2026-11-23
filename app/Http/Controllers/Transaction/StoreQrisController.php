<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Services\Store\StoreQrisService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Illuminate\Support\Str;
use Throwable;

class StoreQrisController extends Controller
{
    use HasCurrentStore;

    public function dynamic(
        Request $request,
        StoreQrisService $qrisService
    ): JsonResponse {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'payment_attempt_id' => ['nullable', 'uuid'],
        ]);

        $current = $this->currentStoreMember();
        $store = $current->store;
        $amount = (int) $validated['amount'];

        // Session khusus untuk toko yang sedang digunakan.
        $sessionKey = 'qris_payment_attempt.' . $store->id;
        $currentAttempt = $request->session()->get($sessionKey);

        $requestedAttemptId = $validated['payment_attempt_id'] ?? null;

        // Gunakan ID lama hanya jika ID dan nominal cocok
        // dengan data yang tersimpan di session server.
        $canReuseAttempt =
            is_array($currentAttempt)
            && $requestedAttemptId !== null
            && hash_equals(
                (string) ($currentAttempt['id'] ?? ''),
                $requestedAttemptId
            )
            && (int) ($currentAttempt['amount'] ?? 0) === $amount;

        if ($canReuseAttempt) {
            $paymentAttemptId = $currentAttempt['id'];
        } else {
            // ID baru dibuat dan ditentukan oleh server.
            $paymentAttemptId = (string) Str::uuid();

            $request->session()->put($sessionKey, [
                'id' => $paymentAttemptId,
                'amount' => $amount,
                'created_at' => now()->toIso8601String(),
            ]);
        }

        try {
            $qrString = $qrisService->dynamicForCached(
                $store,
                $paymentAttemptId,
                $amount
            );

            return response()->json([
                'qr_string' => $qrString,
                'amount' => $amount,
                'payment_attempt_id' => $paymentAttemptId,
                'expires_in' => 300,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Gagal membuat QRIS. Silakan coba kembali.',
            ], 500);
        }
    }
}
