<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingRequest;
use App\Models\Core\StoreMember;
use App\Services\Setting\SettingService;
use App\Traits\HasCurrentStore;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected SettingService $settingService
    ) {}

    public function index()
    {
        $current = $this->currentStoreMember();
        $current->load(['store.businessType', 'store.qrisSetting', 'user']);

        $store = $current->store;

        $paymentMethods = $this->settingService->getPaymentMethods($store);

        return view('setting.index', [
            'storeMember'    => $current,
            'store'          => $store,
            'profile'        => $current->user,
            'paymentMethods' => $paymentMethods,
            'qrisSetting'    => $store->qrisSetting,
        ]);
    }

    public function update(SettingRequest $request)
    {
        $storeMember = StoreMember::with([
            'store.businessType',
            'store.qrisSetting',
            'user',
        ])->where('user_id', Auth::id())->firstOrFail();

        $this->settingService->update(
            $storeMember,
            $request
        );

        return redirect()
            ->route('setting.index')
            ->with(
                'success',
                'Pengaturan berhasil disimpan.'
            );
    }
}
