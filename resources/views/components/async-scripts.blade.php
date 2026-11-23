<script>
    (function() {
        'use strict';

        // ----------------------------------------------------------------------
        // ELEMENT UTAMA
        // ----------------------------------------------------------------------

        const modalOverlay = document.getElementById('asyncModalOverlay');
        const modalContent = document.getElementById('asyncModalContent');

        const drawerOverlay = document.getElementById('asyncDrawerOverlay');
        const drawerPanel = document.getElementById('asyncDrawerPanel');

        // Mencegah request lama menimpa konten request terbaru.
        let modalController = null;
        let drawerController = null;

        let modalRequestId = 0;
        let drawerRequestId = 0;

        // Mencegah timer penutupan drawer mengganggu drawer yang baru dibuka.
        let drawerCloseTimer = null;

        // ----------------------------------------------------------------------
        // UKURAN MODAL
        // ----------------------------------------------------------------------

        const WIDTH_SIZES = {
            sm: 'max-w-sm',
            md: 'max-w-md',
            lg: 'max-w-lg',
            xl: 'max-w-xl',
            '2xl': 'max-w-2xl',
            '3xl': 'max-w-3xl',
            '4xl': 'max-w-4xl',
            '5xl': 'max-w-5xl',
            '6xl': 'max-w-6xl',
            '7xl': 'max-w-7xl',
            full: 'max-w-full',
        };

        function applyModalSize(el, size) {
            if (!el) return;

            Object.values(WIDTH_SIZES).forEach((cls) => {
                el.classList.remove(cls);
            });

            const cls = WIDTH_SIZES[size] ?? WIDTH_SIZES['2xl'];

            el.classList.add(cls);
        }

        function applyDrawerSize(el, size) {
            if (!el) return;

            Object.values(WIDTH_SIZES).forEach((cls) => el.classList.remove(cls));

            // kalau sudah berupa class max-w-*, pakai langsung
            if (typeof size === 'string' && size.startsWith('max-w-')) {
                el.classList.add(size);
                return;
            }

            el.classList.add(WIDTH_SIZES[size] ?? WIDTH_SIZES['lg']);
        }

        const TOAST_STORAGE_KEY = 'pendingToast';

        /**
         * Escape HTML agar aman saat render manual.
         */
        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, function(s) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                } [s];
            });
        }

        /**
         * Ekstrak data toast dari HTML response (redirect follow / 200 HTML).
         * Simpan ke sessionStorage agar bertahan melewati reload.
         */
        function captureToastFromHtml(html) {
            if (!html) return;

            try {
                const doc = new DOMParser().parseFromString(html, 'text/html');

                // Prioritas 1: meta tag (jika nanti ditambahkan di layout)
                const meta = doc.querySelector('meta[name="toast-data"]');
                if (meta) {
                    const content = meta.getAttribute('content');
                    if (content) {
                        sessionStorage.setItem(TOAST_STORAGE_KEY, content);
                        return;
                    }
                }

                // Prioritas 2: ekstrak dari DOM #toast
                const toastEl = doc.querySelector('#toast');
                if (!toastEl) return;

                const typeMatch = (toastEl.className || '').match(/toast--(\w+)/);
                const titleEl = toastEl.querySelector('.toast__title');
                const messageEl = toastEl.querySelector('.toast__message');

                const title = titleEl?.textContent?.trim() || '';
                const message = messageEl?.textContent?.trim() || '';

                if (!title && !message) return;

                sessionStorage.setItem(TOAST_STORAGE_KEY, JSON.stringify({
                    type: typeMatch ? typeMatch[1] : 'info',
                    title: title,
                    message: message,
                }));
            } catch (e) {
                console.error('[TOAST] Gagal capture dari HTML:', e);
            }
        }

        /**
         * Ekstrak toast dari JSON response (jika controller return JSON untuk AJAX).
         */
        function captureToastFromJson(data) {
            if (!data || !data.toast) return;

            try {
                sessionStorage.setItem(TOAST_STORAGE_KEY, JSON.stringify(data.toast));
            } catch (e) {
                console.error('[TOAST] Gagal simpan toast JSON:', e);
            }
        }

        /**
         * Simpan toast ke sessionStorage sebelum window.location.reload().
         * Dipanggil saat fetch() follow redirect (flash sudah habis di request #1).
         */
        async function persistToastBeforeReload(res) {
            try {
                const contentType = res.headers.get('content-type') || '';

                if (contentType.includes('application/json')) {
                    const data = await res.json();
                    captureToastFromJson(data);
                    return;
                }

                const html = await res.text();
                captureToastFromHtml(html);
            } catch (e) {
                console.error('[TOAST] Gagal persist toast:', e);
            }
        }

        /**
         * Render toast dari sessionStorage setelah reload.
         * Dipanggil saat DOMContentLoaded.
         */
        function renderPendingToast() {
            let raw;
            try {
                raw = sessionStorage.getItem(TOAST_STORAGE_KEY);
            } catch (e) {
                return;
            }

            if (!raw) return;

            // Hapus supaya tidak render dobel
            try {
                sessionStorage.removeItem(TOAST_STORAGE_KEY);
            } catch (e) {}

            let toast;
            try {
                toast = JSON.parse(raw);
            } catch (e) {
                console.error('[TOAST] Data tidak valid:', raw);
                return;
            }

            if (!toast || (!toast.title && !toast.message)) return;

            // Kalau #toast-container sudah ada (PHP render), jangan dobel
            if (document.getElementById('toast-container')) return;

            const type = toast.type || 'info';

            const icons = {
                success: '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10l4 4 8-7"/></svg>',
                error: '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="10" cy="10" r="8"/><line x1="7" y1="7" x2="13" y2="13"/><line x1="13" y1="7" x2="7" y2="13"/></svg>',
                warning: '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2L2 17h16L10 2z"/><line x1="10" y1="9" x2="10" y2="13"/><circle cx="10" cy="15.5" r="0.5" fill="currentColor" stroke="none"/></svg>',
                info: '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="10" cy="10" r="8"/><line x1="10" y1="7" x2="10" y2="10"/><circle cx="10" cy="13.5" r="0.5" fill="currentColor" stroke="none"/></svg>',
            };

            const container = document.createElement('div');
            container.id = 'toast-container';
            container.setAttribute('aria-live', 'polite');
            container.setAttribute('aria-atomic', 'true');

            const toastEl = document.createElement('div');
            toastEl.id = 'toast';
            toastEl.className = 'toast toast--' + type;
            toastEl.setAttribute('role', 'alert');

            toastEl.innerHTML = [
                '<div class="toast__icon">',
                icons[type] || icons.info,
                '</div>',
                '<div class="toast__body">',
                '<p class="toast__title">',
                escapeHtml(toast.title || ''),
                '</p>',
                '<p class="toast__message">',
                escapeHtml(toast.message || ''),
                '</p>',
                '</div>',
                '<div class="toast__progress" id="toast-progress"></div>',
                '<button class="toast__close" onclick="dismissToast()" aria-label="Tutup">',
                '<svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">',
                '<line x1="1" y1="1" x2="13" y2="13"/><line x1="13" y1="1" x2="1" y2="13"/>',
                '</svg></button>',
            ].join('');

            container.appendChild(toastEl);
            document.body.appendChild(container);

            // Pastikan dismissToast tersedia
            if (typeof window.dismissToast !== 'function') {
                window.dismissToast = function() {
                    const c = document.getElementById('toast-container');
                    if (c) c.remove();
                };
            }

            // Auto-dismiss 4 detik
            setTimeout(function() {
                window.dismissToast();
            }, 4000);
        }

        // Render toast pending setelah DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderPendingToast);
        } else {
            // DOM sudah ready (script di-include setelah body)
            renderPendingToast();
        }

        // ----------------------------------------------------------------------
        // SKELETON LOADING
        // ----------------------------------------------------------------------
        function renderSkeletonLoading(type = 'modal') {
            const isDrawer = type === 'drawer';
            const itemCount = isDrawer ? 4 : 3;

            const skeletonItems = Array.from({
                    length: itemCount
                },
                () => `
                    <div class="rounded-xl border border-surface-border p-3">
                        <div class="h-3 w-1/3 rounded bg-surface-subtle"></div>
                        <div class="mt-3 h-9 w-full rounded-lg bg-surface-subtle"></div>
                    </div>
                `
            ).join('');

            return `
                <div class="animate-pulse space-y-5 p-5">
                    <div class="flex items-center justify-between">
                        <div class="space-y-2">
                            <div class="h-4 w-36 rounded-md bg-surface-subtle"></div>
                            <div class="h-3 w-52 rounded-md bg-surface-subtle"></div>
                        </div>

                        <div class="h-9 w-9 rounded-lg bg-surface-subtle"></div>
                    </div>

                    <div class="space-y-3">
                        ${skeletonItems}
                    </div>

                    <div class="flex justify-end gap-2">
                        <div class="h-10 w-24 rounded-lg bg-surface-subtle"></div>
                        <div class="h-10 w-28 rounded-lg bg-brand-100"></div>
                    </div>
                </div>
            `;
        }

        // ----------------------------------------------------------------------
        // HELPER REQUEST
        // ----------------------------------------------------------------------

        function getRequestHeaders(extraHeaders = {}) {
            return {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json, text/html',
                ...extraHeaders,
            };
        }

        function renderRequestError(container, message) {
            if (!container) return;

            const wrapper = document.createElement('div');
            wrapper.className = 'p-6 text-sm text-red-600';
            wrapper.textContent = message || 'Terjadi kesalahan. Silakan coba kembali.';

            container.replaceChildren(wrapper);
        }

        function isHtmlResponse(response) {
            const contentType = response.headers.get('content-type') || '';

            return contentType.includes('text/html');
        }

        function getFormData(form, submitter = null) {
            // FormData dengan submitter mempertahankan name/value tombol submit.
            try {
                return submitter ?
                    new FormData(form, submitter) :
                    new FormData(form);
            } catch {
                const data = new FormData(form);

                if (submitter?.name) {
                    data.append(submitter.name, submitter.value);
                }

                return data;
            }
        }

        function buildRequestUrl(url, formData) {
            const target = new URL(url, window.location.href);

            for (const [key, value] of formData.entries()) {
                if (value instanceof File) continue;

                target.searchParams.append(key, value);
            }

            return target.toString();
        }

        async function submitAsyncForm(form, submitter = null) {
            const method = (form.method || 'GET').toUpperCase();
            const formData = getFormData(form, submitter);

            const options = {
                method,
                headers: getRequestHeaders(),
            };

            let url = form.action || window.location.href;

            if (method === 'GET' || method === 'HEAD') {
                url = buildRequestUrl(url, formData);
            } else {
                options.body = formData;
            }

            return fetch(url, options);
        }

        // ----------------------------------------------------------------------
        // OPEN / CLOSE MODAL
        // ----------------------------------------------------------------------

        window.openAsyncModal = async function(url) {
            if (!modalOverlay || !modalContent) {
                console.error('Elemen async modal tidak ditemukan.');
                return;
            }

            // Batalkan request sebelumnya.
            modalController?.abort();

            modalController = new AbortController();

            const controller = modalController;
            const requestId = ++modalRequestId;

            modalContent.innerHTML = renderSkeletonLoading('modal');

            modalOverlay.classList.remove('hidden');
            modalOverlay.classList.add('flex');

            applyModalSize(modalContent, null);

            try {
                const res = await fetch(url, {
                    headers: getRequestHeaders(),
                    signal: controller.signal,
                });

                if (!res.ok) {
                    throw new Error('Gagal memuat form.');
                }

                const html = await res.text();

                // Abaikan hasil request yang sudah tidak relevan.
                if (
                    controller.signal.aborted ||
                    requestId !== modalRequestId
                ) {
                    return;
                }

                modalContent.innerHTML = html;

                const sizeRoot = modalContent.querySelector('[data-modal-size]');
                const size = sizeRoot?.dataset.modalSize ?? null;

                applyModalSize(modalContent, size);

                bindModalForm();
                runInit(modalContent);

                window.reformatNumberInputs(modalContent);

            } catch (e) {
                if (e.name === 'AbortError') return;

                if (requestId !== modalRequestId) return;

                renderRequestError(modalContent, e.message);
            }
        };

        window.closeAsyncModal = function() {
            if (!modalOverlay || !modalContent) return;

            // Membuat hasil request yang sedang berjalan tidak berlaku.
            modalRequestId++;

            modalController?.abort();
            modalController = null;

            modalOverlay.classList.add('hidden');
            modalOverlay.classList.remove('flex');

            modalContent.innerHTML = '';
        };

        // ----------------------------------------------------------------------
        // OPEN / CLOSE DRAWER
        // ----------------------------------------------------------------------

        window.openAsyncDrawer = async function(url) {
            if (!drawerOverlay || !drawerPanel) {
                console.error('Elemen async drawer tidak ditemukan.');
                return;
            }

            // Batalkan timer penutupan sebelumnya.
            if (drawerCloseTimer) {
                clearTimeout(drawerCloseTimer);
                drawerCloseTimer = null;
            }

            // Batalkan request sebelumnya.
            drawerController?.abort();

            drawerController = new AbortController();

            const controller = drawerController;
            const requestId = ++drawerRequestId;

            drawerPanel.innerHTML = renderSkeletonLoading('drawer');

            drawerOverlay.classList.remove('hidden');

            applyDrawerSize(drawerPanel, null);

            requestAnimationFrame(() => {
                if (requestId === drawerRequestId) {
                    drawerPanel.classList.remove('translate-x-full');
                }
            });

            try {
                const res = await fetch(url, {
                    headers: getRequestHeaders(),
                    signal: controller.signal,
                });

                if (!res.ok) {
                    throw new Error('Gagal memuat detail.');
                }

                const html = await res.text();

                if (
                    controller.signal.aborted ||
                    requestId !== drawerRequestId
                ) {
                    return;
                }

                drawerPanel.innerHTML = html;

                const sizeRoot = drawerPanel.querySelector('[data-drawer-size]');
                const size = sizeRoot?.dataset.drawerSize ?? null;
                applyDrawerSize(drawerPanel, size);

                bindDrawerForms();
                runInit(drawerPanel);

                window.reformatNumberInputs(drawerPanel);

            } catch (e) {
                if (e.name === 'AbortError') return;

                if (requestId !== drawerRequestId) return;

                renderRequestError(drawerPanel, e.message);
            }
        };

        window.closeAsyncDrawer = function() {
            if (!drawerOverlay || !drawerPanel) return;

            // Batalkan request yang masih berjalan.
            drawerRequestId++;

            drawerController?.abort();
            drawerController = null;

            if (drawerCloseTimer) {
                clearTimeout(drawerCloseTimer);
            }

            drawerPanel.classList.add('translate-x-full');

            drawerCloseTimer = setTimeout(() => {
                // Jangan sembunyikan drawer jika sudah dibuka kembali.
                if (!drawerPanel.classList.contains('translate-x-full')) {
                    return;
                }

                drawerOverlay.classList.add('hidden');
                drawerPanel.innerHTML = '';

                drawerCloseTimer = null;
            }, 300);
        };

        // ----------------------------------------------------------------------
        // KONFIRMASI
        // ----------------------------------------------------------------------

        window.confirmSubmit = async function(form) {
            if (!form) return false;

            // Dukung dua bentuk:
            // 1. HTMLFormElement → baca dataset
            // 2. Object { dataset: { confirm, confirmTitle, confirmText } }
            const dataset = form.dataset ?? {};

            const isForm = form instanceof HTMLFormElement;

            // Kalau form tanpa data-confirm → langsung true
            if (isForm && !form.hasAttribute('data-confirm')) {
                return true;
            }

            // Kalau object tanpa dataset.confirm → langsung true
            if (!isForm && !dataset.confirm) {
                return true;
            }

            const message = dataset.confirm || 'Apakah Anda yakin?';
            const title = dataset.confirmTitle || 'Konfirmasi';
            const confirmText = dataset.confirmText || 'Ya, Lanjutkan';

            // Fallback kalau openConfirm tidak tersedia
            if (typeof window.openConfirm !== 'function') {
                return window.confirm(message);
            }

            try {
                const result = await window.openConfirm({
                    title,
                    message,
                    confirmText,
                });

                return result === true;
            } catch (error) {
                console.error('Gagal membuka konfirmasi:', error);
                return false;
            }
        };

        // ----------------------------------------------------------------------
        // HELPER SUBMIT FORM
        // ----------------------------------------------------------------------

        function getSubmitButton(form, submitter = null) {
            if (
                submitter instanceof HTMLButtonElement ||
                submitter instanceof HTMLInputElement
            ) {
                return submitter;
            }

            return form.querySelector(
                '[type="submit"], button:not([type])'
            );
        }

        function showSubmitOverlay(form, label = 'Menyimpan data') {
            if (!form || form.querySelector('[data-submit-overlay]')) {
                return;
            }

            // Pastikan form memiliki positioning context.
            if (getComputedStyle(form).position === 'static') {
                form.classList.add('relative');
                form.dataset.overlayPositionAdded = '1';
            }

            form.setAttribute('aria-busy', 'true');

            const overlay = document.createElement('div');

            overlay.dataset.submitOverlay = '';

            overlay.className = [
                'absolute inset-0 z-40',
                'flex items-center justify-center',
                'rounded-[inherit]',
                'bg-white/80 backdrop-blur-[2px]',
                'transition-opacity duration-200'
            ].join(' ');

            overlay.setAttribute('role', 'status');
            overlay.setAttribute('aria-live', 'polite');

            overlay.innerHTML = `
                <div class="flex flex-col items-center gap-3 px-6 py-5 text-center">

                    <div class="
                        flex h-11 w-11 items-center justify-center
                        rounded-full border-[3px] border-brand-100
                        border-t-brand-700 animate-spin
                    ">
                    </div>

                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-ink-main">
                            ${escapeHtml(label)}
                        </p>

                        <p class="text-xs text-ink-muted">
                            Mohon tunggu sebentar...
                        </p>
                    </div>

                </div>
            `;

            form.appendChild(overlay);
        }

        /**
         * Menghilangkan loading overlay.
         */
        function hideSubmitOverlay(form) {
            if (!form) return;

            form.querySelector('[data-submit-overlay]')?.remove();

            form.removeAttribute('aria-busy');

            if (form.dataset.overlayPositionAdded === '1') {
                form.classList.remove('relative');
                delete form.dataset.overlayPositionAdded;
            }
        }

        function lockForm(form) {
            if (form.dataset.submitting === '1') {
                return false;
            }

            form.dataset.submitting = '1';

            return true;
        }

        function unlockForm(form) {
            delete form.dataset.submitting;
        }

        // ----------------------------------------------------------------------
        // RESPONSE VALIDASI
        // ----------------------------------------------------------------------

        async function handleValidationResponse(response, form, container, type) {
            const contentType = response.headers.get('content-type') || '';

            if (contentType.includes('application/json')) {
                const data = await response.json();

                renderFormErrors(form, data.errors || {});

                return;
            }

            const html = await response.text();

            if (html.trim()) {
                container.innerHTML = html;

                if (type === 'modal') {
                    const sizeRoot = container.querySelector('[data-modal-size]');
                    const size = sizeRoot?.dataset.modalSize ?? null;
                    applyModalSize(container, size);
                    bindModalForm();
                } else {
                    const sizeRoot = container.querySelector('[data-drawer-size]');
                    const size = sizeRoot?.dataset.drawerSize ?? null;
                    applyDrawerSize(container, size);
                    bindDrawerForms();
                }

                runInit(container);
                window.reformatNumberInputs(container);

                return;
            }

            showToast({
                type: 'error',
                title: 'Data Tidak Valid',
                message: 'Silakan periksa kembali isian Anda.',
            });

        }

        // ----------------------------------------------------------------------
        // FORM MODAL
        // ----------------------------------------------------------------------

        function bindModalForm() {
            if (!modalContent) return;

            modalContent.querySelectorAll('form[data-async-form]').forEach((form) => {
                if (form.dataset.bound === '1') return;

                form.dataset.bound = '1';

                form.addEventListener('submit', async (ev) => {
                    ev.preventDefault();

                    if (!lockForm(form)) return;

                    const submitter = ev.submitter || null;
                    const btn = getSubmitButton(form, submitter);

                    const confirmed = await window.confirmSubmit(form);

                    if (!confirmed) {
                        unlockForm(form);
                        return;
                    }

                    showSubmitOverlay(form, 'Menyimpan data');

                    try {
                        const res = await submitAsyncForm(form, submitter);
                        if (res.redirected) {
                            await persistToastBeforeReload(res);

                            window.location.reload();
                            return;
                        }

                        // Validasi gagal.
                        if (res.status === 422) {
                            await handleValidationResponse(
                                res,
                                form,
                                modalContent,
                                'modal'
                            );

                            return;
                        }

                        if (!res.ok) {
                            throw new Error('Gagal menyimpan data.');
                        }
                        await persistToastBeforeReload(res);

                        window.location.reload();

                    } catch (e) {
                        if (e.name !== 'AbortError') {
                            alert(e.message || 'Terjadi kesalahan.');
                        }
                    } finally {
                        hideSubmitOverlay(form);
                        unlockForm(form);
                    }
                });
            });
        }

        // ----------------------------------------------------------------------
        // FORM DRAWER
        // ----------------------------------------------------------------------

        function bindDrawerForms() {
            if (!drawerPanel) return;

            drawerPanel.querySelectorAll('form').forEach((form) => {
                if (form.dataset.bound === '1') return;

                form.dataset.bound = '1';

                form.addEventListener('submit', async (ev) => {
                    ev.preventDefault();

                    if (!lockForm(form)) return;

                    const submitter = ev.submitter || null;
                    const btn = getSubmitButton(form, submitter);

                    const confirmed = await window.confirmSubmit(form);

                    if (!confirmed) {
                        unlockForm(form);
                        return;
                    }

                    showSubmitOverlay(form, 'Memproses data');

                    try {
                        const res = await submitAsyncForm(form, submitter);

                        if (res.redirected) {
                            await persistToastBeforeReload(res);

                            window.location.reload();
                            return;
                        }

                        if (res.status === 422) {
                            await handleValidationResponse(
                                res,
                                form,
                                drawerPanel,
                                'drawer'
                            );

                            return;
                        }

                        if (!res.ok) {
                            throw new Error('Gagal memproses data.');
                        }

                        await persistToastBeforeReload(res);

                        window.location.reload();

                    } catch (e) {
                        if (e.name !== 'AbortError') {
                            alert(e.message || 'Terjadi kesalahan.');
                        }
                    } finally {
                        hideSubmitOverlay(form);
                        unlockForm(form);
                    }
                });
            });
        }

        // ----------------------------------------------------------------------
        // HANDLER GLOBAL [data-confirm] DI LUAR MODAL/DRAWER
        // ----------------------------------------------------------------------

        document.addEventListener('submit', async (e) => {
            const form = e.target;

            if (!(form instanceof HTMLFormElement)) return;

            if (!form.matches('form[data-confirm]')) return;

            // Form modal/drawer ditangani oleh bind masing-masing.
            if (form.closest('#asyncModalContent, #asyncDrawerPanel')) {
                return;
            }

            // Submit ulang yang sudah dikonfirmasi.
            if (form.dataset.confirmBypass === '1') {
                delete form.dataset.confirmBypass;
                return;
            }

            e.preventDefault();

            if (!lockForm(form)) return;

            const submitter = e.submitter || null;

            try {
                const confirmed = await window.confirmSubmit(form);

                if (!confirmed) return;

                // requestSubmit mempertahankan validasi native dan submitter.
                form.dataset.confirmBypass = '1';

                if (submitter && submitter.form === form) {
                    form.requestSubmit(submitter);
                } else {
                    form.requestSubmit();
                }

            } catch (error) {
                delete form.dataset.confirmBypass;
                console.error('Gagal mengirim form:', error);

            } finally {
                unlockForm(form);
            }
        });

        // ----------------------------------------------------------------------
        // INIT MODUL OPSIONAL
        // Partial cukup tandai data-init="nama".
        // Modul didaftarkan melalui window.INIT.
        // ----------------------------------------------------------------------

        window.INIT = window.INIT || {};

        function runInit(root) {
            if (!root) return;

            const elements = [];

            if (root.matches?.('[data-init]')) {
                elements.push(root);
            }

            elements.push(...root.querySelectorAll('[data-init]'));

            elements.forEach((el) => {
                const name = el.dataset.init;

                if (!name) return;

                const fn = window.INIT[name];

                if (typeof fn !== 'function') return;

                try {
                    fn(el);
                } catch (error) {
                    console.error(`Gagal menjalankan INIT "${name}":`, error);
                }
            });
        }

        // ----------------------------------------------------------------------
        // DELEGATION AKSI [data-action] DI MODAL/DRAWER
        // ----------------------------------------------------------------------

        window.ACTIONS = window.ACTIONS || {};

        document.addEventListener('click', (e) => {
            const target = e.target;

            if (!(target instanceof Element)) return;

            const btn = target.closest('[data-action]');

            if (!btn) return;

            const scope = btn.closest(
                '#asyncModalContent, #asyncDrawerPanel'
            );

            if (!scope) return;

            const handler = window.ACTIONS[btn.dataset.action];

            if (typeof handler !== 'function') return;

            try {
                const result = handler(btn, btn.dataset.id, scope);

                if (result instanceof Promise) {
                    result.catch((error) => {
                        console.error('Aksi gagal:', error);
                    });
                }
            } catch (error) {
                console.error('Aksi gagal:', error);
            }
        });

        // ----------------------------------------------------------------------
        // TUTUP MODAL / DRAWER
        // ----------------------------------------------------------------------

        modalOverlay?.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                window.closeAsyncModal();
            }
        });

        drawerOverlay?.addEventListener('click', (e) => {
            if (e.target === drawerOverlay) {
                window.closeAsyncDrawer();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;

            if (
                modalOverlay &&
                !modalOverlay.classList.contains('hidden')
            ) {
                window.closeAsyncModal();
            }

            if (
                drawerOverlay &&
                !drawerOverlay.classList.contains('hidden')
            ) {
                window.closeAsyncDrawer();
            }
        });

        // ----------------------------------------------------------------------
        // NUMBER FORMAT INDONESIA
        // ----------------------------------------------------------------------

        window.formatNumberID = function(raw) {
            const digits = String(raw ?? '').replace(/\D/g, '');

            if (!digits) return '';

            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        };

        window.parseNumberID = function(formatted) {
            return String(formatted ?? '').replace(/\D/g, '');
        };

        document.addEventListener('input', (e) => {
            const target = e.target;

            if (!(target instanceof HTMLInputElement)) return;

            const el = target.closest('[data-number-format]');

            if (!el) return;

            // Selection range tidak didukung oleh input number.
            if (
                ['number', 'date', 'datetime-local', 'month', 'time', 'week']
                .includes(el.type)
            ) {
                return;
            }

            const start = el.selectionStart;
            const end = el.selectionEnd;

            if (start === null || end === null) {
                el.value = window.formatNumberID(el.value);
                return;
            }

            const cursorFromEnd = el.value.length - start;

            const formatted = window.formatNumberID(el.value);

            el.value = formatted;

            const newPos = Math.max(
                0,
                formatted.length - cursorFromEnd
            );

            el.setSelectionRange(newPos, newPos);
        });

        // Ubah nilai tampilan menjadi angka asli sebelum submit.
        document.addEventListener('submit', (e) => {
            const form = e.target;

            if (!(form instanceof HTMLFormElement)) return;

            form.querySelectorAll('[data-number-format]').forEach((el) => {
                el.value = window.parseNumberID(el.value);
            });
        }, true);

        window.reformatNumberInputs = function(root = document) {
            root.querySelectorAll('[data-number-format]').forEach((el) => {
                if (el.value) {
                    el.value = window.formatNumberID(el.value);
                }
            });
        };

        // ----------------------------------------------------------------------
        // ADD ITEM ROW (TEMPLATE)
        // ----------------------------------------------------------------------

        window.addItemRow = function(containerId, templateId) {
            const wrap = document.getElementById(containerId);
            const tpl = document.getElementById(templateId);

            if (!wrap) {
                console.error(`Container #${containerId} tidak ditemukan.`);
                return;
            }

            if (!tpl) {
                console.error(`Template #${templateId} tidak ditemukan.`);
                return;
            }

            // Cari indeks terbesar agar tidak terjadi duplikasi
            // setelah salah satu baris dihapus.
            let maxIndex = -1;

            wrap.querySelectorAll('[name]').forEach((el) => {
                const match = el.name.match(/\[(\d+)\]/);

                if (match) {
                    maxIndex = Math.max(maxIndex, Number(match[1]));
                }
            });

            const idx = maxIndex + 1;

            const html = tpl.innerHTML.replaceAll(
                '__INDEX__',
                String(idx)
            );

            wrap.insertAdjacentHTML('beforeend', html);

            const newRow = wrap.lastElementChild;

            if (newRow) {
                window.reformatNumberInputs(newRow);
            }

            return newRow;
        };

        // ----------------------------------------------------------------------
        // FORM VALIDATION ERROR
        // ----------------------------------------------------------------------

        function normalizeFieldName(name) {
            return String(name ?? '')
                .replace(/\[(\w+)\]/g, '.$1')
                .replace(/^\./, '');
        }

        function findErrorInput(form, field) {
            const normalizedField = normalizeFieldName(field);

            return Array.from(form.elements).find((el) => {
                if (!el.name) return false;

                return normalizeFieldName(el.name) === normalizedField;
            }) || null;
        }

        function renderFormErrors(form, errors) {
            if (!form) return;

            // Hapus error lama.
            form.querySelectorAll('[data-form-error]').forEach((el) => {
                el.remove();
            });

            form.querySelectorAll('[data-error-for]').forEach((el) => {
                el.textContent = '';
            });

            form.querySelectorAll(
                '.border-red-400, .ring-red-100'
            ).forEach((el) => {
                el.classList.remove(
                    'border-red-400',
                    'ring-2',
                    'ring-red-100'
                );
            });

            const entries = Object.entries(errors || {});

            const messages = entries.flatMap(([, value]) => {
                return Array.isArray(value) ? value : [value];
            }).filter(Boolean);

            // Ringkasan error di bagian atas form.
            if (messages.length) {
                const box = document.createElement('div');

                box.setAttribute('data-form-error', '');

                box.className =
                    'mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700';

                const list = document.createElement('ul');

                list.className = 'list-inside list-disc space-y-1';

                messages.forEach((message) => {
                    const item = document.createElement('li');

                    item.textContent = message;

                    list.appendChild(item);
                });

                box.appendChild(list);

                const body = form.querySelector('.min-h-0.flex-1') || form;

                body.prepend(box);
            }

            // Tandai input dan tampilkan pesan per field.
            entries.forEach(([field, value]) => {
                const fieldMessages = Array.isArray(value) ? value : [value];

                const input = findErrorInput(form, field);

                if (input) {
                    input.classList.add(
                        'border-red-400',
                        'ring-2',
                        'ring-red-100'
                    );
                }

                // Cari input array jika error mengacu pada nama parent.
                if (!input) {
                    const prefix = `${field}.`;

                    Array.from(form.elements).forEach((el) => {
                        if (
                            el.name &&
                            normalizeFieldName(el.name).startsWith(prefix)
                        ) {
                            el.classList.add(
                                'border-red-400',
                                'ring-2',
                                'ring-red-100'
                            );
                        }
                    });
                }

                // Cari elemen pesan error dengan membandingkan atribut,
                // bukan menyusun selector dari input pengguna.
                const errorSpan = Array.from(
                    form.querySelectorAll('[data-error-for]')
                ).find((el) => el.dataset.errorFor === field);

                if (errorSpan) {
                    errorSpan.textContent = fieldMessages[0] || '';
                }
            });

            const firstError = form.querySelector(
                '.border-red-400'
            );

            if (firstError) {
                firstError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                });

                firstError.focus?.({
                    preventScroll: true,
                });
            } else {
                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start',
                });
            }
        }

    })();
</script>
