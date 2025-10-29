let mix = require('laravel-mix');

mix.setPublicPath('../public');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/assets/js/app.js', 'js/app.js').sourceMaps();

const vendorInput = [
  // 'bootstrap/js/popper.min.js',
];

if (vendorInput.length > 0) {
  mix.combine(vendorInput, 'js/vendor.js');
}

if (mix.inProduction()) {
  mix.version();
}
