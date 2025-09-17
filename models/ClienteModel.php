<?php
// Nota: La ruta de la inclusión de la base de datos podría necesitar ser ajustada
// si el archivo Database.php no está en una carpeta paralela.
// Por ejemplo, si está en 'config', debería ser require_once '../config/db.php';
require_once 'config/Database.php';

class ClienteModel {
    private $conn;
    private $table = 'clientes';

    // CONSTRUCTOR CORREGIDO: ahora recibe la conexión como parámetro
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   
    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nombre_comercial, $rut_id, $direccion, $categoria, $contacto_nombre, $contacto_correo, $porcentaje_oferta, ) {
    $stmt = $this->conn->prepare("INSERT INTO {$this->table} 
    (nombre_comercial, rut_id, direccion, categoria, contacto_nombre, contacto_correo, porcentaje_oferta) 
    VALUES (:nombre_comercial, :rut_id, :direccion, :categoria, :contacto_nombre, :contacto_correo, :porcentaje_oferta)");

    
    $stmt->bindParam(':nombre_comercial', $nombre_comercial);
    $stmt->bindParam(':rut_id', $rut_id);
    $stmt->bindParam(':direccion', $direccion);
    $stmt->bindParam(':categoria', $categoria);
    $stmt->bindParam(':contacto_nombre', $contacto_nombre);
    $stmt->bindParam(':contacto_correo', $contacto_correo);
    $stmt->bindParam(':porcentaje_oferta', $porcentaje_oferta);
    

    if ($stmt->execute()) {
        $id = $this->conn->lastInsertId();
        ;
        return $this->findById($id);
    }
    return null;
}

    public function update($id, $nombre_comercial, $rut_id, $direccion, $categoria, $contacto_nombre, $contacto_correo, $porcentaje_oferta, ) {
    $stmt = $this->conn->prepare("UPDATE {$this->table} SET 
        nombre_comercial = :nombre_comercial, 
        rut_id = :rut_id, 
        direccion = :direccion, 
        categoria = :categoria,
        contacto_nombre = :contacto_nombre,
        contacto_correo = :contacto_correo,
        porcentaje_oferta = :porcentaje_oferta
        WHERE id = :id");

    $stmt->bindParam(':nombre_comercial', $nombre_comercial);
    $stmt->bindParam(':rut_id', $rut_id);
    $stmt->bindParam(':direccion', $direccion);
    $stmt->bindParam(':categoria', $categoria);
    $stmt->bindParam(':contacto_nombre', $contacto_nombre);
    $stmt->bindParam(':contacto_correo', $contacto_correo);
    $stmt->bindParam(':porcentaje_oferta', $porcentaje_oferta);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute() && $stmt->rowCount() > 0) {
        
        return $this->findById($id);
    }
    return null;
}


    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute() && $stmt->rowCount() > 0;
    
}

// Función para vincular las tallas a la camiseta
private function sincronizarTallas($camisetaId, $tallasArray) {
    // Elimina las tallas existentes para evitar duplicados
    $stmt = $this->conn->prepare("DELETE FROM camiseta_talla WHERE camiseta_id = ?");
    $stmt->execute([$camisetaId]);

    // Busca los IDs de las tallas y las inserta en la tabla pivote
    foreach ($tallasArray as $nombreTalla) {
        $stmt = $this->conn->prepare("SELECT id FROM tallas WHERE nombre = ?");
        $stmt->execute([$nombreTalla]);
        $tallaId = $stmt->fetchColumn();

        if ($tallaId) {
            $stmt = $this->conn->prepare("INSERT INTO camiseta_talla (camiseta_id, talla_id) VALUES (?, ?)");
            $stmt->execute([$camisetaId, $tallaId]);
        }
    }
}


}