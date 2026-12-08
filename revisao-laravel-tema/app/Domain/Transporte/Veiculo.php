<?php

declare(strict_types=1);

namespace App\Domain\Transporte;

use InvalidArgumentException;

abstract class Veiculo
{
    private string $placa;
    private string $modelo;
    private int $capacidade;

    public function __construct(
        string $placa,
        string $modelo,
        int $capacidade
    ) {
        if ($capacidade <= 0) {
            throw new InvalidArgumentException(
                'A capacidade deve ser maior que zero.'
            );
        }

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

    abstract public function tipo(): string;

    abstract public function calcularCusto(float $distancia): float;

    public function paraArray(): array
    {
        return [
            'placa' => $this->placa,
            'modelo' => $this->modelo,
            'capacidade' => $this->capacidade,
            'tipo' => $this->tipo()
        ];
    }
}