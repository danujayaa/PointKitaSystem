<div id="payOverlay"
    class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-ink-main/50 p-3 backdrop-blur-sm sm:p-5">

    <div id="payModal"
        class="my-auto flex max-h-[94vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-2xl">

        <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
            <div>
                <h2 class="text-lg font-bold text-ink-main">Proses Pembayaran</h2>
                <p class="mt-1 text-xs text-ink-muted">Periksa nominal dan metode pembayaran.</p>
            </div>

            <button type="button" onclick="closePayment()" aria-label="Tutup pembayaran"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        <div id="payBody" class="min-h-0 flex-1 overflow-y-auto px-5 py-5 sm:px-6">
        </div>

        <div id="payFooter"
            class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">

            <button type="button" onclick="closePayment()"
                class="rounded-lg border border-surface-border bg-surface-card px-4 py-3 text-sm font-semibold text-ink-muted transition hover:bg-surface-ivory">
                Batal
            </button>

            <button type="button" onclick="konfirmasi()"
                class="rounded-lg bg-brand-800 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-900">
                Konfirmasi Bayar
            </button>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/qrcode.min.js') }}"></script>

    <script>
        /*
        |--------------------------------------------------------------------------
        | MEMBER SECTION
        |--------------------------------------------------------------------------
        */

        function memberSectionHtml() {
            if (selectedMember) {
                return `
                    <div class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-brand-100 bg-brand-50 p-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-brand-800">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="10" cy="7" r="3.5"/>
                                    <path d="M3.5 17c1-3.5 4-5.5 6.5-5.5s5.5 2 6.5 5.5"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-ink-main">${escapeHtml(selectedMember.name)}</p>
                                <p class="mt-1 truncate text-xs text-ink-muted">
                                    ${escapeHtml(selectedMember.phone)} · ${Number(selectedMember.points || 0).toLocaleString('id-ID')} poin
                                </p>
                            </div>
                        </div>

                        <button type="button" onclick="changeMember()"
                            class="shrink-0 rounded-lg border border-brand-200 bg-white px-3 py-2 text-xs font-bold text-brand-800 hover:bg-brand-50">
                            Ganti
                        </button>
                    </div>
                `;
            }

            return `
                <div class="mb-5 rounded-xl border border-surface-border p-4">
                    <p class="text-sm font-semibold text-ink-main">
                        Apakah pelanggan sudah menjadi member?
                    </p>
                    <p class="mt-1 text-xs leading-5 text-ink-muted">
                        Cari member menggunakan nomor HP atau daftarkan pelanggan baru.
                    </p>

                    <div class="mt-3 flex gap-2">
                        <input type="text" id="memberPhoneInput"
                            class="min-w-0 flex-1 rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                            placeholder="Nomor HP pelanggan"
                            inputmode="numeric" autocomplete="off"
                            onkeydown="if(event.key === 'Enter'){event.preventDefault();handleMemberSearch();}">

                        <button type="button" onclick="handleMemberSearch()"
                            class="rounded-lg border border-surface-border bg-surface-ivory px-4 py-2.5 text-sm font-semibold text-ink-main hover:bg-surface-subtle">
                            Cek
                        </button>
                    </div>

                    <div id="memberSearchResult" class="mt-3"></div>

                    <p class="mt-3 text-xs text-ink-subtle">
                        Lewati bagian ini jika pelanggan tidak ingin menjadi member.
                    </p>
                </div>
            `;
        }

        function renderMemberSection() {
            const section = document.getElementById('memberSection');
            if (section) section.innerHTML = memberSectionHtml();
        }


        function changeMember() {
            const prevPhone = selectedMember?.phone || '';
            selectedMember = null;
            renderPaymentModal();

            const phoneInput = document.getElementById('memberPhoneInput');
            if (phoneInput) {
                phoneInput.value = prevPhone;
                phoneInput.focus();
            }
        }


        async function handleMemberSearch() {
            if (isMemberBusy) return;

            const phoneInput = document.getElementById('memberPhoneInput');
            const phone = (phoneInput?.value || '').replace(/\D/g, '');
            const resultBox = document.getElementById('memberSearchResult');

            if (!phone) {
                resultBox.innerHTML = `
                    <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-sm text-red-700">
                        Masukkan nomor HP terlebih dahulu.
                    </div>
                `;
                return;
            }

            isMemberBusy = true;
            resultBox.innerHTML = `
                <p class="rounded-lg bg-surface-ivory px-3 py-2.5 text-sm text-ink-muted">
                    Mencari member...
                </p>
            `;

            try {
                const response = await fetch(
                    `${memberSearchUrl}?phone=${encodeURIComponent(phone)}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal mencari member.');
                }

                if (result.data) {
                    renderMemberFound(result.data);
                } else {
                    renderMemberNotFound(phone);
                }
            } catch (error) {
                resultBox.innerHTML = `
                    <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-sm text-red-700">
                        ${escapeHtml(error.message || 'Terjadi kesalahan saat mencari member.')}
                    </div>
                `;
            } finally {
                isMemberBusy = false;
            }
        }


        function renderMemberFound(customer) {
            const resultBox = document.getElementById('memberSearchResult');

            resultBox.innerHTML = `
                <div class="flex flex-wrap items-center gap-3 rounded-lg border border-brand-100 bg-brand-50 p-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-brand-800">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M4 10l4 4 8-9"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-ink-main">${escapeHtml(customer.name)}</p>
                        <p class="mt-1 text-xs text-ink-muted">
                            ${escapeHtml(customer.phone)} · ${Number(customer.points || 0).toLocaleString('id-ID')} poin
                        </p>
                    </div>

                    <button type="button"
                        onclick='selectMember(${JSON.stringify(customer)})'
                        class="rounded-lg bg-brand-800 px-3 py-2 text-sm font-bold text-white hover:bg-brand-900">
                        Pilih
                    </button>
                </div>
            `;
        }


        function renderMemberNotFound(phone) {
            const resultBox = document.getElementById('memberSearchResult');

            resultBox.innerHTML = `
                <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2.5 text-sm text-amber-800">
                    Nomor HP <strong>${escapeHtml(phone)}</strong> belum terdaftar sebagai member.
                </div>

                <div class="mt-3 rounded-lg border border-surface-border p-3">
                    <p class="mb-3 text-sm font-bold text-ink-main">Daftarkan Member Baru</p>

                    <input type="text" id="memberNewName"
                        class="w-full rounded-lg border border-surface-border px-3 py-2.5 text-sm outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="Nama pelanggan" autocomplete="off">

                    <div id="memberRegisterError" class="mt-2"></div>

                    <button type="button" id="memberRegisterBtn"
                        onclick="registerMember('${escapeHtml(phone)}')"
                        class="mt-3 w-full rounded-lg bg-brand-800 px-4 py-3 text-sm font-bold text-white hover:bg-brand-900">
                        Daftarkan &amp; Pilih Member
                    </button>
                </div>
            `;

            setTimeout(() => document.getElementById('memberNewName')?.focus(), 50);
        }


        async function registerMember(phone) {
            if (isMemberBusy) return;

            const nameInput = document.getElementById('memberNewName');
            const name = (nameInput?.value || '').trim();
            const errorBox = document.getElementById('memberRegisterError');

            errorBox.innerHTML = '';

            if (!name) {
                errorBox.innerHTML = `
                    <p class="text-sm text-red-700">Nama pelanggan wajib diisi.</p>
                `;
                return;
            }

            isMemberBusy = true;

            const registerBtn = document.getElementById('memberRegisterBtn');
            const originalLabel = registerBtn.innerHTML;

            registerBtn.disabled = true;
            registerBtn.textContent = 'Mendaftarkan...';

            try {
                const response = await fetch(memberStoreUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        name,
                        phone
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    const firstError = result.errors ?
                        Object.values(result.errors)[0]?.[0] :
                        null;

                    throw new Error(firstError || result.message || 'Gagal mendaftarkan member.');
                }

                selectMember(result.data);
            } catch (error) {
                errorBox.innerHTML = `
                    <p class="text-sm text-red-700">
                        ${escapeHtml(error.message || 'Gagal mendaftarkan member.')}
                    </p>
                `;

                registerBtn.disabled = false;
                registerBtn.innerHTML = originalLabel;
            } finally {
                isMemberBusy = false;
            }
        }

        function selectMember(customer) {
            selectedMember = customer;
            renderMemberSection();
        }

        function renderPromotionSection() {
            const section = document.getElementById('promotionSection');
            if (!section) return;

            const subtotal = getSubtotal();
            const discount = selectedPromotion
                ? calculatePromoDiscount(selectedPromotion, subtotal)
                : 0;

            if (selectedPromotion) {
                section.innerHTML = `
                    <div class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-brand-100 bg-brand-50 p-3">
                        <div class="min-w-0">
                            <p class="text-xs text-brand-800/80">Promo aktif</p>
                            <p class="mt-0.5 truncate text-sm font-bold text-brand-800">
                                ${escapeHtml(selectedPromotion.name)}
                            </p>
                            ${selectedPromotion.code ? `
                                <p class="mt-0.5 text-xs text-brand-800/80">Kode: ${escapeHtml(selectedPromotion.code)}</p>
                            ` : ''}
                            ${discount > 0 ? `
                                <p class="mt-1 text-xs font-semibold text-brand-800">
                                    Hemat: ${formatRupiah(discount)}
                                </p>
                            ` : ''}
                        </div>
                        <button type="button" onclick="removePromotion()"
                            class="shrink-0 rounded-lg border border-brand-200 bg-white px-3 py-2 text-xs font-bold text-brand-800 hover:bg-brand-50">
                            Hapus
                        </button>
                    </div>
                `;
                return;
            }

            if (!availablePromotions.length) {
                section.innerHTML = `
                    <div class="mb-5 rounded-xl border border-surface-border p-4">
                        <p class="text-sm font-semibold text-ink-main">Promo</p>
                        <p class="mt-1 text-xs text-ink-muted">Belum ada promo aktif saat ini.</p>
                    </div>
                `;
                return;
            }

            section.innerHTML = `
                <div class="mb-5 rounded-xl border border-surface-border p-4">
                    <p class="text-sm font-semibold text-ink-main">Punya kode promo?</p>
                    <p class="mt-1 text-xs text-ink-muted">Masukkan kode promo atau pilih dari daftar.</p>

                    <div class="mt-3 flex gap-2">
                        <input type="text" id="promoCodeInput"
                            class="min-w-0 flex-1 rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm uppercase outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                            placeholder="Contoh: MERDEKA17"
                            autocomplete="off"
                            onkeydown="if(event.key === 'Enter'){event.preventDefault();applyPromoCode();}">
                        <button type="button" onclick="applyPromoCode()"
                            class="rounded-lg border border-surface-border bg-surface-ivory px-4 py-2.5 text-sm font-semibold text-ink-main hover:bg-surface-subtle">
                            Pakai
                        </button>
                    </div>

                    <div id="promoError" class="mt-2 hidden text-xs text-red-600"></div>

                    <div class="mt-3">
                        <p class="mb-2 text-xs font-semibold text-ink-muted">Promo tersedia:</p>
                        <div class="space-y-1.5">
                            ${availablePromotions.map(p => {
                                const canApply = subtotal >= Number(p.min_purchase);
                                return `
                                    <button type="button"
                                        onclick="selectPromotion('${p.id}')"
                                        ${canApply ? '' : 'disabled'}
                                        class="flex w-full items-center justify-between gap-2 rounded-lg border border-surface-border px-3 py-2 text-left text-sm transition hover:border-brand-300 hover:bg-brand-50/40 disabled:cursor-not-allowed disabled:opacity-50">
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-ink-main">${escapeHtml(p.name)}</p>
                                            ${Number(p.min_purchase) > 0 ? `
                                                <p class="mt-0.5 text-xs text-ink-muted">Min. ${formatRupiah(p.min_purchase)}</p>
                                            ` : ''}
                                        </div>
                                        <span class="shrink-0 text-xs font-semibold text-brand-800">
                                            ${p.type === 'percentage'
                                                ? Number(p.value) + '%'
                                                : formatRupiah(p.value)}
                                        </span>
                                    </button>
                                `;
                            }).join('')}
                        </div>
                    </div>
                </div>
            `;
        }

        function applyPromoCode() {
            const input = document.getElementById('promoCodeInput');
            const errorBox = document.getElementById('promoError');
            if (!input) return;

            const code = input.value.trim().toUpperCase();
            if (!code) return;

            const promo = availablePromotions.find(p =>
                (p.code || '').toUpperCase() === code
            );

            if (!promo) {
                errorBox.textContent = 'Kode promo tidak ditemukan atau tidak aktif.';
                errorBox.classList.remove('hidden');
                return;
            }

            const subtotal = getSubtotal();
            if (subtotal < Number(promo.min_purchase)) {
                errorBox.textContent = `Minimal belanja ${formatRupiah(promo.min_purchase)} untuk promo ini.`;
                errorBox.classList.remove('hidden');
                return;
            }

            errorBox.classList.add('hidden');
            selectPromotion(promo.id);
        }

        function selectPromotion(id) {
            const promo = availablePromotions.find(p => String(p.id) === String(id));
            if (!promo) return;

            selectedPromotion = promo;
            renderPaymentModal();     // re-render untuk tampilkan promo terpilih
            updateTotals(getSubtotal());   // update total dengan diskon
        }

        function removePromotion() {
            selectedPromotion = null;
            renderPaymentModal();
            updateTotals(getSubtotal());
        }

        function calculatePromoDiscount(promo, subtotal) {
            if (!promo) return 0;
            if (subtotal < Number(promo.min_purchase)) return 0;

            let discount = 0;

            if (promo.type === 'percentage') {
                discount = subtotal * (Number(promo.value) / 100);
            } else if (promo.type === 'fixed_amount') {
                discount = Number(promo.value);
            }

            if (Number(promo.max_discount) > 0 && discount > Number(promo.max_discount)) {
                discount = Number(promo.max_discount);
            }

            return Math.max(0, Math.min(discount, subtotal));
        }

        /*
        |--------------------------------------------------------------------------
        | OPEN / RENDER PAYMENT MODAL
        |--------------------------------------------------------------------------
        */

        function renderPaymentModal() {
            const total = getTotal();

            document.getElementById('payBody').innerHTML = `
                <div class="mb-5 rounded-xl bg-brand-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-800">
                        Total Pembayaran
                    </p>
                    <p class="mt-2 text-2xl font-bold tracking-tight text-brand-800">
                        ${formatRupiah(total)}
                    </p>

                    ${selectedMember ? `
                                <p class="mt-3 text-xs font-medium text-brand-800">
                                    Member: ${escapeHtml(selectedMember.name)}
                                    (${Number(selectedMember.points || 0).toLocaleString('id-ID')} poin)
                                </p>
                            ` : ''}
                </div>

                <div id="memberSection"></div>
                <div id="promotionSection"></div>

                <div class="mb-2">
                    <p class="text-sm font-bold text-ink-main">Metode Pembayaran</p>
                    <p class="mt-1 text-xs text-ink-muted">Pilih metode pembayaran pelanggan.</p>
                </div>

                <div class="mb-5 grid grid-cols-2 gap-3">
                    ${paymentMethods.map(payment => {
                        const selected = payment.id === selMethod;

                        return `
                                    <button type="button"
                                        onclick="selectMethod('${payment.id}')"
                                        class="rounded-xl border p-4 text-left transition ${
                                            selected
                                                ? 'border-brand-500 bg-brand-50 ring-2 ring-brand-100'
                                                : 'border-surface-border bg-white hover:border-brand-300'
                                        }">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-bold ${selected ? 'text-brand-800' : 'text-ink-main'}">
                                                ${escapeHtml(payment.payment_method.name)}
                                            </span>
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border ${
                                                selected ? 'border-brand-700 bg-brand-700 text-white' : 'border-surface-border'
                                            }">
                                                ${selected ? '<span class="text-xs">✓</span>' : ''}
                                            </span>
                                        </span>
                                    </button>
                                `;
                    }).join('')}
                </div>

                <div id="cashSection"></div>
                <div id="qrisSection"></div>
            `;

            renderMemberSection();
            renderPromotionSection();
            renderPaymentSection();
        }

        function selectMethod(id) {
            selMethod = id;
            renderPaymentModal();
        }

        function getSelectedPayment() {
            return paymentMethods.find(payment => payment.id === selMethod);
        }

        function getPaymentCode() {
            const payment = getSelectedPayment();

            return payment?.payment_method?.code?.toLowerCase() || '';
        }

        function isCashPayment() {
            const payment = getSelectedPayment();
            if (!payment) return false;

            const name = (payment.payment_method.name || '').toLowerCase();
            const code = (payment.payment_method.code || '').toLowerCase();

            return name.includes('tunai') ||
                name.includes('cash') ||
                code === 'cash' ||
                code === 'tunai';
        }

        function isQrisPayment() {
            const payment = getSelectedPayment();
            if (!payment) return false;

            const name = (payment.payment_method.name || '').toLowerCase();
            const code = (payment.payment_method.code || '').toLowerCase();

            return name.includes('qris') || code === 'qris' || code === 'qris_demo';
        }

        /*
        |--------------------------------------------------------------------------
        | QRIS DINAMIS
        |--------------------------------------------------------------------------
        */

        async function renderDynamicQris(amount, renderId) {
            const container = document.getElementById('qrisDynamicContainer');
            if (!container) return;

            const canvas = container.querySelector('canvas');
            const status = container.querySelector('.qris-payment-status');

            if (!canvas || !status) return;

            amount = Math.round(amount);
            qrisAttemptAmount = null;

            if (qrisAttemptAmount !== amount) {
                qrisPaymentAttemptId = null;
                qrisAttemptAmount = amount;
            }

            try {
                if (typeof QRCode === 'undefined') {
                    throw new Error('Library QR Code belum dimuat.');
                }

                const response = await fetch(qrisDynamicUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        amount,
                        payment_attempt_id: qrisPaymentAttemptId
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Gagal membuat QRIS pembayaran.');
                }

                if (renderId !== paymentRenderId) return;

                if (!data.qr_string || !data.payment_attempt_id) {
                    throw new Error('Data QRIS tidak lengkap.');
                }

                qrisPaymentAttemptId = data.payment_attempt_id;
                qrisAttemptAmount = amount;

                await QRCode.toCanvas(canvas, data.qr_string, {
                    width: 240,
                    margin: 2,
                    errorCorrectionLevel: 'M'
                });

                if (renderId !== paymentRenderId) return;

            } catch (error) {
                if (renderId !== paymentRenderId) return;

                console.error('Gagal membuat QRIS:', error);
                status.textContent = error.message || 'Gagal membuat QRIS pembayaran.';
                status.className = 'qris-payment-status mt-3 text-center text-sm text-red-700';
            }
        }

        function resetQrisPaymentAttempt() {
            qrisPaymentAttemptId = null;
            qrisAttemptAmount = null;
        }

        function renderPaymentSection() {
            const cashSection = document.getElementById('cashSection');
            const qrisSection = document.getElementById('qrisSection');

            if (!cashSection || !qrisSection) return;

            const renderId = ++paymentRenderId;

            cashSection.innerHTML = '';
            qrisSection.innerHTML = '';

            if (isCashPayment()) {
                cashSection.innerHTML = `
                    <div class="rounded-xl border border-surface-border p-4">
                        <label for="cashInput" class="block text-sm font-semibold text-ink-main">
                            Uang yang diterima
                        </label>

                        <div class="mt-2 flex items-center rounded-lg border border-surface-border bg-white px-3 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-100">
                            <span class="text-sm font-semibold text-ink-muted">Rp</span>
                            <input type="text" id="cashInput"
                                class="w-full min-w-0 border-0 bg-transparent px-2 py-3 text-lg font-bold text-ink-main outline-none"
                                placeholder="0" inputmode="numeric" autocomplete="off"
                                oninput="calcChange()">
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-3 rounded-lg bg-surface-ivory px-3 py-3">
                            <span class="text-sm text-ink-muted">Kembalian</span>
                            <span id="changeVal" class="text-sm font-bold text-brand-800">—</span>
                        </div>
                    </div>
                `;
                return;
            }

            if (isQrisPayment()) {
                const total = Math.round(getTotal());

                if (!qrisSetting?.is_active) {
                    qrisSection.innerHTML = `
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-center">
                            <p class="text-sm font-bold text-red-800">QRIS Tidak Aktif</p>
                            <p class="mt-2 text-sm leading-6 text-red-700">
                                Aktifkan metode QRIS pada pengaturan toko sebelum menerima pembayaran.
                            </p>
                        </div>
                    `;
                    return;
                }

                qrisSection.innerHTML = `
                    <div id="qrisDynamicContainer" class="rounded-xl border border-surface-border bg-white p-4 text-center">
                        <p class="text-sm font-bold text-ink-main">Scan QRIS untuk Membayar</p>

                        <div class="mx-auto mt-4 flex min-h-[250px] w-full max-w-[280px] items-center justify-center rounded-xl bg-white p-2">
                            <canvas aria-label="QRIS pembayaran dinamis"></canvas>
                        </div>

                        <p class="mt-3 text-xl font-bold text-brand-800">${formatRupiah(total)}</p>

                        <p class="mt-2 text-xs leading-5 text-ink-muted">
                            Pastikan pembayaran sudah masuk sebelum mengonfirmasi.
                        </p>

                        <p class="qris-payment-status mt-3 text-center text-sm text-ink-muted">
                        </p>
                    </div>
                `;

                renderDynamicQris(total, renderId);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CHECKOUT
        |--------------------------------------------------------------------------
        */

        async function konfirmasi() {
            if (isProcessing) return;

            const payment = getSelectedPayment();

            if (!payment) {
                showToast({
                    type: 'warning',
                    title: 'Pilih Pembayaran',
                    message: 'Metode pembayaran belum dipilih.',
                });
                return;
            }

            // Validasi meja
            if (usesTable && orderType === 'dine_in' && !selectedTable) {
                showToast({
                    type:'warning',
                    title:'Pilih Meja',
                    message:'Pilih meja dulu untuk pesanan dine-in'
                });
                return;
            }

            const total = getTotal();
            let cashPaid = 0;

            if (isCashPayment()) {
                const cashInput = document.getElementById('cashInput');

                cashPaid = Number(
                    (cashInput?.value || '').replace(/\D/g, '')
                ) || 0;

                if (cashPaid <= 0) {
                    showToast({
                        type: 'warning',
                        title: 'Uang Belum Diisi',
                        message: 'Masukkan jumlah uang yang diterima.',
                    });
                    return;
                }

                if (cashPaid < total) {
                    showToast({
                        type: 'error',
                        title: 'Pembayaran Gagal',
                        message: 'Uang kurang Rp ' + formatRupiah(total - cashPaid),
                    });
                    return;
                }
            }

            // Items — deklarasi SETELAH semua validasi yang butuh payment
            const items = Object.values(cart)
                .filter(item => Number(item.qty) > 0)
                .map(item => ({
                    product_id: item.product_id,
                    product_variant_id: item.product_variant_id,
                    modifier_option_ids: item.modifier_option_ids,
                    quantity: Number(item.qty),
                    notes: item.notes,
                }));

            if (!items.length) {
                showToast({
                    type: 'warning',
                    title: 'Keranjang Kosong',
                    message: 'Tambahkan produk terlebih dahulu sebelum checkout.',
                });
                return;
            }

            // === PAYLOAD DIBUAT SETELAH SEMUA DATA SIAP ===
            const payload = {
                items,
                store_payment_method_id: payment.id,
                cash_paid: cashPaid,
                customer_id: selectedMember?.id || null,
                order_type: orderType,
                table_id: selectedTable?.id || null,
                promotion_id: selectedPromotion?.id || null,
                promotion_code: selectedPromotion?.code || null,
            };

            isProcessing = true;

            const footer = document.getElementById('payFooter');
            const originalFooter = footer.innerHTML;

            footer.innerHTML = `
                <button type="button" disabled
                    class="w-full cursor-wait rounded-lg bg-brand-800 px-4 py-3 text-sm font-bold text-white opacity-70">
                    Memproses Pembayaran...
                </button>
            `;

            try {
                const response = await fetch(checkoutUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok) {
                    if (result.errors) {
                        const firstError = Object.values(result.errors)[0]?.[0];
                        throw new Error(firstError || 'Data transaksi tidak valid.');
                    }

                    throw new Error(result.message || 'Gagal memproses transaksi.');
                }

                showPaymentSuccess(result.data);
            } catch (error) {
                console.error('Checkout error:', error);
                alert(error.message || 'Terjadi kesalahan saat memproses pembayaran.');
                footer.innerHTML = originalFooter;
            } finally {
                isProcessing = false;
            }
        }
    </script>
@endpush
