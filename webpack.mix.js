const mix = require('laravel-mix');
const TerserPlugin = require('terser-webpack-plugin');
const path = require('path');

mix.webpackConfig({
    stats: {
        children: true,
    },
    optimization: {
        minimize: true,
        minimizer: [new TerserPlugin({
            terserOptions: {
                mangle: true, // Note `mangle` is set to `true` to obfuscate the code
                compress: true,
            },
        })],
    },
    resolve: {
        alias: {
            '@paymentMethods': path.resolve(__dirname, 'resources/assets/core/js/paymentMethods/'),
        },
    },
});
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


mix.options({ processCssUrls: false });

/**
 * Backend
 */

mix.copy('node_modules/dropzone/dist/min/dropzone.min.js', 'public/assets/backend/js/vendors/dropzone.min.js');
mix.copy('node_modules/@ckeditor/ckeditor5-build-classic/build/ckeditor.js', 'public/assets/backend/js/vendors/ckeditor.js');
mix.copy('resources/assets/vendors/jquery.min.js', 'public/assets/backend/js/jquery.min.js');
mix.copy('resources/assets/backend/js/media.js', 'public/assets/backend/js/media.js');
mix.copy('resources/assets/backend/js/iconPicker.js', 'public/assets/backend/js/iconPicker.js');
mix.copy('resources/assets/backend/js/bulkDelete.js', 'public/assets/backend/js/bulkDelete.js');
mix.js('resources/assets/custom/axios.js', 'public/assets/custom/js/axios.min.js');

mix.js('resources/assets/backend/js/product_v3.js', 'public/assets/backend/js/product_v3.js').vue();

mix.scripts([
    'node_modules/jquery-ui-dist/jquery-ui.min.js',
    'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js',
    'node_modules/select2/dist/js/select2.min.js',
    'node_modules/cloneya/dist/jquery-cloneya.min.js',
    'node_modules/handlebars/dist/handlebars.min.js',
    'node_modules/codemirror/lib/codemirror.js',
], 'public/assets/backend/js/vendor.js');

mix.js('resources/assets/backend/js/main.js', 'public/assets/backend/js/main.js');
mix.sass('resources/assets/backend/css/app.scss', 'public/assets/backend/css/');

if (mix.inProduction()) {
    mix.version();
}

/**
 * Modern Tailwind Theme
 */
mix.copy('node_modules/axios/dist/axios.min.js', 'public/assets/themes/tailwind/js/axios.min.js');
mix.copy('node_modules/vue/dist/vue.global.prod.js', 'public/assets/themes/tailwind/js/vue.min.js');
mix.copy('node_modules/@ckeditor/ckeditor5-build-classic/build/ckeditor.js', 'public/assets/themes/tailwind/js/vendors/ckeditor.js');
// mix.copy('resources/themes/tailwind/assets/img/', 'public/assets/themes/tailwind/img');
mix.postCss('resources/themes/tailwind/assets/css/app.css', 'public/assets/themes/tailwind/css', [
    require('@tailwindcss/postcss'),
])
    .js('resources/themes/tailwind/assets/js/app.js', 'public/assets/themes/tailwind/js')
    .js('resources/themes/tailwind/assets/js/checkout.js', 'public/assets/themes/tailwind/js/checkout.js');
