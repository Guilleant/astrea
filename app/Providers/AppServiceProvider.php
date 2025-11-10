<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        // Blade::component('mary-modal', \App\View\Components\AppBrand::class);
        // Ruta del directorio de componentes
        $componentsDir = resource_path('views/components/ui/mary/src/View/Components/');

        // Obtener todos los archivos PHP en el directorio de componentes
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($componentsDir));

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                // Obtener el nombre de la clase
                $class = $this->getClassFromFile($file->getPathname());
                if ($class && is_subclass_of($class, \Illuminate\View\Component::class)) {
                    // Registrar el componente
                    $alias = '' . \Illuminate\Support\Str::kebab(class_basename($class));
                    Blade::component($alias, $class);
                }
            }
        }
    }


    /**
     * Obtener el nombre de la clase completa desde el archivo PHP.
     *
     * @param string $file
     * @return string|null
     */
    protected function getClassFromFile($file)
    {
        $content = file_get_contents($file);
        if (
            preg_match('/namespace\s+(.+?);/', $content, $namespaceMatch) &&
            preg_match('/class\s+([^\s]+)/', $content, $classMatch)
        ) {
            return $namespaceMatch[1] . '\\' . $classMatch[1];
        }
        return null;
    }
}
