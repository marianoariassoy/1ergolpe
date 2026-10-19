/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./index.html', './src/**/*.{js,ts,jsx,tsx}'],
  theme: {
    fontFamily: {
      sans: 'Geist, sans-serif'
    }
  },
  plugins: [require('daisyui')],
  daisyui: {
    themes: [
      {
        dark: {
          'base-content': '#EEE',
          primary: '#a9c8ff',
          accent: '#a9c8ff',
          'base-100': '#2e2f44',
          'base-300': '#252525'
        }
      }
    ]
  }
}
