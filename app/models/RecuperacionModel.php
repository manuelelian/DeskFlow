<?php

namespace app\models;

use \Model;
use \DataBase;

class RecuperacionModel extends Model
{
    /**
     * Guarda un token de recuperación (ya hasheado) para un usuario
     */
    public function guardarToken($id_usuario, $tokenHash, $fecha_expiracion)
    {
        $sql = "INSERT INTO recuperacion_passwords (id_usuario, token, fecha_expiracion) 
                VALUES (:id_usuario, :token, :fecha_expiracion)";
        
        $params = [
            ':id_usuario'       => $id_usuario,
            ':token'            => $tokenHash,
            ':fecha_expiracion' => $fecha_expiracion
        ];

        return DataBase::execute($sql, $params);
    }

    /**
     * Verifica si un token hasheado es válido y no ha expirado
     */
    public function obtenerPorToken($tokenHash)
    {
        $sql = "SELECT * FROM recuperacion_passwords 
                WHERE token = :token AND fecha_expiracion > NOW()";
        
        $params = [
            ':token' => $tokenHash
        ];

        return DataBase::getRecord($sql, $params);
    }

    /**
     * Elimina los tokens asociados a un usuario específico
     */
    public function eliminarTokensPorUsuario($id_usuario)
    {
        $sql = "DELETE FROM recuperacion_passwords WHERE id_usuario = :id_usuario";
        
        $params = [
            ':id_usuario' => $id_usuario
        ];

        return DataBase::execute($sql, $params);
    }

    /**
     * Elimina físicamente todos los tokens cuya fecha de expiración ya venció
     */
    public function eliminarTokensExpirados()
    {
        $sql = "DELETE FROM recuperacion_passwords WHERE fecha_expiracion <= NOW()";
        return DataBase::execute($sql);
    }
}