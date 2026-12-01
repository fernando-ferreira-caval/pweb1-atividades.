<?php

declare(strict_types=1);

namespace App\Domain;

class Van extends Veiculo
{
    public function getTipo(): string
    {
        return 'Van';
    }
}
