<?php
declare(strict_types=1);
namespace Escrutinio;

final class ReporteHTML extends Reporte
{
    public function renderizar(array $filas): void
    {
        $titulos = self::TITULOS;
        $tabla = $this->tabla($filas);
        require __DIR__.'/../vistas/reporte.php';
    }
}
