// Requiere incluir en el layout ANTES de este archivo:
// <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

(function () {
    // Paleta ICAM
    const C = {
        primary: "#13283A",
        secondary: "#64D1FF",
        accent: "#F39200",
        success: "#0F9D58",
        danger: "#DC2626",
    };

    function ensureChart() {
        if (typeof window.Chart === "undefined") {
            console.warn(
                "[ICAM Charts] Chart.js no está disponible. Asegúrate de incluir la CDN antes de icam-charts.js"
            );
            return false;
        }
        return true;
    }

    function safeParse(val) {
        if (!val) return [];
        try {
            const parsed = JSON.parse(val);
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return String(val)
                .split(",")
                .map((v) => v.trim())
                .filter((v) => v.length > 0)
                .map((v) => (isNaN(Number(v)) ? v : Number(v)));
        }
    }

    function pick(id) {
        const el = document.getElementById(id);
        if (!el) return null;
        const labels = safeParse(el.dataset.labels || "[]");
        const data = safeParse(el.dataset.data || "[]");
        return { el, labels, data };
    }

    function bar(id, label) {
        if (!ensureChart()) return;
        const d = pick(id);
        if (!d) return;

        new Chart(d.el.getContext("2d"), {
            type: "bar",
            data: {
                labels: d.labels,
                datasets: [
                    {
                        label,
                        data: d.data,
                        backgroundColor: [
                            C.secondary,
                            C.accent,
                            C.primary,
                            "#87DCFF",
                            "#FDB468",
                            "#34506B",
                        ],
                        borderRadius: 8,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: "#E2E8F0" } },
                },
            },
        });
    }

    function line(id) {
        if (!ensureChart()) return;
        const d = pick(id);
        if (!d) return;

        new Chart(d.el.getContext("2d"), {
            type: "line",
            data: {
                labels: d.labels,
                datasets: [
                    {
                        label: "Consultas",
                        data: d.data,
                        borderColor: C.secondary,
                        backgroundColor: "rgba(100,209,255,.18)",
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: "#E2E8F0" } },
                },
            },
        });
    }

    function doughnut(id) {
        if (!ensureChart()) return;
        const d = pick(id);
        if (!d) return;

        new Chart(d.el.getContext("2d"), {
            type: "doughnut",
            data: {
                labels: d.labels,
                datasets: [
                    {
                        data: d.data,
                        backgroundColor: [C.success, C.secondary, C.danger],
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: "58%",
                plugins: {
                    legend: {
                        position: "bottom",
                        labels: { font: { size: 12 }, color: "#13283A" },
                    },
                },
            },
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        bar("chartDocsArea", "Documentos");
        line("chartConsultasLinea");
        doughnut("chartEstadosDona");
        bar("chartTemasUsuario", "Temas");
    });

    window.ICAMCharts = { bar, line, doughnut };
})();
