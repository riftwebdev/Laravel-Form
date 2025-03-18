<?php

namespace Riftweb\Form;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Riftweb\Form\Exceptions\MissingAssetsException;

class RiftFormAssetsDirectiveServiceProvider extends ServiceProvider
{
    public function register()
    {
    }
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../assets/public/js/app.js' => public_path('assets/js/vendor/riftweb-form.js'),
            __DIR__ . '/../assets/public/css/app.css' => public_path('assets/css/vendor/riftweb-form.css'),
        ], 'laravel-assets');

        // Register custom Blade directive
        Blade::directive('axiosFormJs', function () {
            $jsUrl = mix('assets/js/vendor/riftweb-form.js')?: asset('assets/js/vendor/riftweb-form.js');  // Replace with your actual JS file path
            $cssUrl = mix('assets/css/vendor/riftweb-form.css')?: asset('assets/css/vendor/riftweb-form.css');  // Replace with your actual CSS file path

            if (empty($jsUrl) || empty($cssUrl)) {
                throw new MissingAssetsException();
            }
            // Output the <link> and <script> tags for CSS and JS
            return "<?php echo '<link rel=\"stylesheet\" href=\"$cssUrl\">'; ?>\r\n<?php echo '<script src=\"$jsUrl\"></script>'; ?>";
        });

        // Register custom Blade directive to inject translations
        Blade::directive('formTranslations', function () {
            $cacheEnabled = config('riftweb-form-axios.cache');
            $cacheKey = 'riftweb-form-translations';
            $translations = null;

            if ($cacheEnabled) {
                $translations = Cache::get($cacheKey);
            }

            if (!$cacheEnabled || !$translations) {
                $languages = File::directories(lang_path());  // Get all the language directories
                $translations = [];

                // Loop through each language folder and get the translation files
                foreach ($languages as $language) {
                    $langFiles = File::allFiles($language . '/forms');

                    foreach ($langFiles as $file) {
                        // Get the filename without extension to use as a key
                        $key = basename($file, '.php');
                        $translations[$language][$key] = include($file->getRealPath());
                    }
                }

                // Cache the translations for 1 hour
                if ($cacheEnabled) {
                    Cache::put($cacheKey, $translations, now()->addHour());
                }
            }

            $translationsJson = json_encode($translations);

            // Return the script tag with translations in JS
            return "<script>window.formAxiosTranslations = $translationsJson;</script>";
        });
    }
}