import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Entradas existentes (déjalas si ya las usas)
                "resources/css/app.css",
                "resources/js/app.js",

                // Nuevas entradas SOLO para el dashboard
                "resources/css/dashboard.css",
                "resources/js/dashboard.js",
            ],
            refresh: true,
        }),
    ],
});
