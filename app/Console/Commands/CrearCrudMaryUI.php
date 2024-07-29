<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Pluralizer;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class CrearCrudMaryUI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:crudmaryui {modelo}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea CRUD para MaryUI';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Recibe el argumento pasado al comando
        $modelo = $this->argument('modelo');

        // Ejecuta los comandos para crear archivos
        $this->crearModelo($modelo);
        $this->crearServices($modelo);
        $this->crearModalMaryUI($modelo . 's');
        $this->crearComponente($modelo . 's');

        $this->info('Archivos creados satisfactoriamente.');
    }

    protected function crearModelo($nombreModelo)
    {
        $process = new Process(['php', 'artisan', 'make:model', $nombreModelo]);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $this->info($process->getOutput());
    }

    protected function crearServices($nombreModelo)
    {
        $process = new Process(['php', 'artisan', 'make:services', $nombreModelo]);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $this->info($process->getOutput());
    }

    protected function crearModalMaryUI($nombreModelo)
    {
        $process = new Process(['php', 'artisan', 'make:modalmaryui', $nombreModelo]);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $this->info($process->getOutput());
    }

    protected function crearComponente($nombreModelo)
    {
        $process = new Process(['php', 'artisan', 'make:livewire', $nombreModelo . 'Component']);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $this->info($process->getOutput());

        try {
            // Proceso para poder obtener el archivo creado y así poder cambiar las variables tipo $VARIABLE_NAME$
            $salidaprocess = str_replace("//", "/", $process->getOutput());

            // Depurar la salida del proceso
            Log::info('Salida del proceso:', ['output' => $salidaprocess]);

            // Obtener Component
            $message_parts = explode("CLASS:", str_replace("\e[39;22m ", "",  $salidaprocess));

            if (isset($message_parts[1])) {
                $parts = explode("VIEW:", $message_parts[1]);

                // Buscar el Component
                if (isset($parts[0])) {
                    $classpath = trim($parts[0]);

                    // Reemplazar las barras y depurar la ruta del componente
                    $classpath = str_replace("/", DIRECTORY_SEPARATOR, $classpath);
                    Log::info('Ruta del componente:', ['classpath' => $classpath]);

                    // Verificar si el archivo existe antes de intentar leerlo
                    $fullClassPath = base_path($classpath);
                    if (!file_exists($fullClassPath)) {
                        $this->info('El archivo del componente no existe:', ['path' => $fullClassPath]);
                        // throw new \Exception("El archivo del componente no existe: $fullClassPath");
                    }

                    $contenidoStub = file_get_contents($fullClassPath);
                    // Reemplaza las variables en el stub
                    $contenidoComponente = str_replace(['$CLASS_NAME$'], [$this->getSingularClassName($nombreModelo)], $contenidoStub);
                    // Guarda el contenido en un nuevo archivo
                    file_put_contents($fullClassPath, $contenidoComponente);
                }

                // Buscar el view
                if (isset($parts[1])) {
                    // Obtener el view
                    $parts2 = explode("resources\\", $parts[1]);
                    if (isset($parts2[1])) {
                        $viewpath = trim($parts2[1]);

                        // Reemplazar las barras y depurar la ruta del view
                        $viewpath = str_replace("/", DIRECTORY_SEPARATOR, $viewpath);
                        Log::info('Ruta del view:', ['viewpath' => $viewpath]);

                        $fullViewPath = resource_path($viewpath);
                        // Verificar si el archivo existe antes de intentar leerlo
                        if (!file_exists($fullViewPath)) {
                            $this->info('El archivo del view no existe:', ['path' => $fullViewPath]);
                            // throw new \Exception("El archivo del view no existe: $fullViewPath");
                        }

                        // Lee el contenido del stub del componente Livewire
                        $contenidoStub = file_get_contents($fullViewPath);

                        // Reemplaza las variables en el stub
                        $contenidoComponente = str_replace(['$CLASS_NAME$', '$VIEW_MODAL_NAME$'], [$nombreModelo, strtolower($nombreModelo)], $contenidoStub);

                        // Guarda el contenido en un nuevo archivo
                        file_put_contents($fullViewPath, $contenidoComponente);
                    }
                }
            }
        } catch (\Throwable $th) {
            $this->info("No se actualizaron los archivos del componente");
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

    // protected function crearComponente($nombreModelo)
    // {
    //     $process = new Process(['php', 'artisan', 'make:livewire', $nombreModelo . 'Component']);
    //     $process->run();

    //     if (!$process->isSuccessful()) {
    //         throw new ProcessFailedException($process);
    //     }

    //     // //Proceso para poder obtener el archivo creado y así poder cambiar las variables tipo $VARIABLE_NAME$
    //     // $salidaprocess = $process->getOutput();

    //     // //Obtener Component
    //     // $message_parts = explode("CLASS:", $salidaprocess);

    //     // if ($message_parts[1]) {
    //     //     $parts = explode("VIEW:", $message_parts[1]);
    //     //     //Buscar el Component
    //     //     if ($parts[0]) {
    //     //         $classpath = trim($parts[0]);
    //     //         $contenidoStub = file_get_contents(base_path($classpath));
    //     //         // Reemplaza las variables en el stub
    //     //         $contenidoComponente = str_replace(['$CLASS_NAME$'], [$this->getSingularClassName($nombreModelo)], $contenidoStub);
    //     //         // Guarda el contenido en un nuevo archivo
    //     //         file_put_contents(base_path($classpath), $contenidoComponente);
    //     //     }

    //     //     //Buscar el view
    //     //     if ($parts[1]) {
    //     //         //Obtener el view
    //     //         $parts2 = explode("resources\\", $parts[1]);
    //     //         if ($parts2[1]) {
    //     //             $viewpath = trim($parts2[1]);
    //     //             // Lee el contenido del stub del componente Livewire
    //     //             $contenidoStub = file_get_contents(resource_path($viewpath));

    //     //             // Reemplaza las variables en el stub
    //     //             $contenidoComponente = str_replace(['$CLASS_NAME$', '$VIEW_MODAL_NAME$'], [$nombreModelo, strtolower($nombreModelo)], $contenidoStub);

    //     //             // Guarda el contenido en un nuevo archivo
    //     //             file_put_contents(resource_path($viewpath), $contenidoComponente);
    //     //         }
    //     //     }
    //     // }


    //     $this->info($process->getOutput());
    // }
}
