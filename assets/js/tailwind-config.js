/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                primary: "#0F7AE5",
                "on-primary": "#0F0F0F",
                "primary-hover": "#0B64BF",
                "bright-blue": "#158BF5",
                "primary-soft": "#E8F3FE",
                secondary: "#EEF621",
                "on-secondary": "#1B2129",
                "secondary-hover": "#D6DE0F",
                background: "#FFFFFF",
                "on-background": "#1B2129",
                surface: "#FFFFFF",
                "on-surface": "#1B2129",
                "surface-variant": "#F5F8FC",
                "on-surface-variant": "#525D6B",
                "surface-input": "#F8FAFC",
                outline: "#CBD5E1",
                "outline-variant": "#E2E8F0",
                "grid-line": "#D4E9FC",
                "text-muted": "#667282",
                "brand-blue": "#0F7AE5",
                "brand-yellow": "#EEF621",
                "brand-ink-on-yellow": "#1B2129",
                "showcase-cyan": "#2CC8F8",
                "soft-cyan": "#43D4FA",
                "status-success": "#15803D",
                "status-success-bg": "#DCFCE7",
                "status-error": "#DC2626",
                "status-error-bg": "#FEE2E2",
            },
            borderRadius: {
                sm: "10px",
                DEFAULT: "12px",
                md: "16px",
                lg: "20px",
                xl: "28px",
                full: "9999px",
            },
            spacing: {
                "gutter-xs": "4px",
                "gutter-sm": "6px",
                "gutter-md": "16px",
                "gutter-lg": "20px",
                "gutter-xl": "24px",
                "frame-pad": "18px",
                "frame-inner": "28px",
                "section-mobile": "56px",
                "section-desktop": "80px",
                "safe-bottom": "104px",
            },
            fontFamily: {
                display: ['"Plus Jakarta Sans"', "sans-serif"],
                headline: ['"Plus Jakarta Sans"', "sans-serif"],
                title: ['"Plus Jakarta Sans"', "sans-serif"],
                body: ['"Plus Jakarta Sans"', "sans-serif"],
                label: ['"Plus Jakarta Sans"', "sans-serif"],
                mono: ['"JetBrains Mono"', "monospace"],
            },
            fontSize: {
                "display-lg": [
                    "64px",
                    { lineHeight: "1.08", letterSpacing: "-0.03em", fontWeight: "800" },
                ],
                "display-lg-mobile": [
                    "32px",
                    { lineHeight: "1.08", letterSpacing: "-0.03em", fontWeight: "800" },
                ],
                "headline-lg": [
                    "30px",
                    { lineHeight: "1.2", letterSpacing: "-0.02em", fontWeight: "700" },
                ],
                "headline-lg-mobile": [
                    "24px",
                    { lineHeight: "1.2", letterSpacing: "-0.02em", fontWeight: "700" },
                ],
                "title-lg": [
                    "18px",
                    { lineHeight: "1.3", letterSpacing: "-0.01em", fontWeight: "700" },
                ],
                "title-lg-mobile": [
                    "17px",
                    { lineHeight: "1.3", letterSpacing: "-0.01em", fontWeight: "700" },
                ],
                "body-md": [
                    "16px",
                    { lineHeight: "1.6", letterSpacing: "0px", fontWeight: "400" },
                ],
                "body-md-mobile": [
                    "15px",
                    { lineHeight: "1.6", letterSpacing: "0px", fontWeight: "400" },
                ],
                "label-lg": [
                    "15px",
                    { lineHeight: "1.2", letterSpacing: "0px", fontWeight: "700" },
                ],
                "label-sm": [
                    "13px",
                    { lineHeight: "1.4", letterSpacing: "0px", fontWeight: "500" },
                ],
                "mono-md": [
                    "14px",
                    { lineHeight: "1.4", letterSpacing: "0px", fontWeight: "500" },
                ],
                "mono-sm": [
                    "12px",
                    { lineHeight: "1.3", letterSpacing: "0.02em", fontWeight: "600" },
                ],
            },
            transitionDuration: {
                "state-change": "200ms",
                "surface-enter": "250ms",
                "surface-exit": "150ms",
            },
            transitionDelay: {
                "state-change": "0ms",
                "surface-enter": "0ms",
                "surface-exit": "0ms",
            },
            transitionTimingFunction: {
                "state-change": "ease-out",
                "surface-enter": "cubic-bezier(0.2, 0, 0, 1)",
                "surface-exit": "cubic-bezier(0.3, 0, 1, 1)",
            },
        },
    },
};
if (typeof module !== "undefined") module.exports = globalThis.tailwind.config;