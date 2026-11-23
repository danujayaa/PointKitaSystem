<div class="flex min-h-0 flex-1 flex-col" data-modal-size="2xl">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="text-base font-bold text-ink-main">Pilihan Ukuran / Rasa</h2>
            <p class="mt-0.5 text-xs text-ink-muted">
                Daftar produk yang punya pilihan. Klik "Edit Produk" untuk mengubah.
            </p>
        </div>
        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <div class="min-h-0 flex-1 overflow-y-auto p-5">
        <div class="space-y-3">
            @forelse ($products as $product)
                <div class="rounded-xl border border-surface-border bg-white p-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-ink-main">{{ $product->name }}</p>
                            <p class="mt-0.5 text-xs text-ink-muted">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <button type="button" data-action="open-edit-product" data-id="{{ $product->id }}"
                            class="shrink-0 rounded-lg bg-brand-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-900">
                            Edit Produk
                        </button>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach ($product->variants as $v)
                            <span
                                class="inline-flex items-center gap-1 rounded bg-surface-ivory px-2 py-1 text-xs text-ink-main">
                                {{ $v->name }}
                                @if ($v->price_adjustment > 0)
                                    <span class="text-brand-800">+Rp
                                        {{ number_format($v->price_adjustment, 0, ',', '.') }}</span>
                                @endif
                            </span>
                        @endforeach
                    </div>
                </div>
            @empty
                <div
                    class="flex flex-col items-center justify-center rounded-xl border border-dashed border-surface-border px-4 py-12 text-center text-ink-subtle">
                    <svg class="h-12 w-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="18" height="18" rx="3" />
                        <path d="M8 12h8M12 8v8" />
                    </svg>
                    <p class="mt-3 text-sm font-semibold text-ink-main">Belum ada produk dengan pilihan</p>
                    <p class="mt-1 text-xs">Tambahkan pilihan di form Edit Produk.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
