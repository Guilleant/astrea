<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Pluralizer;
use Illuminate\Support\Str;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;

class ModalMaryUI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:modalmaryui {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea un modal de la librería Mary-UI';

    /**
     * Execute the console command.
     */

    /**
     * Filesystem instance
     * @var Filesystem
     */
    protected $files;

    /**
     * Para almacenar atributos e inputs
     */

    protected $attributes_inputs;

    public function attributesInputs()
    {
        $tablename = $this->modelNameToTableName($this->argument('name'));
        if (env('DB_CONNECTION') === "mysql") {
            return DB::table('information_schema.columns as cl')
                ->where('cl.TABLE_SCHEMA', '=', env('DB_DATABASE'))
                ->where('cl.TABLE_NAME', '=', $tablename)
                ->whereRaw('cl.COLUMN_NAME NOT IN("id", "created_at", "updated_at", "deleted_at")')
                ->selectRaw('group_concat("public $", cl.COLUMN_NAME, ";" SEPARATOR "\n") AS ATTRIBUTES_TABLE, ' .
                    'group_concat("<x-input inline label=\"", concat(UCASE(LEFT(cl.COLUMN_NAME, 1)), LCASE(SUBSTRING(cl.COLUMN_NAME, 2))), "\" wire:model=\"form.", cl.COLUMN_NAME, "\" />" SEPARATOR "\n") AS INPUTS_TABLE, ' .
                    'group_concat("\'", cl.COLUMN_NAME, "\' => $this->", cl.COLUMN_NAME, "," SEPARATOR "\n") AS DATA_TABLE, ' .
                    'group_concat("$this->", cl.COLUMN_NAME, " = $",  "modelItem->", cl.COLUMN_NAME, ";" SEPARATOR "\n") AS ASSIGN_TABLE')
                ->get();
        }

        return DB::table(DB::raw('(SELECT "" AS ATTRIBUTES_TABLE, "" AS INPUTS_TABLE, "" AS DATA_TABLE, "" AS ASSIGN_TABLE) as subquery'))
            ->get();
    }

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
        $this->attributes_inputs = $this->attributesInputs();

        // dd($this->attributes_inputs, (env('DB_CONNECTION') === "mysql"));

        $path = $this->getSourceFilePath();
        $this->makeDirectory(dirname($path));
        $contents = $this->getSourceFile();
        if (!$this->files->exists($path)) {
            $this->files->put($path, $contents);
            $this->info("File : {$this->argument('name')}ModalComponent.php created");
        } else {
            $this->info("File : {$this->argument('name')}ModalComponent.php already exits");
        }

        $path = $this->getSourceFilePathView();
        $this->makeDirectory(dirname($path));
        $contents = $this->getSourceFileView();
        if (!$this->files->exists($path)) {
            $this->files->put($path, $contents);
            $this->info("File : " . strtolower($this->argument('name')) . "-modal-component.php created");
        } else {
            $this->info("File : " . strtolower($this->argument('name')) . "-modal-component.php already exits");
        }

        $path = $this->getSourceFilePathForm();
        $this->makeDirectory(dirname($path));
        $contents = $this->getSourceFileForm();
        if (!$this->files->exists($path)) {
            $this->files->put($path, $contents);
            $this->info("File : " . $this->getSingularClassName($this->argument('name')) . "Form.php created");
        } else {
            $this->info("File : " . $this->getSingularClassName($this->argument('name')) . "Form.php already exits");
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
        return __DIR__ . '/../../../stubs/modalmaryui.stub';
    }

    public function getStubPathView()
    {
        return __DIR__ . '/../../../stubs/modalmaryui.view.stub';
    }

    public function getStubPathForm()
    {
        return __DIR__ . '/../../../stubs/livewire.form.stub';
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
            'NAMESPACE'         => 'App\\Livewire\\Modals',
            'CLASS_NAME'        => $this->getSingularClassName($this->argument('name')),
            'VIEW_NAME'        => strtolower($this->getSingularClassName($this->argument('name'))),
        ];
    }

    public function getStubVariablesView()
    {
        return [
            'CLASS_NAME'        => $this->getSingularClassName($this->argument('name')),
            'INPUTS_MODEL'  => $this->attributes_inputs[0]->INPUTS_TABLE,
        ];
    }

    public function getStubVariablesForm()
    {
        return [
            'NAMESPACE'         => 'App\\Livewire\\Forms',
            'CLASS_NAME'        => $this->getSingularClassName($this->argument('name')),
            'ATTRIBUTES_MODEL'  => $this->attributes_inputs[0]->ATTRIBUTES_TABLE,
            'DATA_MODEL'        => $this->attributes_inputs[0]->DATA_TABLE,
            'ASSIGN_MODEL'      => $this->attributes_inputs[0]->ASSIGN_TABLE,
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

    public function getSourceFileForm()
    {
        return $this->getStubContents($this->getStubPathForm(), $this->getStubVariablesForm());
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
        return base_path('app/Livewire/Modals') . '/' . $this->argument('name') . 'ModalComponent.php';
    }

    public function getSourceFilePathView()
    {
        return base_path('resources/views/livewire/modals') . '/' . strtolower($this->argument('name')) . '-modal-component.blade.php';
    }

    public function getSourceFilePathForm()
    {
        return base_path('app/Livewire/Forms') . '/' . $this->getSingularClassName($this->argument('name')) . 'Form.php';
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

    public function modelNameToTableName(string $modelName): string
    {
        // Convertir CamelCase a snake_case y luego pluralizar
        return Str::plural(Str::snake($modelName));
    }
}
