<?php
namespace App\Models;

use App\Core\Database;

class Usuario
{
    // Usuario completo (con el hash de su contraseña) por su nombre, o null
    public static function porNombre($nombre)
    {
        $fila = Database::consultar("SELECT * FROM usuarios WHERE nombre_usuario = ?", 's', [$nombre])->fetch_assoc();
        return $fila ? $fila : null;
    }

    // S - SEARCH / R - READ: lista de usuarios. OJO: nunca se lee ni se muestra la columna contrasena
    public static function listar($busqueda = '')
    {
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            return Database::consultar(
                "SELECT id, nombre_usuario, nivel FROM usuarios WHERE nombre_usuario LIKE ? ORDER BY id",
                's',
                [$like]
            )->fetch_all(MYSQLI_ASSOC);
        }
        return Database::consultar("SELECT id, nombre_usuario, nivel FROM usuarios ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }

    // Nivel (rol) actual de un usuario, o null si no existe
    public static function nivelDe($id)
    {
        $fila = Database::consultar("SELECT nivel FROM usuarios WHERE id = ?", 'i', [(int)$id])->fetch_assoc();
        return $fila ? (int)$fila['nivel'] : null;
    }

    // ¿Ya hay otro usuario con ese nombre? (se ignora el propio registro al editar)
    public static function nombreEnUso($nombre, $idExcluido = 0)
    {
        $fila = Database::consultar("SELECT id FROM usuarios WHERE nombre_usuario = ? AND id <> ?", 'si', [$nombre, (int)$idExcluido])->fetch_assoc();
        return (bool)$fila;
    }

    // ==================== C - CREATE (SCRUD) ====================
    // Devuelve el id del usuario nuevo, o false si no se pudo (por ejemplo, el nombre ya existe: columna UNIQUE)
    public static function crear($nombre, $hash, $nivel)
    {
        try {
            Database::ejecutar("INSERT INTO usuarios (nombre_usuario, contrasena, nivel) VALUES (?, ?, ?)", 'ssi', [$nombre, $hash, (int)$nivel]);
            return Database::ultimoId();
        } catch (\mysqli_sql_exception $e) {
            return false;
        }
    }

    // ==================== U - UPDATE (SCRUD) ====================
    // $hash = null conserva la contraseña actual
    public static function actualizar($id, $nombre, $nivel, $hash = null)
    {
        if ($hash !== null) {
            Database::ejecutar("UPDATE usuarios SET nombre_usuario = ?, contrasena = ?, nivel = ? WHERE id = ?", 'ssii', [$nombre, $hash, (int)$nivel, (int)$id]);
        } else {
            Database::ejecutar("UPDATE usuarios SET nombre_usuario = ?, nivel = ? WHERE id = ?", 'sii', [$nombre, (int)$nivel, (int)$id]);
        }
    }

    // Guarda de nuevo la contraseña (migración de MD5 a bcrypt)
    public static function cambiarHash($id, $hash)
    {
        Database::ejecutar("UPDATE usuarios SET contrasena = ? WHERE id = ?", 'si', [$hash, (int)$id]);
    }

    // ==================== D - DELETE (SCRUD) ====================
    public static function eliminar($id)
    {
        Database::ejecutar("DELETE FROM usuarios WHERE id = ?", 'i', [(int)$id]);
    }
}
