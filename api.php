<?php
header("Content-Type: application/json");
// Incluye las clases
include 'config/Database.php';
include 'models/ClienteModel.php';
include 'models/CamisetasModel.php';
include 'controllers/ClienteController.php';
include 'controllers/CamisetasController.php'; // Asegúrate de que no haya errores de tipeo en el nombre del archivo

// Lee el URI y el método HTTP
$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];

// Elimina el prefijo 'restapi/' del URI si existe
$uri = str_replace('/restapi', '', parse_url($request_uri, PHP_URL_PATH));
$uri_segments = explode('/', trim($uri, '/'));

$resource = isset($uri_segments[0]) ? strtolower($uri_segments[0]) : '';
$id = isset($uri_segments[1]) ? (int)$uri_segments[1] : null;

// Instancia los controladores
$clienteController = new ClienteController();
$camisetasController = new CamisetasController();

switch ($resource) {
    case 'clientes':
        // Lógica para Clientes
        switch ($method) {
            case 'GET':
                if ($id) {
                    $clienteController->verCliente($id);
                } else {
                    $clienteController->obtenerCliente();
                }
                break;
            case 'POST':
                $input = json_decode(file_get_contents('php://input'), true);
                $clienteController->crearCliente($input);
                break;
            case 'PUT':
                $input = json_decode(file_get_contents('php://input'), true);
                if ($id) {
                    $clienteController->actualizarCliente($id, $input);
                } else {
                    jsonResponse(['error' => 'ID requerido para actualizar'], 400);
                }
                break;
            case 'DELETE':
                if ($id) {
                    $clienteController->eliminarCliente($id);
                } else {
                    jsonResponse(['error' => 'ID requerido para eliminar'], 400);
                }
                break;
        }
        break;

    case 'camisetas':
        // Lógica para camisetaes
        switch ($method) {
            case 'GET':
                // Verifica si la ruta es para obtener el precio final
                if (isset($uri_segments[1]) && $uri_segments[1] === 'precio-final' && isset($uri_segments[2])&& isset($uri_segments[3])) {
                $camisetaId = (int)$uri_segments[2];
                $clienteId = (int)$uri_segments[3];
                $camisetasController->obtenerPrecioFinal($camisetaId, $clienteId);

            } else if (isset($uri_segments[1])) {
                // Si hay un id -> ver una camiseta específica
                $camisetasController->verCamiseta((int)$uri_segments[1]);
            } else {
                // Si no hay id -> listar todas
                $camisetasController->obtenerCamiseta();
            }

                break;
            case 'POST':
                $input = json_decode(file_get_contents('php://input'), true);
                $camisetasController->crearcamiseta($input);
                break;
            case 'PUT':
                $input = json_decode(file_get_contents('php://input'), true);
                if ($id) {
                    $camisetasController->actualizarcamiseta($id, $input);
                } else {
                    jsonResponse(['error' => 'ID requerido para actualizar'], 400);
                }
                break;
            case 'DELETE':
                if ($id) {
                    $camisetasController->eliminarcamiseta($id);
                } else {
                    jsonResponse(['error' => 'ID requerido para eliminar'], 400);
                }
                break;
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Ruta no encontrada']);
        break;
}
?>