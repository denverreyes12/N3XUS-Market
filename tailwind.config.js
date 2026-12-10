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
      // Colours come from CSS variables (RGB triplets in app.src.css), so the light theme
      // only has to redefine the variables. "white" means "foreground" in our templates:
      // it is near-white in the dark theme and deep navy in the light theme.
      colors: {
        white: 'rgb(var(--rgb-fg) / <alpha-value>)',
        void: 'rgb(var(--rgb-void) / <alpha-value>)',
        deep: 'rgb(var(--rgb-deep) / <alpha-value>)',
        panel: { DEFAULT: 'rgb(var(--rgb-panel) / <alpha-value>)', 2: 'rgb(var(--rgb-panel-2) / <alpha-value>)', 3: 'rgb(var(--rgb-panel-3) / <alpha-value>)' },
        y2k: { blue: 'rgb(var(--rgb-blue) / <alpha-value>)', light: 'rgb(var(--rgb-accent) / <alpha-value>)', dark: 'rgb(var(--rgb-blue-dark) / <alpha-value>)', cyan: '#22e3ff', magenta: '#ff2f6d', violet: '#a855f7' },
        ink: { DEFAULT: 'rgb(var(--rgb-ink) / <alpha-value>)', white: 'rgb(var(--rgb-ink) / <alpha-value>)', dim: 'rgb(var(--rgb-ink-dim) / <alpha-value>)', faint: 'rgb(var(--rgb-ink-faint) / <alpha-value>)' },
        success: 'rgb(var(--rgb-success) / <alpha-value>)',
        warning: 'rgb(var(--rgb-warning) / <alpha-value>)',
        danger: 'rgb(var(--rgb-danger) / <alpha-value>)',
        info: 'rgb(var(--rgb-info) / <alpha-value>)',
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
      borderColor: { line: 'var(--line)', 'line-strong': 'var(--line-strong)' },
      boxShadow: {
        'glow-blue': '0 8px 30px -6px rgb(var(--rgb-blue) / 0.55)',
        card: 'var(--shadow-card)',
        lift: 'var(--shadow-lift)',
      },
      maxWidth: { site: '80rem' },
      zIndex: { nav: '100', drawer: '1000', toast: '9000', cursor: '9999' },
      transitionTimingFunction: { 'out-expo': 'cubic-bezier(0.16, 1, 0.3, 1)' },
    },
  },
  plugins: [],
};
