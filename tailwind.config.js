/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      fontFamily: {
        crimson: ['"Crimson Text"', 'serif'], // for headings
        dm: ['"DM Sans"', 'sans-serif'],      // for UI / navbar text
      },
    },
  },
  plugins: [],
}
