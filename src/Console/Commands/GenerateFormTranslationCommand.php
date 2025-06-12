<?php

namespace Riftweb\Form\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Throwable;

class GenerateFormTranslationCommand extends Command
{
    public string $exampleFilesPath;
    protected string $signature = 'rift-form:generate-translations {type} {language?}';
    protected string $description = 'Generate the language files based on a type (usually a model).';

    public function __construct()
    {
        parent::__construct();
        $this->exampleFilesPath = __DIR__ . "/../../resources/lang/";
    }

    public function handle(): void
    {
        $type = $this->argument('type');
        $language = $this->argument('language');

        // Ensure the type is lowercase with underscores
        $type = strtolower(str_replace(' ', '_', $type));

        if (!File::exists($this->exampleFilesPath)) {
            $this->error("Example language files do not exist.");
            return;
        }

        if ($language) {
            $this->generateFileForLanguage($language, $type);
            return;
        }

        $this->generateFileForAllLanguages($type);
    }

    private function generateFileForLanguage(string $language, string $type): void
    {
        $langDirectory = lang_path($language) . '/forms';

        // Ensure the forms directory exists
        $createdDirectory = $this->createDirectory($langDirectory);

        if (!$createdDirectory) {
            return;
        }

        $demoFilePath = $this->getExampleFilePath($language);
        $targetFile = $langDirectory . "/$type.php";

        // Copy the example file to the target location
        if (File::exists($targetFile)) {
            $this->info("File already exists: $targetFile");
            return;
        }

        try {
            File::copy($demoFilePath, $targetFile);
        } catch (Throwable $e) {
            $this->error("Error generating language file for '$language': {$e->getMessage()}");
            return;
        }

        $this->info("Language file for '$language' has been generated at: $targetFile");
    }

    private function createDirectory($path): bool
    {
        try {
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            } else {
                $this->info("Directory already exists: $path");
                $this->info("Changing permissions to 0755");
                File::chmod($path, 0755);
            }
            return true;
        } catch (Throwable $e) {
            $this->error("Error changing permissions: {$e->getMessage()}");
            report($e);
            return false;
        }
    }

    private function getExampleFilePath($language): string
    {
        $demoFile = $this->exampleFilesPath;
        $defaultFile = 'example.php';
        $localeFile = 'example_' . $language . '.php';

        $localeFileExists = File::exists($this->exampleFilesPath . $localeFile);

        return $demoFile . ($localeFileExists ? $localeFile : $defaultFile);
    }

    private function generateFileForAllLanguages(string $type): void
    {
        // Scan the lang directory for all language folders
        $languageDirs = File::directories(lang_path());

        $languageDirs = array_filter($languageDirs, function ($dir) {
            return basename($dir) !== 'vendor';
        });

        foreach ($languageDirs as $languageDir) {
            $language = basename($languageDir);
            $this->generateFileForLanguage($language, $type);
        }
    }
}
