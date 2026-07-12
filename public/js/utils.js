function initNumberFormatter(selector = ".number-format", locale = "id-ID") {

    document.querySelectorAll(selector).forEach(input => {

        input.addEventListener("input", function () {

            let value = this.value.replace(/\D/g, "");

            if (value === "") {
                this.value = "";
                return;
            }

            this.value = Number(value).toLocaleString(locale);

        });

    });

}

document.addEventListener("DOMContentLoaded", function () {
    initNumberFormatter();
});

function removeNumberFormat(form) {
    form.querySelectorAll('.number-format').forEach(input => {
        input.value = input.value.replace(/\./g, '');
    });
}

document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function () {
        removeNumberFormat(this);
    });
});
