<?php
namespace App\Core;

// Lee config/config.php (o config/config.example.php si el primero no existe).
// Uso: Config::get('contacto.correo')
class Config
{
    private static $datos = null;

    public static function get($clave, $porDefecto = null)
    {
        if (self::$datos === null) {
            $archivo = RAIZ . '/config/config.php';
            if (!is_file($archivo)) {
                $archivo = RAIZ . '/config/config.example.php';
            }
            self::$datos = require $archivo;
        }

        $valor = self::$datos;
        foreach (explode('.', $clave) as $parte) {
            if (!is_array($valor) || !array_key_exists($parte, $valor)) {
                return $porDefecto;
            }
            $valor = $valor[$parte];
        }
        return $valor;
    }
}
