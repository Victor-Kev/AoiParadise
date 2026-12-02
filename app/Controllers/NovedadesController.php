<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Controller;
use App\Models\Reserva;

// Novedades: consolas próximas + formulario de reserva guardado en MySQL
class NovedadesController extends Controller
{
    public function index()
    {
        $consolas = [
            ['imagenes/consola_ps2.jpg', 'PlayStation 2', 'La consola más vendida de la historia. Disfruta de clásicos eternos como GTA San Andreas, God of War y Resident Evil 4.', ['GTA San Andreas', 'God of War', 'Resident Evil 4']],
            ['imagenes/consola_ps3.jpg', 'PlayStation 3', 'La era del juego en alta definición y el nacimiento de PlayStation Network. Joyas como Uncharted, The Last of Us y Metal Gear Solid 4.', ['Uncharted', 'The Last of Us', 'Metal Gear Solid 4']],
            ['imagenes/consola_ps4.jpg', 'PlayStation 4', 'Gráficos increíbles y grandes mundos abiertos. No te pierdas God of War (2018), Horizon Zero Dawn y Spider-Man.', ['God of War (2018)', 'Horizon Zero Dawn', 'Spider-Man']]
        ];

        // R - READ: solo el administrador ve las reservas recibidas
        $reservas = Auth::esAdmin() ? Reserva::todas() : null;

        $this->render('novedades/index', [
            'paginaActual' => 'novedades',
            'cssExtra'     => 'css/novedades.css',
            'consolas'     => $consolas,
            'reservas'     => $reservas,
            'whatsapp'     => (string)Config::get('contacto.whatsapp')
        ]);
    }

    // ==================== C - CREATE (SCRUD) ====================
    public function reservar()
    {
        $this->soloPost('novedades');

        $nombre = $this->post('nombre');
        $correo = $this->post('correo');
        $telefono = $this->post('telefono');
        $mensaje = $this->post('mensaje');

        if ($nombre === '' || $mensaje === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->redirigirConMensaje('novedades', 'invalido');
        }

        Reserva::crear($nombre, $correo, $telefono, $mensaje);
        $this->redirigirConMensaje('novedades', 'reserva_ok');
    }

    // ==================== D - DELETE (SCRUD) ====================
    public function eliminarReserva()
    {
        $this->requerirAdmin();
        $this->soloPost('novedades');

        Reserva::eliminar((int)$this->post('id'));
        $this->redirigirConMensaje('novedades', 'eliminado');
    }
}
