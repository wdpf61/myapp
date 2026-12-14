<?php
define("ROOT_PATH", dirname(__DIR__));

require_once "config/db_config.php";
require_once "lib/lib.php";


// Controller Autoload
spl_autoload_register(function ($class) {
    $folders = [
        "models/",
        "controllers/",
        "api/"
    ];
    foreach ($folders as $folder) {
        $file = __DIR__ . "/" . $folder . $class . ".php";
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

function view($path, $data = [], $layout = "layouts/layout")
{
    $file = __DIR__ . "/views/" . $path . ".php";

    if (!is_file($file)) {
        die("View Not Found");
    }

    extract($data, EXTR_SKIP);

    ob_start();
    require $file;
    $content = ob_get_clean();

    // Use layout only when provided
    if ($layout !== null) {
        require __DIR__ . "/views/" . $layout . ".php";
    } else {
        echo $content;
    }
}

if (($_GET['route'] ?? '') === 'api') {
    require "routes/api.php";
} else {
    require "routes/web.php";
}
