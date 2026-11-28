/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './app/views/**/*.php',
    './app/core/helpers.php',
    './public/assets/js/**/*.js',
  ],
  safelist: [
    {
      pattern: /animate-(slide-in|scale-in)/,
    },
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#393F4A',
          50: '#F6F7F8',
          100: '#EBEDEF',
          200: '#D6D9DE',
          300: '#B4B9C1',
          400: '#8A909B',
          500: '#656C78',
          600: '#4F5560',
          700: '#393F4A',
          800: '#2E333C',
          900: '#24282F',
          950: '#181B20',
        },
      },
      fontFamily: {
        sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        card: '0 1px 2px 0 rgba(24, 27, 32, 0.04)',
      },
      keyframes: {
        'slide-in': {
          '0%': { transform: 'translateY(20px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
        'scale-in': {
          '0%': { transform: 'scale(0.95)', opacity: '0' },
          '100%': { transform: 'scale(1)', opacity: '1' },
        },
      },
      animation: {
        'slide-in': 'slide-in 0.35s ease-out forwards',
        'scale-in': 'scale-in 0.2s ease-out forwards',
      },
    },
  },
  plugins: [],
};
