/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./parts/*.html",
    "./templates/*.html",
    "./template-parts/**/*.php",
    "./assets/js/**/*.js",
  ],
  theme: {
    container: {
      center: true,
      screens: {
        DEFAULT: '100%', // optional: full width by default
        xl: '1200px',     // apply 1200px max-width at xl breakpoint
      },
    },
    extend: {
      spacing: {
        'logo': '100px', // use like "mt-12.5" or "p-12.5"
      },
      colors: {
        primary: {
          DEFAULT: "#da2031"
        }
      }
    },
  },
  plugins: [],
}

