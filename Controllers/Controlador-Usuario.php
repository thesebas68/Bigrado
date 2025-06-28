<?php
require_once "../Models/UsuarioModel.php"; // Asegúrate de que este archivo define getDBConnection()

class UserController {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    // Listar todos los usuarios
    public function index() {
        $filters = [
            'rol' => $_GET['rol'] ?? null,
            'activo' => isset($_GET['estado']) ? ($_GET['estado'] === 'activos' ? 1 : 0) : null,
            'search' => $_GET['search'] ?? null
        ];
        
        $users = $this->model->getUsers($filters);
        return $users;
    }

    // Mostrar formulario de creación
    public function create() {
        // Esta función normalmente cargaría una vista
        // En nuestro caso, el formulario está en el modal del frontend
    }

    // Guardar nuevo usuario
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'apellido' => $_POST['apellido'],
                'email' => $_POST['email'],
                'password' => $_POST['password'],
                'rol' => $_POST['rol'],
                'activo' => isset($_POST['activo']) ? 1 : 0
            ];
            
            if ($this->model->createUser($data)) {
                http_response_code(201);
                echo json_encode(['success' => true, 'message' => 'Usuario creado con éxito']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Error al crear usuario']);
            }
        }
    }

    // Mostrar usuario específico
    public function show($id) {
        $user = $this->model->getUserById($id);
        if ($user) {
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Usuario no encontrado']);
        }
    }

    // Mostrar formulario de edición
    public function edit($id) {
        $user = $this->model->getUserById($id);
        if ($user) {
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Usuario no encontrado']);
        }
    }

    // Actualizar usuario
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'apellido' => $_POST['apellido'],
                'email' => $_POST['email'],
                'rol' => $_POST['rol'],
                'activo' => isset($_POST['activo']) ? 1 : 0
            ];
            
            if ($this->model->updateUser($id, $data)) {
                echo json_encode(['success' => true, 'message' => 'Usuario actualizado con éxito']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Error al actualizar usuario']);
            }
        }
    }

    // Desactivar usuario
    public function deactivate($id) {
        if ($this->model->toggleUserStatus($id, 0)) {
            echo json_encode(['success' => true, 'message' => 'Usuario desactivado con éxito']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error al desactivar usuario']);
        }
    }

    // Activar usuario
    public function activate($id) {
        if ($this->model->toggleUserStatus($id, 1)) {
            echo json_encode(['success' => true, 'message' => 'Usuario activado con éxito']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error al activar usuario']);
        }
    }

    // Eliminar usuario
    public function destroy($id) {
        if ($this->model->deleteUser($id)) {
            echo json_encode(['success' => true, 'message' => 'Usuario eliminado con éxito']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error al eliminar usuario']);
        }
    }
}
?>