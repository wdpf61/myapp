
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log');

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Get URL segments
$path = trim($_GET['path'] ?? '', '/');
$segments = explode('/', $path);

$controllerName = ucfirst($segments[0] ?? '') . "Controller";
$action =$segments[1]?? "index";
$id = $segments[2] ?? null;

// Load API Controller
$controllerFile = dirname(__DIR__) . "/api/" . $controllerName . ".php";

if (!is_file($controllerFile)) {
    http_response_code(404);
    echo json_encode(["message" => "API Controller Not Found"]);
    exit;
}

require_once $controllerFile;

// Check controller class
if (!class_exists($controllerName)) {
    http_response_code(404);
    echo json_encode(["message" => "Controller Class Not Found"]);
    exit;
}

// Create controller object
$controller = new $controllerName();

// HTTP Method
$httpMethod = $_SERVER['REQUEST_METHOD'];

// $action = match ($httpMethod) {
//     "GET" => $id ? "show" : "index",
//     "POST" => "store",
//     "PUT", "PATCH" => "update",
//     "DELETE" => "delete",
//     default => null
// };

// // Check method
// if (!$action || !method_exists($controller, $action)) {
//     http_response_code(404);
//     echo json_encode(["message" => "API Method Not Found"]);
//     exit;
// }

if (!method_exists($controller, $action)) {
    http_response_code(404);
    exit(json_encode(["message" => "API Method Not Found"]));
}

// Get request body
$rawData = file_get_contents("php://input");
$body = json_decode($rawData, true) ?? [];

// Merge request parameters
$params = array_merge($_GET, $_POST, $body);

// Execute controller method
if(is_null($id)){
    $result = $controller->$action($params);
}else{
    $result = $controller->$action($id,$params);
}

// JSON response
echo json_encode($result);
