<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Pluralizer;
use Illuminate\Filesystem\Filesystem;

class ModalWE extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:modal-w-e {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea un modal de la librería wire-elements/modal';

    /**
     * Execute the console command.
     */

    /**
     * Filesystem instance
     * @var Filesystem
     */
    protected $files;

    /**
     * Create a new command instance.
     * @param Filesystem $files
     */
    public function __construct(Filesystem $files)
    {
        parent::__construct();

        $this->files = $files;
    }

    public function handle()
    {
        $path = $this->getSourceFilePath();
        $this->makeDirectory(dirname($path));
        $contents = $this->getSourceFile();
        if (!$this->files->exists($path)) {
            $this->files->put($path, $contents);
            $this->info("File : {$this->argument('name')}Modal.php created");
        } else {
            $this->info("File : {$this->argument('name')}Modal.php already exits");
        }

        $path = $this->getSourceFilePathView();
        $this->makeDirectory(dirname($path));
        $contents = $this->getSourceFileView();
        if (!$this->files->exists($path)) {
            $this->files->put($path, $contents);
            $this->info("File : " . strtolower($this->argument('name')) . "-modal.php created");
        } else {
            $this->info("File : " . strtolower($this->argument('name')) . "-modal.php already exits");
        }
    }

    /**
     * Return the Singular Capitalize Name
     * @param $name
     * @return string
     */
    public function getSingularClassName($name)
    {
        return ucwords(Pluralizer::singular($name));
    }


    /**
     * Return the stub file path
     * @return string
     *
     */
    public function getStubPath()
    {
        return __DIR__ . '/../../../stubs/modal-w-e.stub';
    }

    public function getStubPathView()
    {
        return __DIR__ . '/../../../stubs/modal-w-e.view.stub';
    }

    /**
     **
     * Map the stub variables present in stub to its value
     *
     * @return array
     *
     */
    public function getStubVariables()
    {
        return [
            'NAMESPACE'         => 'App\\Livewire\\ModalWE',
            'CLASS_NAME'        => $this->getSingularClassName($this->argument('name')),
        ];
    }

    public function getStubVariablesView()
    {
        return [
            'CLASS_NAME'        => $this->getSingularClassName($this->argument('name')),
        ];
    }

    /**
     * Get the stub path and the stub variables
     *
     * @return bool|mixed|string
     *
     */
    public function getSourceFile()
    {
        return $this->getStubContents($this->getStubPath(), $this->getStubVariables());
    }

    public function getSourceFileView()
    {
        return $this->getStubContents($this->getStubPathView(), $this->getStubVariablesView());
    }


    /**
     * Replace the stub variables(key) with the desire value
     *
     * @param $stub
     * @param array $stubVariables
     * @return bool|mixed|string
     */
    public function getStubContents($stub, $stubVariables = [])
    {
        $contents = file_get_contents($stub);

        foreach ($stubVariables as $search => $replace) {
            $contents = str_replace('$' . $search . '$', $replace, $contents);
        }
        return $contents;
    }

    /**
     * Get the full path of generate class
     *
     * @return string
     */
    public function getSourceFilePath()
    {
        return base_path('app/Livewire/ModalWE') . '/' . $this->getSingularClassName($this->argument('name')) . 'Modal.php';
    }

    public function getSourceFilePathView()
    {
        return base_path('resources/views/livewire/modalwes') . '/' . strtolower($this->getSingularClassName($this->argument('name'))) . '-modal.blade.php';
    }

    /**
     * Build the directory for the class if necessary.
     *
     * @param  string  $path
     * @return string
     */
    protected function makeDirectory($path)
    {
        if (!$this->files->isDirectory($path)) {
            $this->files->makeDirectory($path, 0777, true, true);
        }
        return $path;
    }
}
