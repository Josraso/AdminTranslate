<?php
namespace FacturaScripts\Plugins\AdminTranslate\Controller;

use FacturaScripts\Core\Base\Controller;
use FacturaScripts\Core\Tools;

class Translate extends Controller
{
    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = 'admin';
        $data['title'] = 'Traducciones';
        $data['icon'] = 'fa-solid fa-language';
        return $data;
    }

    public function run(): void
    {
        parent::run();

        $pluginDir = dirname(__DIR__);
        $translationDir = $pluginDir . '/Translation';
        if (!is_dir($translationDir)) {
            @mkdir($translationDir, 0755, true);
        }

        $availableLangs = [];
        try {
            $availableLangs = Tools::lang()->getAvailableLanguages();
        } catch (\Throwable $e) {
            $availableLangs = [];
        }

        $lang = $_REQUEST['lang'] ?? (method_exists('\FacturaScripts\Core\Tools', 'lang') ? Tools::lang()->getLang() : 'es_ES');
        $file = $translationDir . '/' . $lang . '.json';
        $translations = [];
        if (file_exists($file)) {
            $translations = json_decode(file_get_contents($file), true) ?: [];
        }

        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'save') {
                $keys = $_POST['key'] ?? [];
                $vals = $_POST['val'] ?? [];
                $newkey = trim($_POST['new_key'] ?? '');
                $newval = trim($_POST['new_val'] ?? '');

                $result = [];
                foreach ($keys as $i => $k) {
                    $k = trim($k);
                    if ($k === '') continue;
                    $result[$k] = $vals[$i] ?? '';
                }
                if ($newkey !== '') {
                    $result[$newkey] = $newval;
                }

                $merged = array_merge($translations, $result);

                $delKeys = $_POST['delete_keys'] ?? [];
                foreach ($delKeys as $dk) {
                    unset($merged[$dk]);
                }

                @file_put_contents($file, json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                $message = 'Traducciones guardadas.';
                $translations = $merged;
            }
        }

        // Pasamos datos a la plantilla Twig
        $this->setTemplate('@AdminTranslate/translate.html.twig');
        $this->setTemplateVars([
            'translations' => $translations,
            'lang' => $lang,
            'availableLangs' => $availableLangs,
            'message' => $message,
        ]);
    }
}
