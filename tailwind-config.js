// Tailwind CSS Custom Configuration (loaded immediately after Tailwind CDN in <head>)
if (typeof tailwind !== 'undefined') {
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          obsidian: '#09090B',
          surface: '#111114',
          crimson: '#DC2626',
          scarlet: '#EF4444',
          'crimson-dark': '#991B1B',
          mist: '#F4F4F5'
        },
        fontFamily: {
          display: ['"Space Grotesk"', '"Plus Jakarta Sans"', 'sans-serif'],
          heading: ['"Plus Jakarta Sans"', 'sans-serif'],
          sans: ['"Inter"', 'sans-serif'],
          mono: ['"JetBrains Mono"', 'monospace']
        }
      }
    }
  };
}
