<?php

declare(strict_types=1);

namespace App\Domain\Transporte;

class Van extends Veiculo
{
    public function tipo(): string
    {
        return 'Van';
    }

    public function calcularCusto(float $distancia): float
    {
        return $distancia * 3;
    }
}