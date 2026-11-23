<div
    id="legalModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6"
    role="dialog"
    aria-modal="true"
    aria-labelledby="legalModalTitle"
    aria-hidden="true">

    {{-- Overlay --}}
    <div
        class="absolute inset-0 h-full w-full cursor-default bg-ink-main/50 backdrop-blur-sm">
    </div>

    {{-- Modal Content --}}
    <div
        id="legalModalContent"
        class="relative z-10 flex max-h-[85vh] w-full max-w-2xl flex-col overflow-hidden rounded-xl border border-surface-border bg-white shadow-terminal"
        tabindex="-1">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4 border-b border-surface-border bg-surface-ivory px-5 py-4 sm:px-7 sm:py-5">

            <div class="min-w-0">
                <div class="mb-1 flex items-center gap-2">
                    <span class="material-symbols-outlined text-xl text-brand-800">
                        description
                    </span>

                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-800">
                        Dokumen PointKita
                    </span>
                </div>

                <h3
                    id="legalModalTitle"
                    class="font-editorial text-2xl font-semibold leading-tight text-ink-main sm:text-3xl">
                    Syarat Penggunaan
                </h3>

                <p
                    id="legalModalVersion"
                    class="mt-2 text-xs text-ink-subtle">
                </p>
            </div>
        </div>

        {{-- Body --}}
        <div
            id="legalModalBody"
            class="legal-document-content min-h-0 flex-1 overflow-y-auto px-5 py-5 text-sm leading-7 text-ink-muted sm:px-7 sm:py-6">
        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-between gap-3 border-t border-surface-border bg-white px-5 py-4 sm:px-7">
            <p class="hidden text-xs text-ink-subtle sm:block">
                PointKita · Dokumen resmi
            </p>

            <button
                type="button"
                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-brand-800 px-5 py-2.5 text-sm font-semibold text-white shadow-subtle transition hover:-translate-y-0.5 hover:bg-brand-900 hover:shadow-card-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-2 active:translate-y-0"
                onclick="closeLegalModal()">
                Mengerti
            </button>
        </div>
    </div>
</div>

<style>
    #legalModal.show {
        display: flex;
        animation: legalModalFadeIn .2s ease-out;
    }

    #legalModal.show #legalModalContent {
        animation: legalModalSlideIn .25s ease-out;
    }

    body.modal-open {
        overflow: hidden;
    }

    .legal-document-content {
        overflow-wrap: anywhere;
        scrollbar-width: thin;
        scrollbar-color: #D3D1C7 transparent;
    }

    .legal-document-content::-webkit-scrollbar {
        width: 6px;
    }

    .legal-document-content::-webkit-scrollbar-track {
        background: transparent;
    }

    .legal-document-content::-webkit-scrollbar-thumb {
        border-radius: 999px;
        background: #D3D1C7;
    }

    .legal-document-content h1,
    .legal-document-content h2,
    .legal-document-content h3,
    .legal-document-content h4 {
        margin-top: 1.25rem;
        margin-bottom: .5rem;
        color: #1E1E1C;
        font-weight: 600;
        line-height: 1.5;
    }

    .legal-document-content h1 {
        font-size: 1.375rem;
    }

    .legal-document-content h2 {
        font-size: 1.125rem;
    }

    .legal-document-content h3,
    .legal-document-content h4 {
        font-size: 1rem;
    }

    .legal-document-content p {
        margin-bottom: .875rem;
    }

    .legal-document-content ul,
    .legal-document-content ol {
        margin: .5rem 0 1rem;
        padding-left: 1.5rem;
    }

    .legal-document-content ul {
        list-style: disc;
    }

    .legal-document-content ol {
        list-style: decimal;
    }

    .legal-document-content li {
        margin-bottom: .375rem;
        padding-left: .125rem;
    }

    .legal-document-content a {
        color: #3B6D11;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .legal-document-content strong,
    .legal-document-content b {
        color: #1E1E1C;
        font-weight: 600;
    }

    .legal-document-content blockquote {
        margin: 1rem 0;
        border-left: 3px solid #9FC56B;
        padding-left: 1rem;
        color: #5F5E5A;
    }

    @keyframes legalModalFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes legalModalSlideIn {
        from {
            opacity: 0;
            transform: translateY(10px) scale(.99);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #legalModal.show,
        #legalModal.show #legalModalContent {
            animation: none;
        }
    }
</style>

<script>
    function closeLegalModal() {
        const modal = document.getElementById('legalModal');

        if (!modal) return;

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeLegalModal();
        }
    });
</script>
