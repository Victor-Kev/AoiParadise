<?php
namespace App\Models;

// El carrito vive en la sesión: $_SESSION['carrito'] = ['tipo:id' => cantidad]
// Ejemplo: ['manga:3' => 2, 'figura:5' => 1]  (2 unidades del manga 3 y 1 de la figura 5)
class Carrito
{
    const MAX_UNIDADES = 20;

    public static function obtener()
    {
        if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        return $_SESSION['carrito'];
    }

    // Total de unidades (lo que se muestra en el icono del menú)
    public static function cantidad()
    {
        return array_sum(self::obtener());
    }

    public static function vaciar()
    {
        $_SESSION['carrito'] = [];
    }

    // Añade UNA unidad. Devuelve la clave del mensaje que debe verse (carrito_ok, sin_stock, ...)
    public static function agregar($tipo, $id)
    {
        // Comprueba que el producto exista de verdad en la base de datos
        $producto = Producto::obtener($tipo, $id);
        if (!$producto) {
            return 'invalido';
        }

        // STOCK: no se puede añadir un producto agotado
        $stock = (int)$producto['stock'];
        if ($stock <= 0) {
            return 'sin_stock';
        }

        $carrito = self::obtener();
        $clave = $tipo . ':' . (int)$id;
        $actual = isset($carrito[$clave]) ? $carrito[$clave] : 0;

        if ($actual >= self::MAX_UNIDADES) {
            return 'carrito_max';
        }

        // STOCK: no se puede superar lo disponible
        if ($actual >= $stock) {
            return 'stock_max';
        }

        $_SESSION['carrito'][$clave] = $actual + 1;
        return 'carrito_ok';
    }

    // Acciones del carrito: mas, menos, quitar, vaciar. Devuelve un mensaje si algo no se pudo (o null)
    public static function cambiar($accion, $clave)
    {
        if ($accion === 'vaciar') {
            self::vaciar();
            return null;
        }

        $carrito = self::obtener();
        // Solo se modifican claves que YA están en el carrito
        if (!isset($carrito[$clave])) {
            return null;
        }

        if ($accion === 'mas' && $carrito[$clave] < self::MAX_UNIDADES) {
            // STOCK: no se puede pedir más de lo disponible
            $partes = explode(':', $clave);
            if (count($partes) === 2 && $carrito[$clave] < Producto::stockDe($partes[0], $partes[1])) {
                $_SESSION['carrito'][$clave]++;
                return null;
            }
            return 'stock_max';
        } elseif ($accion === 'menos' && $carrito[$clave] > 1) {
            $_SESSION['carrito'][$clave]--;
        } elseif ($accion === 'quitar') {
            unset($_SESSION['carrito'][$clave]);
        }
        return null;
    }

    // Lee de la BASE DE DATOS los productos del carrito (el precio nunca se toma de la sesión ni del navegador)
    // Devuelve [lista de productos, total a pagar]
    public static function detalle()
    {
        $items = [];
        $total = 0;

        foreach (self::obtener() as $clave => $cantidad) {
            $partes = explode(':', $clave);
            if (count($partes) !== 2 || !Producto::tipoValido($partes[0])) {
                continue;
            }

            $id = (int)$partes[1];
            $fila = Producto::obtener($partes[0], $id);

            if (!$fila) {
                unset($_SESSION['carrito'][$clave]);   // el producto ya no existe (lo eliminó el admin)
                continue;
            }

            $precioUnit = Producto::precioFinal($fila);
            $subtotal = $precioUnit * $cantidad;
            $total += $subtotal;
            $items[] = [
                'clave'    => $clave,
                'tipo'     => $partes[0],
                'titulo'   => $fila['titulo'],
                'precio'   => $precioUnit,
                'imagen'   => $fila['imagen'],
                'cantidad' => (int)$cantidad,
                'id'       => $id,
                'stock'    => (int)$fila['stock'],
                'subtotal' => $subtotal
            ];
        }

        return [$items, $total];
    }
}
