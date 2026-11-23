<?php

namespace App\Http\Controllers\FnB;

use App\Http\Controllers\Controller;
use App\Models\FnB\ModifierGroup;
use App\Models\FnB\ModifierOption;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class ModifierGroupController extends Controller
{
    use HasCurrentStore;

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();

        if (! $current->store->effectiveUsesModifier()) {
            return $this->denyAccess($request, 'Fitur modifier tidak aktif untuk toko ini.');
        }

        $groups = $this->groupsPayload($current->store_id);

        $view = view('product.partials._modifier-manager', [
            'groups' => $groups,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('product.modifier-page', ['groups' => $groups]);
    }

    public function store(Request $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        if (! $current->store->effectiveUsesModifier()) {
            return $this->denyAccess($request, 'Fitur modifier tidak aktif untuk toko ini.');
        }

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'is_required'   => ['nullable', 'boolean'],
            'min_selection' => ['nullable', 'integer', 'min:0', 'max:20'],
            'max_selection' => ['nullable', 'integer', 'min:0', 'max:20'],
        ]);

        $min = (int) ($data['min_selection'] ?? 0);
        $max = (int) ($data['max_selection'] ?? 1);

        if ($max < $min) {
            return back()
                ->withInput()
                ->with('toast', $this->toast(
                    'warning',
                    'Rentang pilihan tidak valid',
                    'Maksimal pilih tidak boleh kurang dari minimal pilih.'
                ));
        }

        try {
            ModifierGroup::create([
                'store_id'      => $current->store_id,
                'name'          => $data['name'],
                'is_required'   => ! empty($data['is_required']),
                'min_selection' => $min,
                'max_selection' => $max,
                'is_active'     => true,
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal membuat grup modifier', [
                'store_id' => $current->store_id,
                'error'    => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('toast', $this->toast(
                    'error',
                    'Grup tambahan gagal dibuat',
                    'Terjadi kesalahan saat menyimpan grup. Silakan coba lagi.'
                ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Grup tambahan berhasil dibuat',
            "Grup \"{$data['name']}\" telah ditambahkan."
        ));
    }

    public function update(Request $request, ModifierGroup $modifier_group): RedirectResponse
    {
        $current = $this->currentStoreMember();

        if ((string) $modifier_group->store_id !== (string) $current->store_id) {
            return $this->denyAccess($request, 'Grup tambahan tidak ditemukan di toko Anda.', 404);
        }

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'is_required'   => ['nullable', 'boolean'],
            'min_selection' => ['nullable', 'integer', 'min:0', 'max:20'],
            'max_selection' => ['nullable', 'integer', 'min:0', 'max:20'],
        ]);

        $min = (int) ($data['min_selection'] ?? 0);
        $max = (int) ($data['max_selection'] ?? 1);

        if ($max < $min) {
            return back()
                ->withInput()
                ->with('toast', $this->toast(
                    'warning',
                    'Rentang pilihan tidak valid',
                    'Maksimal pilih tidak boleh kurang dari minimal pilih.'
                ));
        }

        try {
            $changed = $modifier_group->update([
                'name'          => $data['name'],
                'is_required'   => ! empty($data['is_required']),
                'min_selection' => $min,
                'max_selection' => $max,
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal update grup modifier', [
                'group_id' => $modifier_group->id,
                'error'    => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('toast', $this->toast(
                    'error',
                    'Grup tambahan gagal diperbarui',
                    'Terjadi kesalahan saat menyimpan perubahan. Silakan coba lagi.'
                ));
        }

        if (! $changed) {
            return back()->with('toast', $this->toast(
                'warning',
                'Tidak ada perubahan',
                'Data grup tambahan tidak berubah karena tidak ada field yang diperbarui.'
            ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Grup tambahan berhasil diperbarui',
            "Perubahan pada \"{$modifier_group->name}\" telah disimpan."
        ));
    }

    public function destroy(ModifierGroup $modifier_group): RedirectResponse
    {
        $current = $this->currentStoreMember();

        if ((string) $modifier_group->store_id !== (string) $current->store_id) {
            return $this->denyAccess(request(), 'Grup tambahan tidak ditemukan di toko Anda.', 404);
        }

        try {
            $used = $modifier_group->products()->exists();

            if ($used) {
                // Nonaktifkan saja — beri tahu user sebagai warning (bukan sukses murni)
                $modifier_group->update(['is_active' => false]);

                return back()->with('toast', $this->toast(
                    'warning',
                    'Grup tambahan dinonaktifkan',
                    'Grup masih dipakai oleh produk, jadi hanya dinonaktifkan (tidak dihapus).'
                ));
            }

            $modifier_group->delete();
        } catch (Throwable $e) {
            Log::error('Gagal hapus grup modifier', [
                'group_id' => $modifier_group->id,
                'error'    => $e->getMessage(),
            ]);

            return back()->with('toast', $this->toast(
                'error',
                'Grup tambahan gagal dihapus',
                'Terjadi kesalahan saat menghapus grup. Silakan coba lagi.'
            ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Grup tambahan berhasil dihapus',
            'Grup telah dihapus dari daftar.'
        ));
    }

    /* ------------------------------------------------------------------ */
    /* OPSI                                                                */
    /* ------------------------------------------------------------------ */

    public function storeOption(Request $request, ModifierGroup $modifier_group): RedirectResponse
    {
        $current = $this->currentStoreMember();

        if ((string) $modifier_group->store_id !== (string) $current->store_id) {
            return $this->denyAccess($request, 'Grup tambahan tidak ditemukan di toko Anda.', 404);
        }

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            ModifierOption::create([
                'modifier_group_id' => $modifier_group->id,
                'name'              => $data['name'],
                'price'             => (float) ($data['price'] ?? 0),
                'sort_order'        => $modifier_group->options()->count(),
                'is_active'         => true,
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal menambah opsi modifier', [
                'group_id' => $modifier_group->id,
                'error'    => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('toast', $this->toast(
                    'error',
                    'Opsi tambahan gagal ditambahkan',
                    'Terjadi kesalahan saat menyimpan opsi. Silakan coba lagi.'
                ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Opsi tambahan berhasil ditambahkan',
            "Opsi \"{$data['name']}\" telah ditambahkan ke grup \"{$modifier_group->name}\"."
        ));
    }

    public function updateOption(Request $request, ModifierOption $modifier_option): RedirectResponse
    {
        $current = $this->currentStoreMember();

        $group = $modifier_option->group;

        if (! $group || (string) $group->store_id !== (string) $current->store_id) {
            return $this->denyAccess($request, 'Opsi tambahan tidak ditemukan di toko Anda.', 404);
        }

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $changed = $modifier_option->update([
                'name'  => $data['name'],
                'price' => (float) ($data['price'] ?? 0),
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal update opsi modifier', [
                'option_id' => $modifier_option->id,
                'error'     => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('toast', $this->toast(
                    'error',
                    'Opsi tambahan gagal diperbarui',
                    'Terjadi kesalahan saat menyimpan perubahan. Silakan coba lagi.'
                ));
        }

        if (! $changed) {
            return back()->with('toast', $this->toast(
                'warning',
                'Tidak ada perubahan',
                'Data opsi tidak berubah karena tidak ada field yang diperbarui.'
            ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Opsi tambahan berhasil diperbarui',
            "Perubahan pada \"{$modifier_option->name}\" telah disimpan."
        ));
    }

    public function destroyOption(ModifierOption $modifier_option): RedirectResponse
    {
        $current = $this->currentStoreMember();

        $group = $modifier_option->group;

        if (! $group || (string) $group->store_id !== (string) $current->store_id) {
            return $this->denyAccess(request(), 'Opsi tambahan tidak ditemukan di toko Anda.', 404);
        }

        try {
            $modifier_option->update(['is_active' => false]);
        } catch (Throwable $e) {
            Log::error('Gagal nonaktifkan opsi modifier', [
                'option_id' => $modifier_option->id,
                'error'     => $e->getMessage(),
            ]);

            return back()->with('toast', $this->toast(
                'error',
                'Opsi tambahan gagal dinonaktifkan',
                'Terjadi kesalahan saat menonaktifkan opsi. Silakan coba lagi.'
            ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Opsi tambahan berhasil dinonaktifkan',
            "Opsi \"{$modifier_option->name}\" tidak lagi ditampilkan."
        ));
    }

    /* ------------------------------------------------------------------ */
    /* Helpers                                                            */
    /* ------------------------------------------------------------------ */

    private function toast(string $type, string $title, string $message = ''): array
    {
        return [
            'type'    => $type, // success | warning | error | info
            'title'   => $title,
            'message' => $message,
        ];
    }

    private function denyAccess(Request $request, string $message, int $status = 403)
    {
        $type  = $status === 404 ? 'warning' : 'error';
        $title = $status === 404 ? 'Data tidak ditemukan' : 'Akses ditolak';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'toast' => $this->toast($type, $title, $message),
            ], $status);
        }

        return back()->with('toast', $this->toast($type, $title, $message));
    }

    private function groupsPayload(string $storeId): array
    {
        return ModifierGroup::where('store_id', $storeId)
            ->with(['options' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->orderBy('name')
            ->get()
            ->map(fn($g) => [
                'id'            => $g->id,
                'name'          => $g->name,
                'is_required'   => (bool) $g->is_required,
                'min_selection' => (int) $g->min_selection,
                'max_selection' => (int) $g->max_selection,
                'is_active'     => (bool) $g->is_active,
                'options'       => $g->options->map(fn($o) => [
                    'id'    => $o->id,
                    'name'  => $o->name,
                    'price' => (float) $o->price,
                ])->values(),
            ])
            ->values()
            ->all();
    }
}
