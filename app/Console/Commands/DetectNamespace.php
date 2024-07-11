<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DetectNamespace extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:detect-namespace';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Detect application namespace';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $composer = json_decode(File::get(base_path('composer.json')), true);
        $psr4 = $composer['autoload']['psr-4'];

        foreach ($psr4 as $namespace => $path) {
            if ($path === 'app/') {
                $this->info("Application namespace detected: $namespace");
                return;
            }
        }

        $this->error('Unable to detect application namespace.');
    }
}
