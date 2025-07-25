const mix = require('laravel-mix');

mix.setPublicPath('public'); // Garante que a pasta `public` está dentro da pasta atual
mix.js('app.js', 'js').version();
