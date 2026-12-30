<?php
declare(strict_types=1);
namespace Escrutinio;

final class ReporteCSV extends Reporte
{
    public function renderizar(array $filas): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="votos-por-lista.csv"');
        $out = fopen('php://output','wb');
        fputcsv($out,self::TITULOS,',','"','');
        foreach ($this->tabla($filas) as $f) {
            fputcsv($out,$f,',','"','');
        }
        fclose($out);
    }
}
