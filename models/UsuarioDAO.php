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
}