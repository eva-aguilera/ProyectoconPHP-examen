<?php

// Nota: La ruta de include aquí depende de la ubicación de tus archivos.
// Si el controlador está en 'controllers', esta ruta es la correcta para llegar a 'models'
include_once 'models/ClienteModel.php';
include_once 'views/jsonResponse.php';

class ClienteController {
    private $model;

    // EL CONSTRUCTOR CORREGIDO: ahora recibe la conexión a la base de datos
    public function __construct() {
        $this->model = new ClienteModel();
    }
    public function obtenerCliente() {
        $data = $this->model->getAll();
        jsonResponse($data);
    }
    // // Método para manejar la creación de una oferta (POST)
public function crearCliente() {
    $input = json_decode(file_get_contents('php://input'), true);

    // 1. Valida que los campos requeridos del cliente estén presentes en el JSON
    if (!isset($input['nombre_comercial']) || !isset($input['rut_id']) || !isset($input['direccion']) || !isset($input['categoria']) || !isset($input['contacto_nombre']) || !isset($input['contacto_correo']) || !isset($input['porcentaje_oferta'])) {
        jsonResponse(['error' => 'Faltan campos requeridos para crear un nuevo cliente.'], 400); 
        return;
    }

    // 2. Llama al método 'create' del modelo con los datos de entrada
    $nuevo = $this->model->create(
        $input['nombre_comercial'], 
        $input['rut_id'],
        $input['direccion'],
        $input['categoria'],
        $input['contacto_nombre'], 
        $input['contacto_correo'],
        $input['porcentaje_oferta']
    );

    // 3. Responde al cliente según el resultado de la creación
    if ($nuevo) {
        jsonResponse(['mensaje' => 'Cliente creado exitosamente', 'Cliente' => $nuevo], 201);
    } else {
        jsonResponse(['error' => 'Error al crear el cliente'], 500);
    }
}
     
    
    public function verCliente($id) {
        $cliente = $this->model->findById($id);
        if ($cliente) {
            jsonResponse($cliente);
        } else {
            jsonResponse(['error' => 'Cliente no encontrado'], 404);
        }
    }

 public function actualizarCliente($id) {
    // 1. Lee los datos JSON de la solicitud
    $input = json_decode(file_get_contents('php://input'), true);

    // 2. Valida que los campos requeridos estén presentes en el JSON
    if (!isset($input['nombre_comercial']) || !isset($input['rut_id']) || !isset($input['direccion']) || !isset($input['categoria']) || !isset($input['contacto_nombre']) || !isset($input['contacto_correo']) || !isset($input['porcentaje_oferta'])) {
        jsonResponse(['error' => 'Faltan campos requeridos para actualizar el cliente.'], 400); 
        return;
    }

    // 3. Llama al método 'update' del modelo con el ID y los datos de entrada
    $actualizado = $this->model->update(
        $id,
        $input['nombre_comercial'], 
        $input['rut_id'],
        $input['direccion'],
        $input['categoria'],
        $input['contacto_nombre'], 
        $input['contacto_correo'],
        $input['porcentaje_oferta']
    );

    // 4. Responde al cliente según el resultado de la actualización
    if ($actualizado) {
        jsonResponse(['mensaje' => 'Cliente actualizado exitosamente', 'Cliente' => $actualizado]);
    } else {
        jsonResponse(['error' => 'Cliente no encontrado o sin cambios'], 404);
    }
}

    public function eliminarCliente($id) {
        $eliminado = $this->model->delete($id);
        if ($eliminado) {
            jsonResponse(['mensaje' => 'Cliente eliminado']);
        } else {
            jsonResponse(['error' => 'Cliente no encontrado'], 404);
        }
    }

}