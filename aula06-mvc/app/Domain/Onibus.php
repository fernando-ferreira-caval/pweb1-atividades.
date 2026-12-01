<?php

declare(strict_types=1);

namespace App\Domain;

class Onibus extends Veiculo
{
    public function getTipo(): string
    {
        return 'Ônibus';
    }
}