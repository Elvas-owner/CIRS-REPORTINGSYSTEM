/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        cirs: {
          primary: '#1B1931',
          primaryDark: '#121024',
          accent: '#FDBF2D',
          accentHover: '#E5AA24',
          surface: '#FFFFFF',
          lightGray: '#F3F4F6',
          muted: '#6B7280',
        }
      }
    },
  },
  plugins: [],
}
