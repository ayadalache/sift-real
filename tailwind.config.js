/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        paper: '#F5F7F3',
        ink: '#1F2B24',
        moss: {
          DEFAULT: '#4F7A5C',
          light: '#7FA187',
          dark: '#3A5C44',
        },
        clay: '#B5674A',
        slate: '#62706A',
        mist: '#E7ECE6',
      },
      fontFamily: {
        display: ['Fraunces', 'serif'],
        body: ['Inter', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'monospace'],
      },
    },
  },
  plugins: [],
};
