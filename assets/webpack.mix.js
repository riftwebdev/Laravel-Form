const mix = require('laravel-mix');

mix.js('app.js', 'public/js')
    .sass('app.scss', 'public/css')
    .version();
