<?php
namespace App\Core;

// Sube una imagen desde el computador (input type="file") a una carpeta de public/.
class Subida
{
    // Devuelve:  la ruta guardada (ej: "mangas/manga_20261021_a1b2c3.jpg")  si todo salió bien
    //            null   si el usuario no eligió ningún archivo
    //            false  si el archivo no es válido
    public static function imagen($campo, $carpeta, $prefijo)
    {
        if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $f = $_FILES[$campo];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Máximo 3 MB
        if ($f['size'] > 3 * 1024 * 1024) {
            return false;
        }

        // getimagesize comprueba que el archivo REALMENTE sea una imagen
        // (no nos fiamos de la extensión que trae el nombre del archivo)
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $info = @getimagesize($f['tmp_name']);
        if ($info === false || !isset($permitidos[$info['mime']])) {
            return false;
        }

        // Nombre nuevo y único (evita que dos imágenes se llamen igual)
        $nombre = $prefijo . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(3)) . '.' . $permitidos[$info['mime']];

        $dir = PUBLIC_PATH . '/' . $carpeta;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $nombre)) {
            return false;
        }

        return $carpeta . '/' . $nombre;
    }
}
