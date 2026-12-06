<?php

require_once("models/Usuario.php");
require_once("models/UsuarioDAO.php");


class authController
{
    public function register()
    {
        $view = "views/auth/register.php";
        include_once "views/main.php";
    }

    public function processRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Recogemos los datos del formulario
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = $_POST['direccion'] ?? '';
            $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';

            // Comprobamos que los campos no estén vacíos
            if (empty($nombre) || empty($email) || empty($password) || empty($telefono) || empty($direccion) || empty($fecha_nacimiento)) {
                echo "Todos los campos son obligatorios";
                return;
            }

            // Comprobamos que el correo tenga un formato válido
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "El correo electrónico no es válido";
                return;
            }

            // Comprobamos si el correo ya está registrado
            $usuarioExistente = UsuarioDAO::getByEmail($email);

            if ($usuarioExistente !== null) {
                echo "Este correo electrónico ya está registrado";
                return;
            }

            // Comprobamos la longitud de la contraseña
            if (strlen($password) < 8) {
                echo "La contraseña debe tener al menos 8 caracteres";
                return;
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            
            $usuario = new Usuario(
                $nombre,
                $email,
                $passwordHash,
                $telefono,
                $direccion,
                $fecha_nacimiento,
                'usuario'
            );

            // Guardamos el usuario en la base de datos
            $resultado = UsuarioDAO::registrar($usuario);

            if ($resultado) {
                header("Location: ?controller=auth&action=login&registro=ok");
                exit;
            } else {
                echo "Ha ocurrido un error al registrar el usuario";
            }
        }
    }

    public function login()
    {
        $view = "views/auth/login.php";
        include_once "views/main.php";
    }


    public function logout()
    {
        // Eliminamos los datos del usuario de la sesión.
        unset($_SESSION['usuario']);

        // Vaciamos el carrito para que no pase a otra cuenta.
        unset($_SESSION['carrito']);

        // Eliminamos la redirección pendiente.
        unset($_SESSION['redirect_after_login']);

        // Volvemos a la página principal.
        header("Location: ?controller=" . default_controller);
        exit;
    }


    public function processLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Recogemos los datos
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Comprobamos que no estén vacíos
            if (empty($email) || empty($password)) {
                echo "Debes introducir el correo y la contraseña";
                return;
            }

            // Comprobamos que el correo sea válido
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "El correo electrónico no es válido";
                return;
            }
            
            // Buscamos el usuario por su correo electrónico
            $usuario = UsuarioDAO::getByEmail($email);

            // Comprobamos si existe y si la contraseña es correcta
            if ($usuario === null || !password_verify($password, $usuario->getPassword())) {
                echo "El correo electrónico o la contraseña son incorrectos";
                return;
            }
            // Comprobamos si ya había otro usuario iniciado.
            if (
                isset($_SESSION['usuario']) &&
                $_SESSION['usuario']['id'] != $usuario->getId()
            ) {
                // Si cambia de usuario, vaciamos el carrito.
                unset($_SESSION['carrito']);
            }

            // Regeneramos el ID de sesión.
            session_regenerate_id(true);

            // Guardamos los datos del nuevo usuario.
            $_SESSION['usuario'] = [
                'id' => $usuario->getId(),
                'nombre' => $usuario->getNombre(),
                'email' => $usuario->getEmail(),
                'rol' => $usuario->getRol()
            ];
            // Redirigimos al usuario a la página que intentaba acceder antes de iniciar sesión, si existe, para que vuelva a finalizar compra.
            if (isset($_SESSION['redirect_after_login'])) {
                $destino = $_SESSION['redirect_after_login'];

                unset($_SESSION['redirect_after_login']);

                header("Location:" . $destino);
                exit;
            }
            // Volvemos a la página principal
            header("Location: ?controller=" . default_controller);
            exit;
        }
    }
}