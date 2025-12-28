document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("flightSearchForm");
    const resultBox = document.getElementById("flight-result");

    if (!form || !resultBox) return;

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const from = document.querySelector('[name="from"]').value;
        const to = document.querySelector('[name="to"]').value;
        const date = document.querySelector('[name="date"]').value;
        const sort = document.querySelector('[name="sort"]')?.value ?? "";

        let params = new URLSearchParams({
            from: from,
            to: to,
            date: date,
            sort: sort,
        });

        resultBox.innerHTML = `
            <div style="text-align:center; padding:20px;">
                <strong>🔍 Mencari penerbangan...</strong>
            </div>
        `;

        fetch(`/search?${params.toString()}`, {
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                Accept: "text/html",
            },
        })
            .then((response) => {
                if (!response.ok) throw new Error("Gagal mengambil data");
                return response.text();
            })
            .then((html) => {
                resultBox.innerHTML = html;
            })
            .catch((err) => {
                resultBox.innerHTML = `
                    <div style="color:red; text-align:center;">
                        ❌ Terjadi kesalahan. Coba lagi.
                    </div>
                `;
                console.error(err);
            });
    });
});
