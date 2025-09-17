<?php
include_once 'models/CamisetasModel.php';
include_once 'models/ClienteModel.php';
include_once 'views/jsonResponse.php';

class CamisetasController {
    private $model;

    // EL CONSTRUCTOR CORREGIDO: ahora recibe la conexión a la base de datos
    public function __construct() {
        $this->model = new CamisetasModel();
    }
    public function obtenerCamiseta() {
        $data = $this->model->getAll();
        jsonResponse($data);
        }
    
    public function verCamiseta($id) {
        $ver = $this->model->findById($id);
        if ($ver) {
            jsonResponse($ver);
        } else {
            jsonResponse(['error' => 'Producto no encontrado'], 404);
        }
    }
    
    public function crearCamiseta() {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['titulo']) || !isset($input['club']) || !isset($input['pais']) || !isset($input['tipo']) ||!isset($input['color']) || !isset($input['precio']) || 
    !isset($input['detalles']) || !isset($input['codigo_producto']) || !isset($input['precio_oferta'])) {
        jsonResponse(['error' => 'Faltan campos requeridos para crear un nuevo producto.'], 400); 
        return;
    }

    $nuevo = $this->model->create(
        $input['titulo'], 
        $input['club'],
        $input['pais'],
        $input['tipo'],
        $input['color'],
        $input['precio'], 
        $input['detalles'],
        $input['codigo_producto'],
        $input['precio_oferta'] ?? null,
        $input['tallas_disponibles'] ?? []
    );

    if ($nuevo) {
        jsonResponse(['mensaje' => 'producto creado exitosamente', 'Camiseta' => $nuevo], 201);
    } else {
        jsonResponse(['error' => 'Error al crear el producto'], 500);
    }
}

public function actualizarCamiseta($id) {
    // 1. Lee los datos JSON de la solicitud
    $input = json_decode(file_get_contents('php://input'), true);

    // 2. Valida que los campos requeridos estén presentes en el JSON.
    // Se agregan las validaciones para 'color' y 'codigo_producto'.
    if (!isset($input['titulo']) || !isset($input['club']) || !isset($input['pais']) || !isset($input['tipo']) || !isset($input['color']) || !isset($input['precio']) || !isset($input['detalles']) || !isset($input['codigo_producto']) || !isset($input['precio_oferta'])) {
        jsonResponse(['error' => 'Faltan campos requeridos para actualizar el producto.'], 400); 
        return;
    }

    // 3. Llama al método 'update' del modelo con el ID y TODOS los datos de entrada.
    $actualizado = $this->model->update(
        $id,
        $input['titulo'], 
        $input['club'],
        $input['pais'],
        $input['tipo'],
        $input['color'],  // <--- Este campo faltaba
        $input['precio'], 
        $input['detalles'],
        $input['codigo_producto'], // <--- Este campo faltaba
        $input['precio_oferta'] ?? null,
        $input['tallas_disponibles'] ?? []
    );

    // 4. Responde al cliente según el resultado de la actualización
    if ($actualizado) {
        jsonResponse(['mensaje' => 'producto actualizado', 'Camiseta' => $actualizado]);
    } else {
        jsonResponse(['error' => 'producto no encontrada o sin cambios'], 404);
    }
}

// En tu archivo CamisetasController.php
// ...

public function obtenerPrecioFinal($camisetaId, $clienteId) {
    $clienteModel = new ClienteModel();

    // 1. Validar IDs
    if (!is_numeric($camisetaId) || !is_numeric($clienteId)) {
        jsonResponse(['error' => 'IDs inválidos'], 400);
        return;
    }

    // 2. Obtener datos
    $camiseta = $this->model->findById($camisetaId);
    $cliente = $clienteModel->findById($clienteId);

    if (!$camiseta || !$cliente) {
        jsonResponse(['error' => 'Camiseta o cliente no encontrados'], 404);
        return;
    }

    // 3. Precio por defecto (precio base)
    $precioFinal = (float) $camiseta['precio'];

    // 4. Lógica de negocio
    $nombreComercial = strtolower(trim($cliente['nombre_comercial']));
    $categoria = strtolower(trim($cliente['categoria']));

    if ($nombreComercial === '90minutos' && $categoria === 'preferencial') {
        if (!empty($camiseta['precio_oferta']) && $camiseta['precio_oferta'] > 0) {
            $precioFinal = (float) $camiseta['precio_oferta'];
        }
    }

    // 5. Agregar precio_final al resultado
    $camiseta['precio_final'] = $precioFinal;

    jsonResponse($camiseta);
}


  public function eliminarCamiseta($id) {
        $eliminado = $this->model->delete($id);
        if ($eliminado) {
            jsonResponse(['mensaje' => 'producto eliminado']);
        } else {
            jsonResponse(['error' => 'producto no encontrado'], 404);
        }
    }
    
}