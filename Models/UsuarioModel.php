<?php
require_once "../Models/conexioDB.php"; // Asegúrate de que este archivo define getDBConnection()

class UserModel {
    // require_once "conexioDB.php";

    // public function __construct() {
    //     $this->db = $this.$conecDB;
    // }

    // Crear un nuevo usuario
    public function createUser($data) {
        $sql = "INSERT INTO usuarios (nombre, apellido, email, password, rol, activo, fecha_creacion) 
                VALUES (:nombre, :apellido, :email, :password, :rol, :activo, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
        
        return $stmt->execute([
            ':nombre' => $data['nombre'],
            ':apellido' => $data['apellido'],
            ':email' => $data['email'],
            ':password' => $passwordHash,
            ':rol' => $data['rol'],
            ':activo' => $data['activo'] ?? 1
        ]);
    }

    // Obtener todos los usuarios
    public function getUsers($filters = []) {
        $sql = "SELECT * FROM usuarios WHERE 1=1";
        $params = [];
        
        // Filtros
        if (!empty($filters['rol'])) {
            $sql .= " AND rol = :rol";
            $params[':rol'] = $filters['rol'];
        }
        
        if (isset($filters['activo'])) {
            $sql .= " AND activo = :activo";
            $params[':activo'] = $filters['activo'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (nombre LIKE :search OR apellido LIKE :search OR email LIKE :search)";
            $params[':search'] = "%{$filters['search']}%";
        }
        
        $sql .= " ORDER BY nombre ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }

    // Obtener un usuario por ID
    public function getUserById($id) {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Actualizar usuario
    public function updateUser($id, $data) {
        $sql = "UPDATE usuarios SET 
                nombre = :nombre,
                apellido = :apellido,
                email = :email,
                rol = :rol,
                activo = :activo
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':id' => $id,
            ':nombre' => $data['nombre'],
            ':apellido' => $data['apellido'],
            ':email' => $data['email'],
            ':rol' => $data['rol'],
            ':activo' => $data['activo'] ?? 1
        ]);
    }

    // Desactivar usuario (cambiar estado)
    public function toggleUserStatus($id, $status) {
        $sql = "UPDATE usuarios SET activo = :activo WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id, ':activo' => $status]);
    }

    // Eliminar usuario
    public function deleteUser($id) {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>