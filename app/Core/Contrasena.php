<?php
namespace App\Core;

// Manejo de contraseñas: bcrypt para las nuevas + compatibilidad con las antiguas guardadas en MD5.
//
// MD5 es débil (es muy rápido de calcular y no lleva "sal"), por eso las contraseñas NUEVAS se guardan
// con bcrypt (password_hash). Las cuentas viejas en MD5 siguen entrando y, en su primer inicio de sesión
// correcto, se convierten solas a bcrypt (migración automática).
class Contrasena
{
    // Contraseña nueva -> hash bcrypt (con sal incluida)
    public static function hash($plano)
    {
        return password_hash($plano, PASSWORD_BCRYPT);
    }

    // Un MD5 guardado son exactamente 32 caracteres hexadecimales
    private static function esMd5($guardado)
    {
        return strlen($guardado) === 32 && ctype_xdigit($guardado);
    }

    // Compara lo escrito contra lo guardado. Devuelve true/false.
    // $migrar queda en true si la contraseña es correcta pero hay que volver a guardarla como bcrypt.
    public static function verificar($plano, $guardado, &$migrar)
    {
        $migrar = false;
        $guardado = (string)$guardado;

        if (self::esMd5($guardado)) {
            if (hash_equals(strtolower($guardado), md5($plano))) {
                $migrar = true;
                return true;
            }
            return false;
        }

        if (password_verify($plano, $guardado)) {
            $migrar = password_needs_rehash($guardado, PASSWORD_BCRYPT);
            return true;
        }
        return false;
    }
}
