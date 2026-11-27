<?php

class Treinador
{
    private $id;
    private $nome;
    private $dinheiro;
    private $ginasiosVencidos;
    private $pokemon_1_id;
    private $pokemon_2_id;
    private $pokemon_3_id;
    private $pokemon_4_id;
    private $pokemon_5_id;
    private $pokemon_6_id;

    public function __construct($nome, $pokemon_1_id = null)
    {
        $this->nome = $nome;
        $this->pokemon_1_id = $pokemon_1_id;
        $this->dinheiro = 1000;
        $this->ginasiosVencidos = [];
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getDinheiro()
    {
        return $this->dinheiro;
    }

    public function setDinheiro($dinheiro)
    {
        $this->dinheiro = $dinheiro;
    }

    public function getGinasiosVencidos()
    {
        return $this->ginasiosVencidos;
    }

    public function setGinasiosVencidos($ginasiosVencidos)
    {
        $this->ginasiosVencidos = $ginasiosVencidos;
    }

    public function getPokemon1Id()
    {
        return $this->pokemon_1_id;
    }

    public function setPokemon1Id($pokemon_1_id)
    {
        $this->pokemon_1_id = $pokemon_1_id;
    }

    public function getPokemon2Id()
    {
        return $this->pokemon_2_id;
    }

    public function getPokemon3Id()
    {
        return $this->pokemon_3_id;
    }

    public function getPokemon4Id()
    {
        return $this->pokemon_4_id;
    }

    public function getPokemon5Id()
    {
        return $this->pokemon_5_id;
    }

    public function getPokemon6Id()
    {
        return $this->pokemon_6_id;
    }

    public function setPokemon2Id($pokemon_2_id)
    {
        $this->pokemon_2_id = $pokemon_2_id;
    }

    public function setPokemon3Id($pokemon_3_id)
    {
        $this->pokemon_3_id = $pokemon_3_id;
    }

    public function setPokemon4Id($pokemon_4_id)
    {
        $this->pokemon_4_id = $pokemon_4_id;
    }   

    public function setPokemon5Id($pokemon_5_id)
    {
        $this->pokemon_5_id = $pokemon_5_id;
    }

    public function setPokemon6Id($pokemon_6_id)
    {
        $this->pokemon_6_id = $pokemon_6_id;
    }
}


