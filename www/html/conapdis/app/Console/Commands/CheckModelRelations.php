<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Str;
use ReflectionClass;
use Throwable;

class CheckModelRelations extends Command
{
    protected $signature = 'models:check-relations {--namespace=App\\Models}';
    protected $description = 'Revisa todos los modelos y valida que las relaciones Eloquent funcionen correctamente';

    public function handle()
    {
        $namespace = $this->option('namespace');
        $modelPath = app_path('Models');
        $models = $this->getModelClasses($modelPath, $namespace);
        $this->info("\nRevisando relaciones de modelos en: $namespace\n");
        foreach ($models as $modelClass) {
            $this->line("\n<fg=yellow>$modelClass</>");
            try {
                $model = new $modelClass;
            } catch (Throwable $e) {
                $this->error("  No se pudo instanciar: " . $e->getMessage());
                continue;
            }
            $reflection = new ReflectionClass($model);
            $methods = $reflection->getMethods();
            $found = false;
            foreach ($methods as $method) {
                if ($method->class !== $modelClass) continue;
                if ($method->getNumberOfParameters() > 0) continue;
                $name = $method->getName();
                // Ignorar métodos mágicos y de utilidad
                if (Str::startsWith($name, '__') || in_array($name, ['getAttribute', 'setAttribute', 'getTable', 'setTable'])) continue;
                try {
                    $result = $model->$name();
                } catch (Throwable $e) {
                    continue;
                }
                if ($result instanceof Relation) {
                    $found = true;
                    try {
                        // Probar consulta simple
                        $result->getRelated()->first();
                        $this->info("  [OK] $name: " . class_basename($result));
                    } catch (Throwable $e) {
                        $this->error("  [ERROR] $name: " . class_basename($result) . " - " . $e->getMessage());
                    }
                }
            }
            if (!$found) {
                $this->warn("  No se detectaron relaciones Eloquent en este modelo.");
            }
        }
        $this->info("\nRevisión finalizada.\n");
    }

    protected function getModelClasses($path, $namespace)
    {
        $classes = [];
        foreach (scandir($path) as $file) {
            if ($file === '.' || $file === '..') continue;
            $full = $path . DIRECTORY_SEPARATOR . $file;
            if (is_dir($full)) {
                $classes = array_merge($classes, $this->getModelClasses($full, $namespace . '\\' . $file));
            } elseif (Str::endsWith($file, '.php')) {
                $class = $namespace . '\\' . pathinfo($file, PATHINFO_FILENAME);
                if (class_exists($class) && is_subclass_of($class, Model::class)) {
                    $classes[] = $class;
                }
            }
        }
        return $classes;
    }
}
