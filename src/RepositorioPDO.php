<?php
declare(strict_types=1);
namespace Escrutinio;

use PDO;
use PDOStatement;
use Throwable;

final class RepositorioPDO implements Repositorio
{
    private PDO $pdo;

    public function __construct(array $c)
    {
        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4";
        $this->pdo = new PDO($dsn,$c['user'],$c['password'],[
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES=>false,
        ]);
        $this->pdo->exec("SET time_zone='-05:00'");
    }

    public function consulta(string $sql, array $parametros = []): PDOStatement
    {
        $q = $this->pdo->prepare($sql);
        foreach (array_values($parametros) as $i=>$dato) {
            $tipo = match (true) {
                $dato === null => PDO::PARAM_NULL,
                is_int($dato) => PDO::PARAM_INT,
                default => PDO::PARAM_STR,
            };
            $q->bindValue($i+1,$dato,$tipo);
        }
        $q->execute();
        return $q;
    }

    public function expediente(string $codigo, bool $bloquear = false): ?array
    {
        return $this->consulta('SELECT * FROM expedientes WHERE codigo=?'.($bloquear?' FOR UPDATE':''),[$codigo])
            ->fetch() ?: null;
    }

    public function atomico(callable $operacion): mixed
    {
        $this->pdo->beginTransaction();
        try {
            $valor = $operacion();
            $this->pdo->commit();
            return $valor;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }
}
