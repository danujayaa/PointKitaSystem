
<div
    id="confirmModal"
    class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/45 p-4
           opacity-0 invisible transition-all duration-200"
    aria-hidden="true"
>
    <div
        class="w-full max-w-[400px] scale-95 rounded-[18px] bg-white p-6 text-center
               shadow-[0_20px_45px_rgba(0,0,0,0.15)]
               transition-transform duration-200"
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirmTitle"
        aria-describedby="confirmMessage"
    >
        {{-- Icon --}}
        <div
            class="mx-auto mb-4 flex h-14 w-14 items-center justify-center
                   rounded-full bg-amber-100 text-2xl font-bold text-amber-600"
            aria-hidden="true"
        >
            !
        </div>

        {{-- Title --}}
        <h3
            id="confirmTitle"
            class="text-lg font-semibold text-[#1E1E1C]"
        >
            Konfirmasi
        </h3>

        {{-- Message --}}
        <p
            id="confirmMessage"
            class="my-2.5 mb-6 text-sm leading-relaxed text-slate-500"
        >
            Apakah Anda yakin?
        </p>

        {{-- Actions --}}
        <div class="flex gap-2.5">
            <button
                type="button"
                class="flex-1 rounded-[10px] border border-[#E2E0D8]
                       bg-white px-4 py-2 text-sm font-semibold text-[#5F5E5A]
                       transition-colors duration-150
                       hover:border-[#CACAC0] hover:bg-[#EEEDE8]
                       focus:outline-none focus:ring-4 focus:ring-gray-100"
                onclick="closeConfirm()"
            >
                Batal
            </button>

            <button
                type="button"
                id="confirmButton"
                class="flex-1 rounded-[10px] bg-[#3B6D11] px-4 py-2
                       text-sm font-semibold text-white shadow-sm
                       transition-colors duration-150 hover:bg-[#27500A]
                       focus:outline-none focus:ring-4 focus:ring-lime-100
                       disabled:cursor-not-allowed disabled:opacity-60"
            >
                Ya, lanjutkan
            </button>
        </div>
    </div>
</div>
