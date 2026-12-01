<?php

declare(strict_types=1);

namespace App\Domain;

class Rota
{
    private string $nome;
    private Veiculo $veiculo;

    public function __construct(string $nome, Veiculo $veiculo)
    {
        $this->nome = $nome;
        $this->veiculo = $veiculo;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getVeiculo(): Veiculo
    {
        return $this->veiculo;
    }
}