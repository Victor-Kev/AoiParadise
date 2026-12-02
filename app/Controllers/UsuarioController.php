<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Contrasena;
use App\Core\Controller;
use App\Models\Usuario;

// Administración de usuarios (SCRUD) - SOLO administrador
class UsuarioController extends Controller
{
    // ==================== S - SEARCH / R - READ (SCRUD) ====================
    public function index()
    {
        $this->requerirAdmin();

        $busqueda = $this->get('buscar');
        $usuarios = Usuario::listar($busqueda);

        $this->render('usuarios/index', [
            'paginaActual' => 'usuarios',
            'hero'         => [
                'etiqueta' => 'Administración',
                'titulo'   => 'Usuarios',
                'texto'    => 'Gestiona las cuentas de la tienda: crea, edita y elimina usuarios.'
            ],
            'busqueda'     => $busqueda,
            'usuarios'     => $usuarios,
            'total'        => count($usuarios),
            'miId'         => Auth::id()
        ]);
    }

    // ==================== C - CREATE / U - UPDATE (SCRUD) ====================
    public function guardar()
    {
        $this->requerirAdmin();
        $this->soloPost('usuarios');

        $id = (int)$this->post('id');
        $nombre = $this->post('nombre_usuario');
        $contrasena = isset($_POST['contrasena']) ? (string)$_POST['contrasena'] : '';
        $nivel = ((int)$this->post('nivel') >= Auth::NIVEL_ADMIN) ? Auth::NIVEL_ADMIN : Auth::NIVEL_CLIENTE;

        // Validaciones: usuario obligatorio; contraseña obligatoria al crear; si se escribe, mínimo 6 caracteres
        if ($nombre === '' || strlen($nombre) > 50
            || ($id === 0 && strlen($contrasena) < 6)
            || ($contrasena !== '' && strlen($contrasena) < 6)) {
            $this->redirigirConMensaje('usuarios', 'usuario_invalido');
        }

        // El nombre de usuario no puede repetirse (se ignora el propio registro al editar)
        if (Usuario::nombreEnUso($nombre, $id)) {
            $this->redirigirConMensaje('usuarios', 'usuario_duplicado');
        }

        if ($id > 0) {
            // Tu propio rol no se puede cambiar: se conserva el que ya tienes en la base de datos
            if ($id === Auth::id()) {
                $actual = Usuario::nivelDe($id);
                if ($actual !== null) {
                    $nivel = $actual;
                }
            }

            $hash = ($contrasena !== '') ? Contrasena::hash($contrasena) : null;
            Usuario::actualizar($id, $nombre, $nivel, $hash);

            // Si editaste tu propia cuenta, actualiza el nombre que se ve en el menú
            if ($id === Auth::id()) {
                Auth::actualizarNombre($nombre);
            }
        } else {
            Usuario::crear($nombre, Contrasena::hash($contrasena), $nivel);
        }

        $this->redirigirConMensaje('usuarios', 'usuario_ok');
    }

    // ==================== D - DELETE (SCRUD) ====================
    public function eliminar()
    {
        $this->requerirAdmin();
        $this->soloPost('usuarios');

        $id = (int)$this->post('id');

        // Protección: el administrador no puede eliminar su propia cuenta (se quedaría sin acceso)
        if ($id === Auth::id()) {
            $this->redirigirConMensaje('usuarios', 'no_autoeliminar');
        }

        Usuario::eliminar($id);
        $this->redirigirConMensaje('usuarios', 'usuario_eliminado');
    }
}
