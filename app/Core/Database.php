<?php
namespace App\Core;

use mysqli;
use mysqli_result;
use mysqli_stmt;

// Una sola conexión MySQL compartida por todos los modelos.
class Database
{
    private static $conexion = null;

    public static function conexion()
    {
        if (self::$conexion === null) {
            // Los errores de MySQL lanzan excepciones (mysqli_sql_exception) en cualquier versión de PHP
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $c = Config::get('base_datos');
            try {
                self::$conexion = new mysqli($c['servidor'], $c['usuario'], $c['clave'], $c['nombre']);
                self::$conexion->set_charset('utf8mb4');   // para que acentos y "ñ" se vean bien
            } catch (\mysqli_sql_exception $e) {
                http_response_code(500);
                die('Error de conexión con la base de datos. Revisa config/config.php y que hayas importado database/aoiparadise.sql');
            }
        }
        return self::$conexion;
    }

    // Consulta preparada que devuelve filas (SELECT). $tipos = "ssi", $params = [$a, $b, $c]
    public static function consultar($sql, $tipos = '', array $params = [])
    {
        $stmt = self::conexion()->prepare($sql);
        if ($tipos !== '') {
            $stmt->bind_param($tipos, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result();
    }

    // Consulta preparada que modifica datos (INSERT / UPDATE / DELETE). Devuelve el statement (affected_rows)
    public static function ejecutar($sql, $tipos = '', array $params = [])
    {
        $stmt = self::conexion()->prepare($sql);
        if ($tipos !== '') {
            $stmt->bind_param($tipos, ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    public static function ultimoId()
    {
        return (int)self::conexion()->insert_id;
    }
}
