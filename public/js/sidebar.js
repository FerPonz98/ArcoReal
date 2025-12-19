// Sidebar solo móvil: muestra / oculta con botón ☰ para pantallas <1024px
(function () {
    const btn = document.getElementById("sidebarToggle");
    const backdrop = document.getElementById("sidebarBackdrop");
    const mqMobile = window.matchMedia("(max-width: 1024px)");

    function toggle() {
        if (!mqMobile.matches) return; // Solo actúa en móvil
        document.body.classList.toggle("sidebar-open");
    }

    function close() {
        document.body.classList.remove("sidebar-open");
    }

    btn && btn.addEventListener("click", toggle);
    backdrop && backdrop.addEventListener("click", close);
    window.addEventListener("keydown", (e) => {
        if (e.key === "Escape") close();
    });
})();
