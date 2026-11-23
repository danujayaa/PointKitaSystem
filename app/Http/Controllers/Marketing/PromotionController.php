<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketing\PromotionRequest;
use App\Models\Marketing\Promotion;
use App\Services\Marketing\PromotionService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PromotionController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected PromotionService $service
    ) {}

    public function index(Request $request): View
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $promotions = $this->service->paginate($store, $request);

        $stats = [
            'total'     => Promotion::where('store_id', $store->id)->count(),
            'active'    => Promotion::where('store_id', $store->id)->where('is_active', true)->count(),
            'scheduled' => Promotion::where('store_id', $store->id)
                ->where('is_active', true)
                ->where('start_date', '>', now())
                ->count(),
            'expired'   => Promotion::where('store_id', $store->id)
                ->whereNotNull('end_date')
                ->where('end_date', '<', now())
                ->count(),
        ];

        return view('marketing.index', [
            'promotions' => $promotions,
            'stats'      => $stats,
            'canManage'  => $this->hasPermission($current, 'promotion.manage'),
        ]);
    }

    public function form(Request $request, ?Promotion $promotion = null)
    {
        $current = $this->currentStoreMember();
        abort_unless($this->hasPermission($current, 'promotion.manage'), 403);

        if ($promotion) {
            abort_unless((string) $promotion->store_id === (string) $current->store_id, 404);
        }

        $data = ['promotion' => $promotion];

        $view = view('marketing.partials._form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('marketing.form-page', $data);
    }

    public function store(PromotionRequest $request)
    {
        $current = $this->currentStoreMember();
        abort_unless($this->hasPermission($current, 'promotion.manage'), 403);

        try {
            $this->service->create($current->store, $request->validated());

            return back()->with('success', 'Promo berhasil ditambahkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function update(PromotionRequest $request, Promotion $promotion)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $promotion->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'promotion.manage'), 403);

        try {
            $this->service->update($promotion, $request->validated());

            return back()->with('success', 'Promo berhasil diperbarui.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function destroy(Promotion $promotion)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $promotion->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'promotion.manage'), 403);

        $this->service->delete($promotion);

        return back()->with('success', 'Promo berhasil dinonaktifkan.');
    }
}