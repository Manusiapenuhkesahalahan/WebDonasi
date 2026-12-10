@verbatim
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&family=Manrope:wght@600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<script>/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  
  theme: {
    extend: {
      colors: {
        'success': '#1B5E3A',
        'on-success': '#FFFFFF',
        'success-container': '#C1FFD3',
        'on-success-container': '#00391E',
        'warning': '#815500',
        'on-warning': '#FFFFFF',
        'warning-container': '#FFEEDC',
        'on-warning-container': '#452B00',
        'light-primary': '#004526',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#1B5E3A',
        'light-on-primary-container': '#FFFFFF',
        'light-secondary': '#815500',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FFEEDC',
        'light-on-secondary-container': '#452B00',
        'light-tertiary': '#662731',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#FFD9DC',
        'light-on-tertiary-container': '#3C0612',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F8FAF4',
        'light-on-background': '#191C19',
        'light-surface': '#F8FAF4',
        'light-surface-dim': '#D8DBD5',
        'light-surface-bright': '#F8FAF4',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F2F4EF',
        'light-surface-container': '#ECEFE9',
        'light-surface-container-high': '#E6E9E3',
        'light-surface-container-highest': '#E1E3DE',
        'light-on-surface': '#191C19',
        'light-surface-variant': '#DCE5DB',
        'light-on-surface-variant': '#404942',
        'light-outline': '#707971',
        'light-outline-variant': '#C0C9BF',
        'light-inverse-surface': '#2E312E',
        'light-inverse-on-surface': '#EFF2EC',
        'light-inverse-primary': '#92D5A8',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '32px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Manrope"', 'sans-serif'],
        'headline': ['"Manrope"', 'sans-serif'],
        'title': ['"Inter"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
        'mono': ['"JetBrains Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.2px', fontWeight: '700' }],
        'headline-sm': ['20px', { lineHeight: '28px', letterSpacing: '-0.1px', fontWeight: '600' }],
        'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '500' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '100ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
</script>
<style>
  .material-symbols-outlined{display:inline-block;width:1em;height:1em;line-height:1!important;box-sizing:content-box;overflow:hidden;font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}
  .icon-fill{font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24}
  .no-scrollbar::-webkit-scrollbar{display:none}.no-scrollbar{scrollbar-width:none}
</style>
<style type="text/tailwindcss">
  @layer components {
    .card{@apply bg-light-surface-container-lowest border border-light-outline-variant rounded-md}
    .btn{@apply inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change disabled:opacity-60}
    .btn-primary{@apply bg-light-primary text-light-on-primary hover:bg-light-primary-container}
    .btn-outline{@apply bg-light-surface-container-lowest border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low}
    .btn-danger{@apply bg-light-error-container text-light-on-error-container hover:opacity-90}
    .btn-sm{@apply px-3.5 py-1.5 text-label-md}
    .badge{@apply inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label text-label-md whitespace-nowrap}
    .badge-success{@apply bg-success-container text-on-success-container}
    .badge-warning{@apply bg-warning-container text-on-warning-container}
    .badge-error{@apply bg-light-error-container text-light-on-error-container}
    .badge-muted{@apply bg-light-surface-container-high text-light-on-surface-variant}
    .chip{@apply shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant font-label text-label-md whitespace-nowrap transition-colors duration-state-change hover:bg-light-surface-container-low}
    .chip-on{@apply bg-light-primary border-light-primary text-light-on-primary hover:bg-light-primary-container}
    .field{@apply w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary}
    .lbl{@apply font-label text-label-lg text-light-on-surface}
    .th{@apply px-5 py-3.5 text-left font-label text-label-md text-light-on-surface-variant whitespace-nowrap}
    .td{@apply px-5 py-4 font-body text-body-md text-light-on-surface-variant}
    .money{@apply font-mono text-mono-md tabular-nums text-light-on-surface}
    .bar{@apply w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden}
    .bar>div{@apply h-full bg-light-primary rounded-full transition-all duration-surface-enter}
  }
</style>
@endverbatim
