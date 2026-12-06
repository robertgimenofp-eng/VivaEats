
<?php
require_once("models/UsuarioDAO.php");
require_once("models/Usuario.php");

class UsuarioController
{
    public function api()
    {
        header("Content-Type: application/json; charset=utf-8");

        // Comprobar que quien accede es administrador
        if (
            !isset($_SESSION['usuario']) ||
            $_SESSION['usuario']['rol'] !== 'admin'
        ) {
            http_response_code(403);
            echo json_encode(['error' => 'Acceso no autorizado']);
            exit;
        }

        $metodo = $_SERVER['REQUEST_METHOD'];

        switch ($metodo) {
            case 'GET':
                $usuarios = UsuarioDAO::getAll();

                echo json_encode($usuarios);
                break;
            case 'POST':
                $datos = json_decode(file_get_contents("php://input"), true);

                if (
                    !isset($datos['nombre'], $datos['email'], $datos['password'], $datos['rol'])
                    || trim($datos['nombre']) === ''
                    || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)
                    || strlen($datos['password']) < 8
                    || !in_array($datos['rol'], ['usuario', 'admin'], true)
                ) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Datos del usuario no válidos']);
                    break;
                }

                // Comprobar si el correo ya existe
                if (UsuarioDAO::getByEmail(trim($datos['email'])) !== null) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Ese correo electrónico ya está registrado']);
                    break;
                }

                // Cifrar la contraseña
                $passwordHash = password_hash($datos['password'], PASSWORD_DEFAULT);

                $usuario = new Usuario(
                    trim($datos['nombre']),
                    trim($datos['email']),
                    $passwordHash,
                    $datos['telefono'] ?? null,
                    $datos['direccion'] ?? null,
                    $datos['fecha_nacimiento'] ?? null,
                    $datos['rol']
                );

                $resultado = UsuarioDAO::registrar($usuario);

                if ($resultado) {
                    http_response_code(201);
                    echo json_encode(['mensaje' => 'Usuario creado correctamente']);
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'No se pudo crear el usuario']);
                }

                break;       
            case 'PUT':
                $datos = json_decode(file_get_contents("php://input"), true);

                if (
                    !isset(
                        $datos['id'],
                        $datos['nombre'],
                        $datos['email'],
                        $datos['rol']
                    )
                    || !filter_var($datos['id'], FILTER_VALIDATE_INT)
                    || $datos['id'] <= 0
                    || trim($datos['nombre']) === ''
                    || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)
                    || !in_array($datos['rol'], ['usuario', 'admin'], true)
                ) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Datos del usuario no válidos']);
                    break;
                }

                // Comprobar que el correo no pertenece a otro usuario
                $usuarioExistente = UsuarioDAO::getByEmail(trim($datos['email']));

                if ($usuarioExistente !== null && $usuarioExistente->getId() != $datos['id']) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Ese correo ya pertenece a otro usuario']);
                    break;
                }

                $passwordHash = null;

                if (isset($datos['password']) && $datos['password'] !== '') {
                    if (strlen($datos['password']) < 8) {
                        http_response_code(400);
                        echo json_encode(['error' => 'La contraseña debe tener al menos 8 caracteres']);
                        break;
                    }

                    $passwordHash = password_hash($datos['password'], PASSWORD_DEFAULT);
                }

                $usuario = new Usuario(
                    trim($datos['nombre']),
                    trim($datos['email']),
                    $passwordHash,
                    $datos['telefono'] ?? null,
                    $datos['direccion'] ?? null,
                    $datos['fecha_nacimiento'] ?? null,
                    $datos['rol']
                );

                $resultado = UsuarioDAO::modificar($usuario, (int)$datos['id']);

                if ($resultado) {
                    echo json_encode(['mensaje' => 'Usuario actualizado correctamente']);
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'No se pudo actualizar el usuario']);
                }

                break;

            case 'DELETE':
                $datos = json_decode(file_get_contents("php://input"), true);

                if (
                    !isset($datos['id'])
                    || !filter_var($datos['id'], FILTER_VALIDATE_INT)
                    || $datos['id'] <= 0
                ) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID de usuario no válido']);
                    break;
                }

                $id = (int)$datos['id'];

                // Evitar que el administrador elimine su propia cuenta
                if ($id === (int)$_SESSION['usuario']['id']) {
                    http_response_code(400);
                    echo json_encode(['error' => 'No puedes eliminar tu propia cuenta']);
                    break;
                }

                try {
                    $resultado = UsuarioDAO::eliminar($id);

                    if ($resultado) {
                        echo json_encode(['mensaje' => 'Usuario eliminado correctamente']);
                    } else {
                        http_response_code(500);
                        echo json_encode(['error' => 'No se pudo eliminar el usuario']);
                    }
                } catch (mysqli_sql_exception $e) {
                    http_response_code(409);
                    echo json_encode([
                        'error' => 'No se puede eliminar este usuario porque tiene pedidos asociados'
                    ]);
                }

                break;

            default:
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido']);
                break;
        }

        exit;
    }
}
