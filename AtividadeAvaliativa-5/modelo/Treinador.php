<?php

require_once 'Pokedex.php';
class Treinador
{
    private $id;
    private $nome;
    private $dinheiro;
    private ?Pokemon $pokemon_1 = null;
    private ?Pokemon $pokemon_2  = null;
    private ?Pokemon $pokemon_3 = null;
    private ?Pokemon $pokemon_4 = null;
    private ?Pokemon $pokemon_5 = null;
    private ?Pokemon $pokemon_6 = null;

    public function __construct($nome, ?Pokemon $pokemon_1)
    {
        $this->nome = $nome;
        $this->pokemon_1 = $pokemon_1;
        $this->dinheiro = 1000;
    }
    public function __toString()
    {
        return "Treinador: " . $this->nome . "\n" .
            "Dinheiro: " . $this->dinheiro . "\n";
            
    }

    public function getPokemons()
    {
        $pokemons = [
            $this->pokemon_1,
            $this->pokemon_2,
            $this->pokemon_3,
            $this->pokemon_4,
            $this->pokemon_5,
            $this->pokemon_6
        ];
        return $pokemons;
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

    public function getPokemon1() : ?Pokemon
    {
        return $this->pokemon_1;
    }

    public function setPokemon1($pokemon_1)
    {
        $this->pokemon_1 = $pokemon_1;
    }

    public function getPokemon2() : ?Pokemon
    {
        return $this->pokemon_2;
    }

    public function getPokemon3() : ?Pokemon
    {
        return $this->pokemon_3;
    }

    public function getPokemon4() : ?Pokemon
    {
        return $this->pokemon_4;
    }

    public function getPokemon5() : ?Pokemon
    {
        return $this->pokemon_5;
    }

    public function getPokemon6() : ?Pokemon
    {
        return $this->pokemon_6;
    }

    public function setPokemon2($pokemon_2)
    {
        $this->pokemon_2 = $pokemon_2;
    }

    public function setPokemon3($pokemon_3)
    {
        $this->pokemon_3 = $pokemon_3;
    }

    public function setPokemon4($pokemon_4)
    {
        $this->pokemon_4 = $pokemon_4;
    }   

    public function setPokemon5($pokemon_5)
    {
        $this->pokemon_5 = $pokemon_5;
    }

    public function setPokemon6($pokemon_6)
    {
        $this->pokemon_6 = $pokemon_6;
    }
}


