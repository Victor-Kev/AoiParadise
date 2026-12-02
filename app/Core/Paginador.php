<?php
namespace App\Core;

// Calcula en qué página estamos y desde qué fila hay que leer.
class Paginador
{
    public $total;
    public $porPagina;
    public $totalPaginas;
    public $pagina;
    public $desde;

    public function __construct($total, $paginaSolicitada, $porPagina = 10)
    {
        $this->total = (int)$total;
        $this->porPagina = (int)$porPagina;
        $this->totalPaginas = max(1, (int)ceil($this->total / $this->porPagina));

        // La página pedida en la URL se ajusta a lo que realmente existe
        $pagina = (int)$paginaSolicitada;
        if ($pagina > $this->totalPaginas) {
            $pagina = $this->totalPaginas;
        }
        $this->pagina = max(1, $pagina);
        $this->desde = ($this->pagina - 1) * $this->porPagina;
    }
}
