
/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
    ],

    theme: {
        extend: {
            colors: {
                // Tema utama PointKita
                brand: {
                    50: "#EAF3DE",
                    100: "#C0DD97",
                    200: "#C0DD97",
                    300: "#9FC56B",
                    400: "#639922",
                    500: "#639922",
                    600: "#3B6D11",
                    700: "#3B6D11",
                    800: "#27500A",
                    900: "#1E3F08",
                    950: "#172F06",
                },

                ink: {
                    main: "#1E1E1C",
                    muted: "#5F5E5A",
                    subtle: "#888780",
                },

                amber: {
                    50: "#FAEEDA",
                    100: "#FAC775",
                    200: "#FAC775",
                    400: "#BA7517",
                    600: "#854F0B",
                    800: "#854F0B",
                    900: "#633A08",
                },

                red: {
                    50: "#FCEBEB",
                    400: "#E24B4A",
                    600: "#A32D2D",
                },

                blue: {
                    50: "#E6F1FB",
                    400: "#378ADD",
                    600: "#185FA5",
                },

                gray: {
                    50: "#F7F6F2",
                    100: "#EEEDE8",
                    200: "#D3D1C7",
                    400: "#888780",
                    600: "#5F5E5A",
                    800: "#3A3A38",
                    900: "#1E1E1C",
                },

                stone: {
                    100: "#EEEDE8",
                    200: "#D3D1C7",
                    700: "#5F5E5A",
                    800: "#3A3A38",
                },

                emerald: {
                    50: "#EAF3DE",
                    100: "#C0DD97",
                    600: "#3B6D11",
                    700: "#3B6D11",
                    800: "#27500A",
                    900: "#1E3F08",
                    950: "#172F06",
                },

                // Tema tambahan
                primary: "#091426",
                "primary-container": "#1e293b",
                "primary-fixed": "#d8e3fb",
                "primary-fixed-dim": "#bcc7de",
                "on-primary": "#ffffff",
                "on-primary-fixed": "#111c2d",
                "on-primary-fixed-variant": "#3c475a",
                "on-primary-container": "#8590a6",

                secondary: "#b90538",
                "secondary-container": "#dc2c4f",
                "secondary-fixed": "#ffdadb",
                "secondary-fixed-dim": "#ffb2b7",
                "on-secondary": "#ffffff",
                "on-secondary-fixed": "#40000d",
                "on-secondary-fixed-variant": "#92002a",
                "on-secondary-container": "#fffbff",

                tertiary: "#201100",
                "tertiary-container": "#3c2300",
                "tertiary-fixed": "#ffddb8",
                "tertiary-fixed-dim": "#ffb95f",
                "on-tertiary": "#ffffff",
                "on-tertiary-fixed": "#2a1700",
                "on-tertiary-fixed-variant": "#653e00",
                "on-tertiary-container": "#c88000",

                background: "#f8f9ff",
                "on-background": "#0b1c30",
                surface: {
                    ivory: "#F7F6F2",
                    subtle: "#EEEDE8",
                    card: "#FFFFFF",
                    border: "#E2E0D8",

                    // Surface tambahan
                    DEFAULT: "#f8f9ff",
                    dim: "#cbdbf5",
                    bright: "#f8f9ff",
                    variant: "#d3e4fe",
                    tint: "#545f73",
                    container: "#e5eeff",
                    "container-low": "#eff4ff",
                    "container-lowest": "#ffffff",
                    "container-high": "#dce9ff",
                    "container-highest": "#d3e4fe",
                },

                "on-surface": "#0b1c30",
                "on-surface-variant": "#45474c",
                "inverse-surface": "#213145",
                "inverse-on-surface": "#eaf1ff",
                "inverse-primary": "#bcc7de",

                outline: "#75777d",
                "outline-variant": "#c5c6cd",

                error: "#ba1a1a",
                "error-container": "#ffdad6",
                "on-error": "#ffffff",
                "on-error-container": "#93000a",
            },

            fontFamily: {
                sans: ['"Plus Jakarta Sans"', "sans-serif"],
                serif: ['"Newsreader"', "serif"],
            },

            fontSize: {
                "body-lg": ["18px", {
                    lineHeight: "26px",
                    fontWeight: "400",
                }],
                display: ["48px", {
                    lineHeight: "56px",
                    fontWeight: "700",
                }],
                "label-sm": ["11px", {
                    lineHeight: "16px",
                    fontWeight: "500",
                }],
                "label-md": ["13px", {
                    lineHeight: "18px",
                    fontWeight: "500",
                }],
                "label-lg": ["15px", {
                    lineHeight: "20px",
                    fontWeight: "500",
                }],
                "headline-lg": ["32px", {
                    lineHeight: "40px",
                    fontWeight: "600",
                }],
                "headline-md": ["24px", {
                    lineHeight: "32px",
                    fontWeight: "600",
                }],
                "headline-sm": ["20px", {
                    lineHeight: "28px",
                    fontWeight: "600",
                }],
                "headline-lg-mobile": ["26px", {
                    lineHeight: "34px",
                    fontWeight: "600",
                }],
                "body-md": ["15px", {
                    lineHeight: "22px",
                    fontWeight: "400",
                }],
                "body-sm": ["13px", {
                    lineHeight: "18px",
                    fontWeight: "400",
                }],
            },

            spacing: {
                "space-xl": "2.5rem",
                margin: "2rem",
                "gutter-mobile": "0.75rem",
                "space-md": "1rem",
                gutter: "1.25rem",
                "space-xs": "0.25rem",
                "margin-mobile": "1rem",
                "space-sm": "0.5rem",
                "space-lg": "1.5rem",
            },

            borderRadius: {
                sm: "6px",
                md: "10px",
                lg: "14px",
                xl: "18px",
            },

            boxShadow: {
                subtle: "0 1px 3px rgba(0, 0, 0, 0.06)",
                "card-hover": "0 4px 16px rgba(0, 0, 0, 0.08)",
                terminal: "0 8px 32px rgba(0, 0, 0, 0.1)",
            },
        },
    },

    plugins: [],
};
