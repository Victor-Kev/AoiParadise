<?php
namespace App\Models;

use App\Core\Database;

// Reservas de juegos que dejan los visitantes en la página de Novedades.
class Reserva
{
    // R - READ: solo el administrador las ve
    public static function todas()
    {
        return Database::consultar("SELECT * FROM reservas ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
    }

    // ==================== C - CREATE (SCRUD) ====================
    public static function crear($nombre, $correo, $telefono, $mensaje)
    {
        Database::ejecutar(
            "INSERT INTO reservas (nombre, correo, telefono, mensaje) VALUES (?, ?, ?, ?)",
            'ssss',
            [$nombre, $correo, $telefono, $mensaje]
        );
    }

    // ==================== D - DELETE (SCRUD) ====================
    public static function eliminar($id)
    {
        Database::ejecutar("DELETE FROM reservas WHERE id = ?", 'i', [(int)$id]);
    }
}
