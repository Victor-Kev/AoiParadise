<?php
namespace App\Core;

// Sesión del usuario: quién está conectado y qué puede hacer.
class Auth
{
    // Nivel 8 o más = administrador, menos de 8 = cliente
    const NIVEL_ADMIN = 8;
    const NIVEL_CLIENTE = 6;

    // Rutas a las que se puede volver después de iniciar sesión (lista blanca: nunca una dirección escrita por el usuario)
    const DESTINOS_SEGUROS = ['inicio', 'mangas', 'figuras', 'productos', 'novedades', 'carrito', 'mis-pedidos'];

    public static function iniciarSesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function logueado()
    {
        return isset($_SESSION['usuario_id']);
    }

    public static function esAdmin()
    {
        return self::logueado() && (int)$_SESSION['nivel'] >= self::NIVEL_ADMIN;
    }

    public static function id()
    {
        return self::logueado() ? (int)$_SESSION['usuario_id'] : 0;
    }

    public static function nombre()
    {
        return isset($_SESSION['nombre_usuario']) ? (string)$_SESSION['nombre_usuario'] : '';
    }

    // Guarda al usuario en la sesión (regenera el id de sesión para evitar fijación de sesión)
    public static function entrar($id, $nombre, $nivel)
    {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int)$id;
        $_SESSION['nombre_usuario'] = $nombre;
        $_SESSION['nivel'] = (int)$nivel;
    }

    public static function actualizarNombre($nombre)
    {
        $_SESSION['nombre_usuario'] = $nombre;
    }

    public static function salir()
    {
        session_unset();
        session_destroy();
    }

    // Ruta a la que volver tras iniciar sesión o registrarse
    public static function destinoSeguro($destino, $porDefecto = 'inicio')
    {
        return in_array((string)$destino, self::DESTINOS_SEGUROS, true) ? $destino : $porDefecto;
    }
}
