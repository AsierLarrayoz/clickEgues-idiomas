<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class FindMissingTranslations extends Command
{
    // El nombre del comando que escribiremos en la consola (por defecto escanea 'eu')
    protected $signature = 'lang:missing {locale=eu}';

    protected $description = 'Escanea el proyecto y lista los textos __() que no están traducidos.';

    public function handle()
    {
        $locale = $this->argument('locale');

        // Dependiendo de tu versión de Laravel, la carpeta puede ser /lang o /resources/lang
        $jsonPath = base_path("lang/{$locale}.json");
        if (!File::exists($jsonPath)) {
            $jsonPath = resource_path("lang/{$locale}.json");
        }

        // Cargamos las traducciones que YA tienes hechas
        $existingTranslations = [];
        if (File::exists($jsonPath)) {
            $existingTranslations = json_decode(File::get($jsonPath), true) ?? [];
        } else {
            $this->warn("No se encontró el archivo {$locale}.json. Se listarán todas las frases.");
        }

        // Carpetas a escanear (Controladores, Actions, y Vistas)
        $directories = [
            app_path(),
            resource_path('views'),
        ];

        $extractedStrings = [];

        // Regex para buscar: __('Texto') o @lang('Texto') o trans('Texto')
        $pattern = '/(__|@lang|trans)\([\'"]([^\'"]+)[\'"]/';

        foreach ($directories as $dir) {
            $files = File::allFiles($dir);
            foreach ($files as $file) {
                if ($file->getExtension() === 'php') {
                    $content = File::get($file);
                    if (preg_match_all($pattern, $content, $matches)) {
                        // Guardamos lo que hay dentro de las comillas
                        foreach ($matches[2] as $match) {
                            $extractedStrings[] = $match;
                        }
                    }
                }
            }
        }

        // Quitamos duplicados (si has usado __('Guardar') en 5 vistas distintas)
        $extractedStrings = array_unique($extractedStrings);

        // Comparamos con las que ya tienes
        $missing = [];
        foreach ($extractedStrings as $string) {
            // Si la clave no existe en tu JSON, o existe pero está vacía "", nos falta
            if (!array_key_exists($string, $existingTranslations) || $existingTranslations[$string] === '') {
                $missing[] = [$string]; // Formato array para que la tabla lo pinte bien
            }
        }

        // Resultados
        if (empty($missing)) {
            $this->info("Tu archivo {$locale}.json está 100% traducido.");
        } else {
            $this->error("Se encontraron " . count($missing) . " textos sin traducir al '{$locale}':");
            $this->table(['Texto Original (Español)'], $missing);
        }
    }
}
