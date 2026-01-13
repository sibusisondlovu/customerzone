/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./public/**/*.{php,html,js}",
    "./templates/**/*.{php,html,js}",
    "./src/**/*.{php,html,js}"
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#fdf2f2',
          100: '#fde8e8',
          200: '#fbd5d5',
          300: '#f8b4b4',
          400: '#f98080',
          500: '#f05252', // Jaspa Red-ish
          600: '#e02424',
          700: '#c81e1e',
          800: '#9b1c1c',
          900: '#771d1d',
        },
        dark: {
            bg: '#111827',
            surface: '#1f2937',
            border: '#374151',
            text: '#e5e7eb'
        }
      },
    },
  },
  plugins: [],
}
