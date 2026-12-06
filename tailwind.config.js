/**
 * Tailwind build config (used only on a developer's computer, never on the host).
 *
 * Rebuild the CSS after changing classes in any PHP/JS file:
 *   Windows:  tools\bin\tailwindcss.exe -i assets/css/src/app.src.css -o assets/css/app.css --minify
 *   (or run tools\build-css.bat)
 *
 * The compiled assets/css/app.css IS committed, so the server needs no build step.
 * Design tokens below are documented in DESIGN.md.
 */
module.exports = {
  // Hover styles only on devices that can hover (no sticky hover after a tap on phones)
  future: { hoverOnlyWhenSupported: true },
  content: ['./*.php', './includes/**/*.php', './admin/**/*.php', './assets/js/**/*.js'],
  // Classes built from database values (category slugs) must be listed so they are kept.
  safelist: ['graphics', 'presets', 'templates', 'video', 'audio', 'mockups'].flatMap((c) => [`text-cat-${c}`, `bg-cat-${c}`, `border-cat-${c}`]),
  theme: {
    extend: {
      colors: {
        void: '#05070c',
        deep: '#0a0e18',
        panel: { DEFAULT: '#0d1220', 2: '#121a2e', 3: '#18223a' },
        y2k: { blue: '#3d6bd9', light: '#5b8cff', dark: '#05123b', cyan: '#00f0ff', magenta: '#ff003c', violet: '#a855f7' },
        ink: { white: '#f2f4f9', dim: '#aab2c5', faint: '#8a93a8' },
        success: '#34d399',
        warning: '#f5b14c',
        danger: '#f87171',
        info: '#7aa2ff',
        cat: {
          graphics: '#00d4ff', presets: '#8b9bff', templates: '#ff5ea8',
          video: '#ff4d6d', audio: '#2ee6b0', mockups: '#ffb347',
        },
      },
      fontFamily: {
        display: ['"Planet Kosmos"', 'Poppins', 'sans-serif'],
        tech: ['Intranet', 'ui-monospace', 'monospace'],
        body: ['Poppins', 'system-ui', 'sans-serif'],
      },
      fontSize: {
        // 12px is our minimum for any readable text (tech labels included)
        label: ['0.75rem', { lineHeight: '1.2', letterSpacing: '0.14em' }],
      },
      borderColor: { line: 'rgba(255,255,255,0.10)', 'line-strong': 'rgba(255,255,255,0.20)' },
      boxShadow: {
        'glow-blue': '0 8px 30px -6px rgba(61,107,217,0.55)',
        card: '0 12px 32px -12px rgba(0,0,0,0.7)',
        lift: '0 18px 40px -14px rgba(61,107,217,0.45)',
      },
      maxWidth: { site: '80rem' },
      zIndex: { nav: '100', drawer: '1000', toast: '9000', cursor: '9999' },
      transitionTimingFunction: { 'out-expo': 'cubic-bezier(0.16, 1, 0.3, 1)' },
    },
  },
  plugins: [],
};
