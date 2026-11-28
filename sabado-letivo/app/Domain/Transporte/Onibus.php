<?php

declare(strict_types=1);

namespace App\Domain\Transporte;

class Onibus extends Veiculo
{
    public function tipo(): string
    {
        return 'Ônibus';
    }

    public function calcularCusto(float $distancia): float
    {
        return $distancia * 5;
    }
}