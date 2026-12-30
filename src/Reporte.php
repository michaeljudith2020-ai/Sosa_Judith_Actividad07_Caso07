<?php
declare(strict_types=1);
namespace Escrutinio;

abstract class Reporte
{
    protected const TITULOS = ['Sede','Lista','Votos','Confirmaciones con la lista'];
    abstract public function renderizar(array $filas): void;

    protected function tabla(array $filas): array
    {
        $renglones = [];
        $votos = 0;
        foreach ($filas as $f) {
            $renglones[] = [$f['sede'],$f['lista'],$f['votos'],$f['confirmaciones']];
            $votos += (int)$f['votos'];
        }
        $renglones[] = ['Total de votos','',$votos,''];
        return $renglones;
    }
}
