<?php

declare(strict_types=1);

namespace App\Domain;

abstract class Veiculo
{
    private string $placa;
    private string $modelo;
    private int $capacidade;

    public function __construct(string $placa, string $modelo, int $capacidade)
    {
        $this->placa = $placa;
        $this->modelo = $modelo;
        $this->capacidade = $capacidade;
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function getCapacidade(): int
    {
        return $this->capacidade;
    }

    abstract public function getTipo(): string;
}