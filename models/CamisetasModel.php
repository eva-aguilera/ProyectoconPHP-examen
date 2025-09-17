<?php
require_once 'config/Database.php';

class CamisetasModel {
    private $conn;
    private $table = 'camisetas';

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
    
    // Función para gestionar la relación de tallas (debes agregarla)
    private function sincronizarTallas($camisetaId, $tallasArray) {
        // Elimina las tallas existentes para la camiseta para evitar duplicados
        $stmt = $this->conn->prepare("DELETE FROM camiseta_talla WHERE camiseta_id = ?");
        $stmt->execute([$camisetaId]);

        // Obtén los IDs de las tallas por sus nombres
        foreach ($tallasArray as $nombreTalla) {
            $stmt = $this->conn->prepare("SELECT id FROM tallas WHERE nombre = ?");
            $stmt->execute([$nombreTalla]);
            $tallaId = $stmt->fetchColumn();

            if ($tallaId) {
                // Inserta la relación en la tabla pivote
                $stmt = $this->conn->prepare("INSERT INTO camiseta_talla (camiseta_id, talla_id) VALUES (?, ?)");
                $stmt->execute([$camisetaId, $tallaId]);
            }
        }
    }
    
    public function create($titulo, $club, $pais, $tipo, $color, $precio, $detalles, $codigo_producto, $precio_oferta = null, $tallasArray = []) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} 
            (titulo, club, pais, tipo, color, precio, detalles, codigo_producto, precio_oferta) 
            VALUES (:titulo, :club, :pais, :tipo, :color, :precio, :detalles, :codigo_producto, :precio_oferta)");

        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':club', $club);
        $stmt->bindParam(':pais', $pais);
        $stmt->bindParam(':tipo', $tipo);
        $stmt->bindParam(':color', $color);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':detalles', $detalles);
        $stmt->bindParam(':codigo_producto', $codigo_producto);
        $stmt->bindParam(':precio_oferta', $precio_oferta);

        if ($stmt->execute()) {
            $id = $this->conn->lastInsertId();
            $this->sincronizarTallas($id, $tallasArray);
            return $this->findById($id);
        }
        return null;
    }
    
    public function update($id, $titulo, $club, $pais, $tipo, $color, $precio, $detalles, $codigo_producto, $precio_oferta = null, $tallasArray = []) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET 
            titulo = :titulo, 
            club = :club, 
            pais = :pais, 
            tipo = :tipo, 
            color = :color,
            precio = :precio, 
            detalles = :detalles,
            codigo_producto = :codigo_producto,
            precio_oferta = :precio_oferta
            WHERE id = :id");

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':club', $club);
        $stmt->bindParam(':pais', $pais);
        $stmt->bindParam(':tipo', $tipo);
        $stmt->bindParam(':color', $color);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':detalles', $detalles);
        $stmt->bindParam(':codigo_producto', $codigo_producto);
        $stmt->bindParam(':precio_oferta', $precio_oferta);


        if ($stmt->execute() && $stmt->rowCount() > 0) {
            $this->sincronizarTallas($id, $tallasArray);
            return $this->findById($id);
        }
        return null;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute() && $stmt->rowCount() > 0;
    }
}