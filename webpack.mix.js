const mix = require('laravel-mix');

/*
|--------------------------------------------------------------------------
| Mix Asset Management
|--------------------------------------------------------------------------
|
| Mix provides a clean, fluent API for defining some Webpack build steps
| for your Laravel applications. By default, we are compiling the CSS
| file for the application as well as bundling up all the JS files.
|
*/

mix.js('resources/js/app.js', 'public/assets/frontend/js')
    .sass('resources/sass/custom.scss', 'public/assets/frontend/css')
    .postCss('resources/css/main.css', 'public/assets/frontend/css')
    .options({
        postCss: [require('tailwindcss')]
    });

if (mix.inProduction()) {
    mix.version();
}
