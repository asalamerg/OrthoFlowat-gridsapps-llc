import type { Config } from "tailwindcss";

const config: Config = {
  content: [
    "./src/pages/**/*.{js,ts,jsx,tsx,mdx}",
    "./src/components/**/*.{js,ts,jsx,tsx,mdx}",
    "./src/app/**/*.{js,ts,jsx,tsx,mdx}",
  ],
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        "deep-blue": "#17324D",
        "sky-blue": "#3A88C9",
        "soft-blue": "#DCEEFF",
        "dental-surface": "#f4f7fb",
        "dark-text": "#1A2B3C",
        gold: "#D4B583",
        accent: {
          DEFAULT: "#00c7b1",
          dark: "#00a794",
        },
        primary: {
          DEFAULT: "#0D5C9F",
          50: "#eff6ff",
          100: "#DCEEFF",
          600: "#0D5C9F",
          700: "#0a4a80",
          800: "#083b66",
          900: "#17324D",
        },
        // OrthoFlow — orthodontic clinic UI theme
        "ortho-purple": "#5B3FFF",
        "ortho-lavender": "#F0EDFF",
        "ortho-aqua": "#00C2FF",
        "ortho-slate": "#1E293B",
      },
      fontFamily: {
        orthoflow: ["var(--font-orthoflow)", "var(--font-inter)", "system-ui", "sans-serif"],
        sans: ["var(--font-inter)", "Inter", "system-ui", "sans-serif"],
        arabic: ["var(--font-cairo)", "Cairo", "sans-serif"],
        display: ['"Cormorant Garamond"', "Georgia", "serif"],
        mono: ['"JetBrains Mono"', "monospace"],
      },
      boxShadow: {
        card: "0 2px 16px rgba(0,0,0,0.07)",
        "card-hover": "0 8px 32px rgba(0,0,0,0.12)",
        primary: "0 4px 20px rgba(13,92,159,0.3)",
        "ortho-glow": "0 12px 48px rgba(91,63,255,0.22)",
        "ortho-card": "0 4px 24px rgba(30,41,59,0.06), 0 1px 3px rgba(91,63,255,0.08)",
      },
      keyframes: {
        "fade-up": {
          "0%": { opacity: "0", transform: "translateY(24px)" },
          "100%": { opacity: "1", transform: "translateY(0)" },
        },
      },
      animation: {
        "fade-up": "fade-up 0.55s cubic-bezier(0.22,1,0.36,1) forwards",
      },
    },
  },
  plugins: [],
};

export default config;
