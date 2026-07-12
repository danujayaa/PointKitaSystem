<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\BusinessType;
use App\Models\Store\ListPaymentMethod;
use App\Models\Store\Store;
use App\Models\Store\StoreMember;
use App\Models\Store\StorePaymentMethod;
use App\Services\StoreSetupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StoreController extends Controller
{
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
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'business_type_id' => [
                'required',
                'exists:business_types,id',
            ],
        ]);

        DB::beginTransaction();

        try {

            $user = auth()->user();

            /*
            |--------------------------------------------------------------------------
            | Buat Store
            |--------------------------------------------------------------------------
            */
            $store = Store::create([
                'owner_id'         => $user->id,
                'name'             => $request->name,
                'business_type_id' => $request->business_type_id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Tambahkan owner sebagai member toko
            |--------------------------------------------------------------------------
            */
            StoreMember::create([
                'store_id' => $store->id,
                'user_id'  => $user->id,
                'role'     => 'owner',
            ]);

            $paymentIds = json_decode($request->payment_methods, true);

            foreach ($paymentIds as $id) {
                StorePaymentMethod::create([
                    'store_id' => $store->id,
                    'list_payment_method_id' => $id,
                    'is_active' => true,
                ]);
            }

            $setupService->setup($store);

            DB::commit();

            return redirect()
                ->route('dashboard')
                ->with(
                    'success',
                    'Toko berhasil dibuat'
                );
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Gagal membuat toko', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);


            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi kesalahan saat membuat toko'
                );
        }
    }
}
