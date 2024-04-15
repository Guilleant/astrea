<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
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
        $this->crearComponente($modelo);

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
    }
}
