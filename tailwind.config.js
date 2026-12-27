/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./*.php", "./detail/**/*.php", "./admin/**/*.php"],
  darkMode: "class",
  theme: {
    extend: {
      colors: { merah: "#a4161a", "merah-tua": "#7a1015" },
      fontFamily: { poppins: ["Poppins", "Arial", "sans-serif"] },
    },
  },
};
