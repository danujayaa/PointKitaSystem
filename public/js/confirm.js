
let confirmResolver = null;
let confirmAction = null;
let isConfirmProcessing = false;

function openConfirm(options = {}) {
    const modal = document.getElementById('confirmModal');
    const title = document.getElementById('confirmTitle');
    const message = document.getElementById('confirmMessage');
    const card = modal?.querySelector('[role="dialog"]');
    const confirmButton = document.getElementById('confirmButton');

    if (!modal || !confirmButton) {
        return Promise.resolve(false);
    }

    // Selesaikan konfirmasi sebelumnya jika modal dibuka kembali.
    if (confirmResolver) {
        confirmResolver(false);
        confirmResolver = null;
    }

    title.textContent = options.title ?? 'Konfirmasi';
    message.textContent = options.message ?? 'Apakah Anda yakin?';

    confirmAction = options.action ?? null;
    isConfirmProcessing = false;

    confirmButton.disabled = false;

    const buttonText = confirmButton.querySelector('[data-confirm-text]');
    if (buttonText) {
        buttonText.textContent = options.confirmText ?? 'Ya, Lanjutkan';
    } else {
        confirmButton.textContent = options.confirmText ?? 'Ya, Lanjutkan';
    }

    modal.classList.remove('invisible', 'opacity-0');
    modal.setAttribute('aria-hidden', 'false');

    if (card) {
        card.classList.remove('scale-95');
        card.classList.add('scale-100');
    }

    return new Promise((resolve) => {
        confirmResolver = resolve;
    });
}

function closeConfirm(result = false) {
    const modal = document.getElementById('confirmModal');

    if (!modal) return;

    modal.classList.add('opacity-0', 'invisible');
    modal.setAttribute('aria-hidden', 'true');

    const card = modal.querySelector('[role="dialog"]');

    if (card) {
        card.classList.remove('scale-100');
        card.classList.add('scale-95');
    }

    const resolver = confirmResolver;
    confirmResolver = null;
    confirmAction = null;
    isConfirmProcessing = false;

    resolver?.(result);
}

async function handleConfirm() {
    if (isConfirmProcessing) return;

    isConfirmProcessing = true;

    const confirmButton = document.getElementById('confirmButton');
    if (confirmButton) {
        confirmButton.disabled = true;
    }

    try {
        if (typeof confirmAction === 'function') {
            await confirmAction();
        }

        closeConfirm(true);
    } catch (error) {
        console.error('Konfirmasi gagal:', error);

        if (confirmButton) {
            confirmButton.disabled = false;
        }

        isConfirmProcessing = false;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const confirmButton = document.getElementById('confirmButton');
    const modal = document.getElementById('confirmModal');

    confirmButton?.addEventListener('click', handleConfirm);

    // Klik area overlay untuk membatalkan.
    modal?.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeConfirm(false);
        }
    });

    // Tombol Escape untuk membatalkan.
    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            modal?.getAttribute('aria-hidden') === 'false'
        ) {
            closeConfirm(false);
        }
    });
});
