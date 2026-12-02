<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Contrasena;
use App\Core\Controller;
use App\Models\Usuario;

// Inicio de sesión, cierre de sesión y registro de clientes
class AuthController extends Controller
{
    public function formularioLogin()
    {
        $volver = Auth::destinoSeguro($this->get('volver'));

        if (Auth::logueado()) {
            $this->redirigir($volver);
        }

        $this->render('auth/login', [
            'paginaActual' => 'login',
            'volver'       => $volver,
            'error'        => isset($_GET['error']),
            'avisoCompra'  => ($this->get('msg') === 'login_compra')
        ]);
    }

    public function procesarLogin()
    {
        $this->soloPost('login');

        $volver = Auth::destinoSeguro($this->post('volver'));
        $nombreUsuario = $this->post('nombre_usuario');
        $contrasena = isset($_POST['contrasena']) ? (string)$_POST['contrasena'] : '';

        $usuario = Usuario::porNombre($nombreUsuario);

        // Acepta bcrypt (password_verify) y también el MD5 antiguo. Nunca se guarda texto plano.
        $migrar = false;
        if ($usuario && Contrasena::verificar($contrasena, $usuario['contrasena'], $migrar)) {
            // Migración automática: si seguía en MD5 (o con un bcrypt viejo), se guarda de nuevo como bcrypt
            if ($migrar) {
                Usuario::cambiarHash($usuario['id'], Contrasena::hash($contrasena));
            }
            Auth::entrar($usuario['id'], $usuario['nombre_usuario'], $usuario['nivel']);
            $this->redirigir($volver);
        }

        $this->redirigir('login', ['error' => 1, 'volver' => $volver]);
    }

    public function logout()
    {
        Auth::salir();
        $this->redirigir('inicio');
    }

    public function formularioRegistro()
    {
        $this->render('auth/registro', [
            'paginaActual' => 'login',
            'volver'       => Auth::destinoSeguro($this->get('volver')),
            'error'        => isset($_GET['error'])
        ]);
    }

    public function registrar()
    {
        $this->soloPost('registro');

        $volver = Auth::destinoSeguro($this->post('volver'));
        $nombreUsuario = $this->post('nombre_usuario');
        $contrasena = isset($_POST['contrasena']) ? (string)$_POST['contrasena'] : '';

        if ($nombreUsuario === '' || strlen($nombreUsuario) > 50 || strlen($contrasena) < 6) {
            $this->redirigir('registro', ['error' => 1, 'volver' => $volver]);
        }

        // ==================== C - CREATE (SCRUD) ====================
        // El nivel siempre es el de cliente: nadie se auto-registra como administrador
        $id = Usuario::crear($nombreUsuario, Contrasena::hash($contrasena), Auth::NIVEL_CLIENTE);

        if ($id) {
            // Entra directo con su cuenta nueva (así puede seguir con su compra)
            Auth::entrar($id, $nombreUsuario, Auth::NIVEL_CLIENTE);
            $this->redirigir($volver, ['msg' => 'registrado']);
        }

        // Falla si el nombre de usuario ya existe (columna UNIQUE)
        $this->redirigir('registro', ['error' => 1, 'volver' => $volver]);
    }
}
