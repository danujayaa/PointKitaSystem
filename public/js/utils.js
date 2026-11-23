function initNumberFormatter(selector = ".number-format", locale = "id-ID") {
    document.querySelectorAll(selector).forEach((input) => {
        if (input.dataset.formatterInitialized === "true") return;

        input.dataset.formatterInitialized = "true";

        input.addEventListener("input", function () {
            const value = this.value.replace(/\D/g, "");

            if (value === "") {
                this.value = "";
                return;
            }

            this.value = Number(value).toLocaleString(locale);
        });
    });
}

function removeNumberFormat(form) {
    form.querySelectorAll(".number-format").forEach((input) => {
        input.value = input.value.replace(/\./g, "").replace(/,/g, ".");
    });
}

document.addEventListener("DOMContentLoaded", function () {
    initNumberFormatter();

    document.body.addEventListener("submit", function (e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;

        removeNumberFormat(form);
    });
});

document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", function () {
        removeNumberFormat(this);
    });
});

window.formatRupiah = function (value) {
    const amount = Number(value ?? 0) || 0;

    return (
        "Rp " +
        amount.toLocaleString("id-ID", {
            maximumFractionDigits: 0,
        })
    );
};

window.formatCompactRupiah = function (value) {
    const amount = Number(value ?? 0) || 0;

    if (amount >= 1_000_000_000) {
        return (
            "Rp " +
            (amount / 1_000_000_000).toLocaleString("id-ID", {
                maximumFractionDigits: 1,
            }) +
            " M"
        );
    }

    if (amount >= 1_000_000) {
        return (
            "Rp " +
            (amount / 1_000_000).toLocaleString("id-ID", {
                maximumFractionDigits: 1,
            }) +
            " Jt"
        );
    }

    if (amount >= 1_000) {
        return (
            "Rp " +
            (amount / 1_000).toLocaleString("id-ID", {
                maximumFractionDigits: 1,
            }) +
            " Rb"
        );
    }

    return window.formatRupiah(amount);
};

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}

function formatStock(value) {
    const number = Number(value) || 0;

    return new Intl.NumberFormat("id-ID", {
        minimumFractionDigits: 0,
        maximumFractionDigits: 3,
    }).format(number);
}

function parseStock(value) {
    // "3.000" -> 3000, "3,5" -> 3.5, "" -> 0
    if (value === null || value === undefined || value === "") return 0;

    const str = String(value).trim();

    // Hapus pemisah ribuan titik, ganti koma desimal jadi titik
    const normalized = str.replace(/\./g, "").replace(",", ".");

    const n = Number(normalized);

    return isNaN(n) ? 0 : n;
}

function formatDateTime(dateString) {
    if (!dateString) return "-";

    const date = new Date(dateString);
    if (Number.isNaN(date.getTime())) return "-";

    return date.toLocaleString("id-ID", {
        day: "2-digit",
        month: "long",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: false,
        timeZone: "Asia/Jakarta",
    });
}

function formatNumber(value) {
    return Number(value || 0).toLocaleString("id-ID");
}
