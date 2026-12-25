import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
  ],

  darkMode: "class",

  theme: {
    extend: {
      colors: {

        // =========================
        // PRIMARY BRAND
        // =========================
        primary: "#552583",

        // added scale (DOES NOT remove base)
        primaryScale: {
          50: "#f5efff",
          100: "#e9ddff",
          200: "#cbb6ff",
          300: "#a98aff",
          400: "#7f57ff",
          500: "#4e008a",
          600: "#3f006f",
          700: "#310055",
          800: "#23003c",
          900: "#160024",
        },

        // =========================
        // ACCENT COLORS
        // =========================
        accent: {
          orange: "#FDB927",
        },

        // =========================
        // ANALYTICS COLORS (your system)
        // =========================
        analytics: {
          indigo: "#4f46e5",
          green: "#16a34a",
          red: "#dc2626",
          yellow: "#d97706",
          blue: "#2563eb",
          gray: "#6b7280",
          dark: "#111827",
        },

        // =========================
        // STATUS COLORS (NEW - IMPORTANT)
        // =========================
        status: {
          success: "#16a34a",
          warning: "#f59e0b",
          danger: "#ef4444",
          info: "#3b82f6",
        },

        // =========================
        // CHART COLORS (NEW - for Chart.js)
        // =========================
        chart: {
          blue: "#4f46e5",
          green: "#22c55e",
          yellow: "#facc15",
          red: "#ef4444",
          purple: "#a855f7",
          teal: "#14b8a6",
          orange: "#FDB927",
        },

        // =========================
        // SURFACE COLORS (UI BACKGROUNDS)
        // =========================
        surface: {
          light: "#ffffff",
          muted: "#f3f4f6",
          soft: "#eef2ff",
          danger: "#fef2f2",
          success: "#f0fdf4",
          warning: "#fffbeb",
          info: "#eff6ff",
        },

        // =========================
        // TEXT COLORS (NEW - clarity fix)
        // =========================
        text: {
          primary: "#111827",
          secondary: "#6b7280",
          muted: "#9ca3af",
          inverse: "#ffffff",
        },
      },

      fontFamily: {
        display: ["Segoe UI"],
        sans: ['Segoe UI', ...defaultTheme.fontFamily.sans],
      },
    },
  },

  plugins: [forms],
};
