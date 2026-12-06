/**
 * Tailwind CSS config (Standalone CLI v3.4.17 — không cần Node/npm)
 *
 * LƯU Ý QUAN TRỌNG:
 * - Docker image KHÔNG có tools/tailwindcss.exe để tự build.
 * - Mỗi lần thêm class Tailwind mới trong *.php hoặc *.js, PHẢI chạy lại lệnh build
 *   và commit file frontend/assets/css/tailwind.css lên Git:
 *
 *   # Build production (minify):
 *   .\tools\tailwindcss.exe -c .\tailwind.config.js -i .\frontend\assets\css\input.css -o .\frontend\assets\css\tailwind.css --minify
 *
 *   # Watch khi đang phát triển:
 *   .\tools\tailwindcss.exe -c .\tailwind.config.js -i .\frontend\assets\css\input.css -o .\frontend\assets\css\tailwind.css --watch
 *
 * @type {import('tailwindcss').Config}
 */
module.exports = {
  darkMode: 'class',
  content: [
    './frontend/**/*.php',
    './frontend/assets/js/**/*.js',
  ],
  safelist: [
    'hidden',
    'opacity-0',
    'opacity-100',
    'translate-x-full',
    'max-h-0',
    'pointer-events-none',
    'bg-amber-100', 'text-amber-800', 'text-amber-700',
    'bg-green-100', 'text-green-700', 'text-green-800',
    'bg-emerald-100', 'text-emerald-700', 'bg-emerald-50', 'text-emerald-800',
    'bg-red-100', 'text-red-700', 'text-red-600', 'bg-red-50',
    'bg-blue-100', 'text-blue-700', 'bg-blue-600',
    'bg-yellow-100', 'text-yellow-800', 'text-yellow-700',
    'bg-gray-100', 'text-gray-700', 'text-gray-600',
  ],
  theme: {
    extend: {
      colors: {
        'surface-container-low': '#fbf2ed',
        'on-tertiary-fixed-variant': '#474742',
        'surface-container-lowest': '#ffffff',
        'on-surface-variant': '#54433c',
        'surface-container-high': '#efe6e2',
        'on-error-container': '#93000a',
        'on-primary-fixed-variant': '#77320f',
        'surface-variant': '#e9e1dc',
        'secondary-container': '#f0e0cc',
        'secondary-fixed-dim': '#d3c4b1',
        'background': '#fff8f5',
        'surface-container': '#f5ece7',
        'secondary-fixed': '#f0e0cc',
        'outline-variant': '#dac1b8',
        'on-background': '#1e1b18',
        'surface-dim': '#e1d8d4',
        'secondary': '#675d4d',
        'error': '#ba1a1a',
        'tertiary': '#5c5b56',
        'on-tertiary': '#ffffff',
        'on-secondary': '#ffffff',
        'inverse-primary': '#ffb596',
        'on-secondary-fixed-variant': '#4f4537',
        'primary-fixed-dim': '#ffb596',
        'primary-container': '#af5d37',
        'primary-fixed': '#ffdbcd',
        'on-secondary-fixed': '#221a0e',
        'tertiary-container': '#74736e',
        'inverse-on-surface': '#f8efea',
        'inverse-surface': '#34302c',
        'on-tertiary-container': '#fdfaf3',
        'surface-tint': '#954925',
        'on-surface': '#1e1b18',
        'tertiary-fixed': '#e5e2db',
        'on-primary-fixed': '#360f00',
        'surface': '#fff8f5',
        'surface-bright': '#fff8f5',
        'outline': '#87736b',
        'on-secondary-container': '#6e6353',
        'on-error': '#ffffff',
        'on-tertiary-fixed': '#1c1c18',
        'on-primary': '#ffffff',
        'surface-container-highest': '#e9e1dc',
        'tertiary-fixed-dim': '#c9c6c0',
        'primary': '#904521',
        'on-primary-container': '#fff9f8',
        'error-container': '#ffdad6',
        'admin-blue': '#2563eb',
        'admin-blue-dark': '#1d4ed8',
      },
      borderRadius: {
        DEFAULT: '0.25rem',
        lg: '0.5rem',
        xl: '0.75rem',
        '2xl': '1rem',
        full: '9999px',
      },
      spacing: {
        'margin-mobile': '16px',
        'margin-desktop': '40px',
        gutter: '24px',
        'container-max': '1280px',
        unit: '8px',
      },
      fontFamily: {
        sans: ['"Be Vietnam Pro"', 'sans-serif'],
        display: ['"Playfair Display"', 'Georgia', 'serif'],
        'headline-xl': ['"Be Vietnam Pro"', 'sans-serif'],
        'headline-lg': ['"Be Vietnam Pro"', 'sans-serif'],
        'headline-md': ['"Be Vietnam Pro"', 'sans-serif'],
        'headline-xl-mobile': ['"Be Vietnam Pro"', 'sans-serif'],
        'headline-lg-mobile': ['"Be Vietnam Pro"', 'sans-serif'],
        'body-lg': ['"Be Vietnam Pro"', 'sans-serif'],
        'body-md': ['"Be Vietnam Pro"', 'sans-serif'],
        'body-sm': ['"Be Vietnam Pro"', 'sans-serif'],
        'label-md': ['"Be Vietnam Pro"', 'sans-serif'],
        'label-sm': ['"Be Vietnam Pro"', 'sans-serif'],
      },
      fontSize: {
        'headline-xl': ['48px', { lineHeight: '56px', letterSpacing: '-0.02em', fontWeight: '700' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.01em', fontWeight: '600' }],
        'headline-md': ['24px', { lineHeight: '32px', fontWeight: '600' }],
        'headline-xl-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.02em', fontWeight: '700' }],
        'headline-lg-mobile': ['24px', { lineHeight: '32px', letterSpacing: '-0.01em', fontWeight: '600' }],
        'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
        'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
        'body-sm': ['14px', { lineHeight: '20px', fontWeight: '400' }],
        'label-md': ['14px', { lineHeight: '16px', letterSpacing: '0.01em', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '14px', letterSpacing: '0.02em', fontWeight: '500' }],
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/container-queries'),
  ],
};
