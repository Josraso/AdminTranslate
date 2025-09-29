<?php
namespace FacturaScripts\Plugins\AdminTranslate;

use FacturaScripts\Core\Base\InitClass;
use FacturaScripts\Core\Base\ViewManager;

class Init extends InitClass
{
    public function init()
    {
        // Creamos carpeta de traducciones si no existe
        $dir = __DIR__ . '/Translation';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        // Registramos carpeta de vistas en Twig
        ViewManager::addPath(__DIR__ . '/Views', 'AdminTranslate');
    }

    public function update()
    {
        // No es necesario hacer nada al actualizar
        return true;
    }
}


