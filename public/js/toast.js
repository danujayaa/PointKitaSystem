(function () {
    const DURATION = 4000;
    const DEFAULT_TITLE = {
        success: "Berhasil",
        error: "Terjadi Kesalahan",
        warning: "Perhatian",
        info: "Informasi",
    };

    function buildToast({ type = "error", title, message }) {
        const tpl = document.getElementById("toast-tpl");
        const icon =
            document.getElementById(`toast-icon-${type}`) ||
            document.getElementById("toast-icon-info");
        if (!tpl) return null;

        const node = tpl.content.firstElementChild.cloneNode(true);
        node.classList.add(`toast--${type}`);

        // icon
        node.querySelector(".toast__icon").appendChild(
            icon.content.firstElementChild.cloneNode(true),
        );

        // body
        node.querySelector(".toast__title").textContent =
            title ?? DEFAULT_TITLE[type] ?? "";
        node.querySelector(".toast__message").textContent = message ?? "";

        // progress duration — selaraskan dengan DURATION
        const progress = node.querySelector(".toast__progress");
        progress.style.animationDuration = DURATION + "ms";

        return node;
    }

    function attachBehavior(node) {
        let timer;
        const progress = node.querySelector(".toast__progress");
        const dismiss = () => {
            clearTimeout(timer);
            node.classList.add("toast--leaving");
            node.addEventListener("animationend", () => node.remove(), {
                once: true,
            });
        };

        node.querySelector(".toast__close").addEventListener("click", dismiss);

        const start = () => {
            progress.style.animationPlayState = "running";
            timer = setTimeout(dismiss, DURATION);
        };
        const pause = () => {
            clearTimeout(timer);
            progress.style.animationPlayState = "paused";
        };

        // sync progress-animation → auto-dismiss
        node.addEventListener("mouseenter", pause);
        node.addEventListener("mouseleave", () => {
            // sisa durasi sederhana: beri 1.5s setelah un-hover
            clearTimeout(timer);
            progress.style.animationPlayState = "running";
            timer = setTimeout(dismiss, 1500);
        });

        start();
    }

    /**
     * showToast('Stok habis', 'warning')
     * showToast({ type:'error', title:'Gagal', message:'...' })
     */
    window.showToast = function (messageOrOpts, type = "error") {
        const container = document.getElementById("toast-container");
        if (!container) {
            console.warn("[toast]", messageOrOpts);
            return;
        }

        const opts =
            typeof messageOrOpts === "string"
                ? { type, message: messageOrOpts }
                : messageOrOpts;

        const node = buildToast(opts);
        if (!node) {
            console.warn("[toast]", opts);
            return;
        }

        container.appendChild(node);
        attachBehavior(node);
    };

    // Shortcut
    window.toastError = (m, t) => showToast(m, "error");
    window.toastWarning = (m, t) => showToast(m, "warning");
    window.toastSuccess = (m, t) => showToast(m, "success");
    window.toastInfo = (m, t) => showToast(m, "info");

    // Render initial flash dari server (jika ada)
    if (window.__INITIAL_TOAST__) {
        const t = window.__INITIAL_TOAST__;
        // defer 1 tick supaya layout siap
        setTimeout(
            () =>
                showToast({ type: t.type, title: t.title, message: t.message }),
            0,
        );
        delete window.__INITIAL_TOAST__;
    }
})();
