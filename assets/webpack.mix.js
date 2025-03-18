const mix = require('laravel-mix');

mix.js('assets/app.js', 'public/js')
    .sass('assets/app.scss', 'public/css')
    .version();
