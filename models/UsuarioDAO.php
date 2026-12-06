<?php
include_once("config/dataBase.php");
require_once('models/Usuario.php');

class UsuarioDAO{
    
    public static function registrar($usuario){
        $con = DataBase::connect();

        $stmt = $con->prepare("
            INSERT INTO usuarios
            (nombre, email, password, telefono, direccion, fecha_nacimiento, rol)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $nombre = $usuario->getNombre();
        $email = $usuario->getEmail();
        $password = $usuario->getPassword();
        $telefono = $usuario->getTelefono();
        $direccion = $usuario->getDireccion();
        $fechaNacimiento = $usuario->getFechaNacimiento();
        $rol = $usuario->getRol();

        $stmt->bind_param(
            "sssssss",
            $nombre,
            $email,
            $password,
            $telefono,
            $direccion,
            $fechaNacimiento,
            $rol
        );

        $resultado = $stmt->execute();

        $stmt->close();
        $con->close();

        return $resultado;
    }

    public static function getByEmail($email)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("SELECT * FROM usuarios WHERE email = ?");

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        $usuario = $result->fetch_object("Usuario");

        $stmt->close();
        $con->close();

        return $usuario;
    }


    public static function getAll()
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("
            SELECT id, nombre, email, telefono, direccion, fecha_nacimiento, rol
            FROM usuarios
        ");

        $stmt->execute();
        $result = $stmt->get_result();

        $usuarios = [];

        while ($usuario = $result->fetch_assoc()) {
            $usuarios[] = $usuario;
        }

        $stmt->close();
        $con->close();

        return $usuarios;
    }

    public static function getById($id)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);

        $stmt->execute();
        $result = $stmt->get_result();

        $usuario = $result->fetch_object("Usuario");

        $stmt->close();
        $con->close();

        return $usuario;
    }

    public static function modificar($usuario, $id)
    {
        $con = DataBase::connect();

        if ($usuario->getPassword() !== null) {
            $stmt = $con->prepare("
                UPDATE usuarios
                SET nombre = ?, email = ?, password = ?, telefono = ?,
                    direccion = ?, fecha_nacimiento = ?, rol = ?
                WHERE id = ?
            ");

            $password = $usuario->getPassword();

            $stmt->bind_param(
                "sssssssi",
                $nombre, $email, $password, $telefono,
                $direccion, $fechaNacimiento, $rol, $id
            );
        } else {
            $stmt = $con->prepare("
                UPDATE usuarios
                SET nombre = ?, email = ?, telefono = ?,
                    direccion = ?, fecha_nacimiento = ?, rol = ?
                WHERE id = ?
            ");

            $stmt->bind_param(
                "ssssssi",
                $nombre, $email, $telefono,
                $direccion, $fechaNacimiento, $rol, $id
            );
        }

        $nombre = $usuario->getNombre();
        $email = $usuario->getEmail();
        $telefono = $usuario->getTelefono();
        $direccion = $usuario->getDireccion();
        $fechaNacimiento = $usuario->getFechaNacimiento();
        $rol = $usuario->getRol();

        $stmt->bind_param(
            "ssssssi",
            $nombre,
            $email,
            $telefono,
            $direccion,
            $fechaNacimiento,
            $rol,
            $id
        );

        $resultado = $stmt->execute();

        $stmt->close();
        $con->close();

        return $resultado;
    }

    public static function eliminar($id)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);

        $resultado = $stmt->execute();

        $stmt->close();
        $con->close();

        return $resultado;
    }

}