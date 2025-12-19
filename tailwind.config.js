// tailwind.config.js (versión extendida con colores ICAM)
import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

export default {
    content: [
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./resources/css/**/*.css",
    ],
    theme: {
        extend: {
            colors: {
                icam: {
                    navy: "#13283A",
                    navyLight: "#1F3C54",
                    blue: "#64D1FF",
                    orange: "#F39200",
                },
            },
            fontFamily: {
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: "0 8px 24px -6px rgba(19,40,58,0.25)",
                innerGlow: "inset 0 0 0 1px rgba(255,255,255,0.08)",
            },
            backgroundImage: {
                "icam-gradient":
                    "linear-gradient(135deg,#13283A 0%,#1F3C54 45%,#64D1FF 85%)",
            },
            keyframes: {
                "fade-in": {
                    "0%": { opacity: "0", transform: "translateY(8px)" },
                    "100%": { opacity: "1", transform: "translateY(0)" },
                },
            },
            animation: {
                "fade-in": "fade-in .6s ease-out",
            },
        },
    },
    plugins: [forms],
};
