import Alpine from "alpinejs";
import persist from "@alpinejs/persist";
Alpine.plugin(persist);
window.Alpine = Alpine;

// Root state for Alpine (mirrors the template)
window.adminRoot = function () {
    return {
        page: document.body.dataset.page || "ecommerce",
        loaded: true,
        darkMode: JSON.parse(localStorage.getItem("darkMode") || "false"),
        stickyMenu: false,
        sidebarToggle: false,
        scrollTop: false,
        init() {
            this.$watch("darkMode", (v) =>
                localStorage.setItem("darkMode", JSON.stringify(v))
            );
        },
    };
};

Alpine.start();

// 3rd-party libs init (lazy to avoid prebundle errors)
async function initFlatpickr() {
    const el = document.querySelector(".datepicker");
    if (!el) return;
    const { default: flatpickr } = await import("flatpickr");
    flatpickr(".datepicker", { dateFormat: "M j, Y" });
}

async function initDropzone() {
    const el = document.querySelector("#demo-upload");
    if (!el) return;
    const { default: Dropzone } = await import("dropzone");
    Dropzone.autoDiscover = false;
    new Dropzone("#demo-upload", { url: "/file/post" });
}

async function initChartsAndMap() {
    try {
        (await import("./components/charts/chart-01")).default?.();
    } catch {}
    try {
        (await import("./components/charts/chart-02")).default?.();
    } catch {}
    try {
        (await import("./components/charts/chart-03")).default?.();
    } catch {}
    try {
        // jsvectormap + world map file
        const m = await import("./components/map-01");
        m.default?.();
    } catch {}
}

async function initCalendar() {
    try {
        (await import("./components/calendar-init")).default?.();
    } catch {}
}

function boot() {
    initFlatpickr();
    initDropzone();
    initChartsAndMap();
    initCalendar();
}

document.readyState === "loading"
    ? document.addEventListener("DOMContentLoaded", boot, { once: true })
    : boot();
