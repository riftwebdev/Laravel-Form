<?php

namespace Riftweb\Form;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Riftweb\Form\Exceptions\InvalidMethodException;
use Riftweb\Form\Exceptions\InvalidParametersException;

/**
 * @mixin \Illuminate\View\Compilers\BladeCompiler
 */
class RiftFormViewDirectiveServiceProvider extends ServiceProvider
{
    public const AVAILABLE_METHODS = ['store', 'update', 'patch', 'put', 'get', 'post', 'delete'];
    public const REGULAR_METHODS = ['get', 'post'];
    public const LARAVEL_METHODS = ['store', 'patch', 'put', 'delete'];

    public const LARAVEL_METHODS_MAPPING = [
        'store' => 'post',
        'update' => 'patch',
        'patch' => 'patch',
        'put' => 'put',
        'delete' => 'delete',
    ];

    private const LARAVEL_METHOD_TO_REGULAR_METHOD_MAPPING = [
        'patch' => 'post',
        'put' => 'post',
        'delete' => 'post',
    ];

    public function register()
    {
    }
    public function boot()
    {
        // Register custom Blade directive
        Blade::directive('riftForm', function ($expression) {
            // Parse parameters correctly
            $parameters = collect(explode(',', $expression))
                ->map(fn ($param) => trim($param, " \t\n\r\0\x0B'\""));

            if ($parameters->count() !== 3) {
                throw new InvalidParametersException(implode(', ', $parameters));
            }

            // Extract individual parameters
            $action = $parameters->get(0);
            $laravelMethod = $parameters->get(1);
            $dataType = $parameters->get(2);

            if (!in_array($laravelMethod, self::AVAILABLE_METHODS)) {
                throw new InvalidMethodException($laravelMethod);
            }

            $laravelMethod = in_array($laravelMethod, self::LARAVEL_METHODS) ?
                self::LARAVEL_METHODS_MAPPING[$laravelMethod] :
                $laravelMethod;

            $method = in_array($laravelMethod, self::REGULAR_METHODS) ?
                $laravelMethod :
                self::LARAVEL_METHOD_TO_REGULAR_METHOD_MAPPING[$laravelMethod];

            $method = strtoupper($method);
            $laravelMethod = strtoupper($laravelMethod);


            // Return the form HTML
            $text = "<form class=\"riftweb-form\" action=\"$action\" method=\"$method\" data-type=\"$dataType\" data-action=\"$laravelMethod\">";

            if ($laravelMethod !== $method) {
                $text .= "<input type=\"hidden\" name=\"_method\" value=\"$laravelMethod\">";
            }

            $text .= csrf_field();

            return $text;
        });

        Blade::directive('endRiftForm', function () {
            // Return the closing form tag
            return '<?php echo "</form>"; ?>';
        });
    }
}