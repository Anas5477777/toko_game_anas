/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./*.html", "./detail/**/*.html", "./admin/**/*.html"],
  darkMode: "class",
  theme: {
    extend: {
      colors: { merah: "#a4161a", "merah-tua": "#7a1015" },
      fontFamily: { poppins: ["Poppins", "Arial", "sans-serif"] },
    },
  },
};
