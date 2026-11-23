<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Core\BusinessType;
use App\Models\Transaction\ListPaymentMethod;
use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Transaction\StorePaymentMethod;
use App\Services\Store\StoreSetupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Throwable;

class StoreController extends Controller
{

    public function superadmin(Request $request)
    {
        $query = Store::query()
            ->with([
                'owner',
                'businessType',
            ])
            ->withCount('members');

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('q')) {

            $search = $request->input('q');

            $query->where(function ($q) use ($search) {

                /*
                | Nama toko
                */

                $q->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                );

                /*
                | Owner
                */

                $q->orWhereHas('owner', function ($owner) use ($search) {

                    $owner->where(function ($ownerQuery) use ($search) {

                        $ownerQuery
                            ->where(
                                'name',
                                'like',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'email',
                                'like',
                                '%' . $search . '%'
                            );
                    });
                });

                /*
                | Business Type
                */

                $q->orWhereHas('businessType', function ($type) use ($search) {

                    $type->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    );
                });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $stores = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Data untuk JavaScript
        |--------------------------------------------------------------------------
        */

        $storeData = $stores->getCollection()
            ->mapWithKeys(function ($store) {
                return [
                    $store->id => [
                        'id' => $store->id,
                        'name' => $store->name,
                        'logo_url' => $store->logo_url,
                        'business_type' => $store->businessType
                            ? $store->businessType->name
                            : null,
                        'owner' => $store->owner
                            ? [
                                'name' => $store->owner->name,
                                'email' => $store->owner->email,
                            ]
                            : null,
                        'members_count' => $store->members_count,
                        'address' => $store->address,
                        'phone' => $store->phone,
                        'created_at' => $store->created_at
                            ? $store->created_at
                            ->locale('id')
                            ->translatedFormat('d F Y')
                            : null,
                    ],
                ];
            })
            ->toArray();

        return view('superadmin.store.index', [
            'stores' => $stores,
            'storeData' => $storeData,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | USER / OWNER
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | OWNER
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'owner') {
            return redirect()->route('store.settings');
        }

        /*
        |--------------------------------------------------------------------------
        | ROLE LAIN
        |--------------------------------------------------------------------------
        */

        abort(
            403,
            'Anda tidak memiliki akses ke pengelolaan toko.'
        );
    }

    /**
     * Menampilkan halaman pembuatan toko
     */
    public function create()
    {
        $businessTypes = BusinessType::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $paymentMethods = ListPaymentMethod::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('dashboard.busines-type.create', compact('businessTypes', 'paymentMethods'));
    }


    /**
     * Menyimpan toko baru
     */
    public function store(Request $request, StoreSetupService $setupService)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'business_type_id' => [
                'required',
                'uuid',
                Rule::exists('business_types', 'id')->where('is_active', true),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'timezone' => ['nullable', 'string', 'timezone'],
            'payment_methods' => ['required', 'json'],
        ]);

        $paymentIds = json_decode($validated['payment_methods'], true);

        $paymentValidator = Validator::make(
            ['payment_ids' => $paymentIds],
            [
                'payment_ids' => ['required', 'array', 'min:1'],
                'payment_ids.*' => [
                    'required',
                    'string',
                    'uuid',
                    'distinct',
                    Rule::exists('list_payment_methods', 'id')->where('is_active', true),
                ],
            ],
            [
                'payment_ids.required' => 'Pilih minimal satu metode pembayaran.',
                'payment_ids.min' => 'Pilih minimal satu metode pembayaran.',
                'payment_ids.*.distinct' => 'Metode pembayaran tidak boleh dipilih berulang.',
                'payment_ids.*.exists' => 'Terdapat metode pembayaran yang tidak aktif atau tidak valid.',
            ]
        );

        $paymentValidator->validate();

        try {
            DB::transaction(function () use ($validated, $paymentIds, $setupService) {
                $user = auth()->user();

                $businessTypeId = $validated['business_type_id'] ?? null;
                $businessType   = $businessTypeId
                    ? BusinessType::find($businessTypeId)
                    : null;

                // Generate store_code dengan retry
                $storeCode = $this->generateStoreCode();

                $store = Store::create([
                    'owner_id' => $user->id,
                    'name' => $validated['name'],
                    'store_code' => $storeCode,
                    'kds_token' => \Illuminate\Support\Str::random(64),
                    'business_type_id' => $validated['business_type_id'],
                    'uses_table'          => (bool) ($businessType?->uses_table          ?? false),
                    'uses_kitchen'        => (bool) ($businessType?->uses_kitchen        ?? false),
                    'uses_modifier'       => (bool) ($businessType?->uses_modifier       ?? false),
                    'uses_variant'        => (bool) ($businessType?->uses_variant        ?? false),
                    'uses_purchase_order' => (bool) ($businessType?->uses_purchase_order ?? false),
                    'phone' => $validated['phone'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'timezone' => $validated['timezone'] ?? 'Asia/Jakarta',
                ]);

                StoreMember::create([
                    'store_id' => $store->id,
                    'user_id' => $user->id,
                    'role' => 'owner',
                    'is_active' => true,
                    'can_login_pos' => true,
                    'joined_at' => now()->toDateString(),
                ]);

                foreach ($paymentIds as $index => $id) {
                    StorePaymentMethod::create([
                        'store_id' => $store->id,
                        'list_payment_method_id' => $id,
                        'is_active' => true,
                        'sort_order' => $index,
                    ]);
                }

                $setupService->setup($store);
            });

            return redirect()
                ->route('dashboard.index')
                ->with('success', 'Toko berhasil dibuat');
        } catch (Throwable $e) {
            Log::error('Gagal membuat toko', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat toko: ' . $e->getMessage());
        }
    }

    /**
     * Generate store_code unik dengan retry.
     */
    private function generateStoreCode(): string
    {
        $attempts = 0;

        do {
            $code = 'PK-' . random_int(100000, 999999);
            $attempts++;
        } while (Store::where('store_code', $code)->exists() && $attempts < 10);

        if ($attempts >= 10) {
            throw new \RuntimeException('Gagal membuat kode toko unik. Silakan coba lagi.');
        }

        return $code;
    }
}
