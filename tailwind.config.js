module.exports = {
  future: {
    // removeDeprecatedGapUtilities: true,
    // purgeLayersByDefault: true,
  },
  purge: {
    content: [
      "resources/views/front/**/*.html",
      "resources/views/front/**/*.blade.php",
      "resources/views/vendor/**/*.blade.php",
    ],
    options: {
      whitelist: [/splide/],
    }
  },
  theme: {
    extend: {
      backgroundColor: {
        'primary-1': '#1c3aae',
        'primary-2': '#abb3b2',
        'secondary-1': '#eeeeee',
      },
      backgroundOpacity: {
        '80':'0.8',
      },
      borderColor: {
        'primary': '#1c3aae',
        'secondary': '#cd9247',
      },
      borderWidth: {
        '3': '3px',
      },
      fontFamily: {
        'sans': ['Montserrat', 'sans-serif'],
      },
      fontSize: {
        '1-2xl': '1.45rem',
        '2-3xl': '1.7rem',
        '4-5xl': '2.5rem',
        '7xl': '5rem',
      },
      height: {
        '80': '18rem',
        '140': '24rem',
        '160': '26rem',
      },
      letterSpacing: {
        'more-wide': '.25rem',
        'more-wider': '.5rem',
      },
      lineHeight: {
        'extra-loose': '3rem',
        'extra-relaxed': '1.8rem',
      },
      minHeight: {
        '1': '170px',
      },
      textColor: {
        'primary': '#000000',
        'secondary': '#1c3aae',
        'invert': '#e6e7e8',
      },
      width: {
        '14': '3.5rem',
      }
    }
  },
  variants: {},
  plugins: [
    // require('tailwindcss-plugins/pagination'),
  ],
}
