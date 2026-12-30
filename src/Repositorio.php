<?php
declare(strict_types=1);
namespace Escrutinio;

interface Repositorio
{
    public function consulta(string $sql, array $parametros = []): \PDOStatement;
    public function expediente(string $codigo, bool $bloquear = false): ?array;
    public function atomico(callable $operacion): mixed;
}
