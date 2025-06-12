<?php

namespace Riftweb\Form\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CompileAssetsCommand extends Command
{
    protected string $signature = 'rift-form:compile-assets';
    protected string $description = 'Install npm dependencies and compile assets';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): void
    {
        $this->info('Compiling assets...');

        // Run npm install
        exec('cd ' . base_path('vendor/riftweb/laravel-form/assets') . ' && npm install', $output, $status);
        if ($status === 0) {
            $this->info('NPM install completed.');
        } else {
            $this->error('NPM install failed.');
        }

        // Run npm run dev or prod
        exec('cd ' . base_path('vendor/riftweb/laravel-form/assets') . ' && npm run dev', $output, $status);
        if ($status === 0) {
            $this->info('Assets compiled successfully.');
        } else {
            $this->error('Asset compilation failed.');
        }
    }
}
