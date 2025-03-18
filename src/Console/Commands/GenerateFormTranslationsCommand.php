<?php

namespace Riftweb\YourPackage\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateFormTranslationsCommand extends Command
{
    protected $signature = 'riftweb:generate-form-translations {type} {language?}';
    protected $description = 'Generate the language files based on a type (usually a model).';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $type = $this->argument('type');
        $language = $this->argument('language');

        // Ensure the type is lowercase with underscores
        $type = strtolower(str_replace(' ', '_', $type));

        // Define the path to your example language file inside the package
        $exampleFilesPath = __DIR__ . "/../../resources/lang/";

        if (!File::exists($exampleFilesPath)) {
            $this->error("Example language files do not exist.");
            return;
        }

        // If a language is provided, generate the file for that language
        if ($language) {
            $this->generateFileForLanguage($language, $type, $exampleFilesPath);
        } else {
            // Otherwise, scan the lang directory and create the file for all languages
            $this->generateFileForAllLanguages($type, $exampleFilesPath);
        }
    }

    /**
     * Generate language file for a specific language.
     *
     * @param string $language
     * @param string $type
     * @param string $exampleFilesPath
     *
     * @return void
     */
    private function generateFileForLanguage(string $language, string $type, string $exampleFilesPath): void
    {
        $langDirectory = lang_path($language) . '/forms';

        // Ensure the forms directory exists
        if (!File::exists($langDirectory)) {
            File::makeDirectory($langDirectory, 0755, true);
        }

        $targetFile = $langDirectory . "/{$type}.php";

        if (File::exists($exampleFilesPath . 'example_' . $language . '.php')) {
            $exampleFilesPath .= 'example_' . $language . '.php';
        } else {
            $exampleFilesPath .= 'example.php';
        }

        // Copy the example file to the target location
        File::copy($exampleFilesPath, $targetFile);

        $this->info("Language file for '{$language}' has been generated at: {$targetFile}");
    }

    /**
     * Generate language files for all languages in the lang directory.
     *
     * @param string $type
     * @param string $exampleFilePath
     * @return void
     */
    private function generateFileForAllLanguages(string $type, string $exampleFilePath): void
    {
        // Scan the lang directory for all language folders
        $languageDirs = File::directories(lang_path());

        foreach ($languageDirs as $languageDir) {
            $language = basename($languageDir);
            $this->generateFileForLanguage($language, $type, $exampleFilePath);
        }
    }
}
