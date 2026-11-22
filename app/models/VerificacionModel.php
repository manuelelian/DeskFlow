<?php

namespace app\models;

use \Model;
use \DataBase;

class VerificacionModel extends Model
{
    /**
     * Guarda un registro pendiente con contraseña hasheada y token SHA-256
     */
    public function guardarRegistroPendiente($datos)
    {
        $sql = "INSERT INTO verificacion_registros (nombre, apellido, email, password, token, fecha_expiracion)
                VALUES (:nombre, :apellido, :email, :password, :token, :fecha_expiracion)";

        $params = [
            ':nombre'           => $datos['nombre'],
            ':apellido'         => $datos['apellido'],
            ':email'            => $datos['email'],
            ':password'         => $datos['password'],
            ':token'            => $datos['token'],
            ':fecha_expiracion' => $datos['fecha_expiracion']
        ];

        return DataBase::execute($sql, $params);
    }

    /**
     * Busca un registro pendiente válido (email + token hasheado + no expirado)
     */
    public function obtenerPorEmailYToken($email, $tokenHash)
    {
        $sql = "SELECT * FROM verificacion_registros
                WHERE email = :email AND token = :token AND fecha_expiracion > NOW()
                LIMIT 1";

        $params = [
            ':email' => $email,
            ':token' => $tokenHash
        ];

        return DataBase::getRecord($sql, $params);
    }

    /**
     * Obtiene el registro pendiente más reciente de un email (para reenviar código)
     */
    public function obtenerPorEmail($email)
    {
        $sql = "SELECT * FROM verificacion_registros
                WHERE email = :email
                ORDER BY id DESC
                LIMIT 1";

        return DataBase::getRecord($sql, [':email' => $email]);
    }

    /**
     * Actualiza el token y renueva la expiración al reenviar el código
     */
    public function actualizarToken($email, $tokenHash, $fecha_expiracion)
    {
        $sql = "UPDATE verificacion_registros
                SET token = :token, fecha_expiracion = :fecha_expiracion
                WHERE email = :email";

        $params = [
            ':token'            => $tokenHash,
            ':fecha_expiracion' => $fecha_expiracion,
            ':email'            => $email
        ];

        return DataBase::execute($sql, $params);
    }

    /**
     * Elimina registros pendientes de un email (al confirmar la cuenta o reemplazar intento previo)
     */
    public function eliminarPorEmail($email)
    {
        $sql = "DELETE FROM verificacion_registros WHERE email = :email";
        return DataBase::execute($sql, [':email' => $email]);
    }

    /**
     * Limpieza automática de registros pendientes vencidos
     */
    public function eliminarExpirados()
    {
        $sql = "DELETE FROM verificacion_registros WHERE fecha_expiracion <= NOW()";
        return DataBase::execute($sql);
    }
}