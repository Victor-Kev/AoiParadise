<?php
namespace App\Controllers;

use App\Core\Controller;

class ErrorController extends Controller
{
    public function noEncontrado()
    {
        http_response_code(404);
        $this->render('errores/404', ['paginaActual' => '']);
    }
}
