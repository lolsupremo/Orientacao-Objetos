<?php

require_once 'modelo/Pokedex.php';
require_once 'modelo/Pokemon.php';

class Matinho
{
    private $vantagens = [
        "FO" => ["PL" => 10, "IN" => 10, "GE" => 10],
        "AG" => ["FO" => 10, "TE" => 10, "PE" => 10],
        "PL" => ["AG" => 10, "TE" => 10, "PE" => 10],
        "EL" => ["AG" => 10, "VO" => 10],
        "TE" => ["EL" => 10, "FO" => 10, "PE" => 10],
        "IN" => ["PL" => 10, "PS" => 10],
        "VO" => ["IN" => 10, "PL" => 10, "LU" => 10],
        "PS" => ["LU" => 10, "VE" => 10],
        "LU" => ["NO" => 10, "GE" => 10, "PE" => 10],
        "GE" => ["PL" => 10, "TE" => 10, "DR" => 10, "VO" => 10],
        "PE" => ["FO" => 10, "IN" => 10, "VO" => 10, "GE" => 10],
        "DR" => ["DR" => 10]
    ];

    private $raridades = [
        "Comum" => ["peso" => 60, "chance" => 55],
        "Incomum" => ["peso" => 25, "chance" => 40],
        "Rara" => ["peso" => 10, "chance" => 25],
        "Epica" => ["peso" => 4, "chance" => 12],
        "Lendaria" => ["peso" => 1, "chance" => 5]
    ];

    public function encontrarPokemon()
    {
        $raridade = $this->sortearRaridade();
        $pokemons = (new Pokedex())->RetornarPokemons();
        $dados = $pokemons[array_rand($pokemons)];

        $Selvagem = new Pokemon();
        $Selvagem->setNome($dados[0]);
        $Selvagem->setTipo($dados[1]);
        $Selvagem->setPontosVida($dados[2]);
        $Selvagem->setAtaque($dados[3]);
        $Selvagem->setDefesa($dados[4]);
        $Selvagem->setVelocidade($dados[5]);
        $Selvagem->setExperiencia(0);
        $Selvagem->setNivel(5);

        return [
            "pokemon" => $Selvagem,
            "raridade" => $raridade,
            "chance" => $this->raridades[$raridade]["chance"]
        ];
    }

    public function batalhar(Pokemon $jogador, Pokemon $Selvagem)
    {
        $chance = 50;
        $chance += ($jogador->getNivel() - $Selvagem->getNivel()) * 4;
        $chance += ($jogador->getAtaque() - $Selvagem->getDefesa()) * 0.5;

        $tipoJogador = $jogador->getTipo();
        $tipoSelvagem = $Selvagem->getTipo();
        if (isset($this->vantagens[$tipoJogador][$tipoSelvagem])) {
            $chance += $this->vantagens[$tipoJogador][$tipoSelvagem];
        }

        $chance = max(5, min(95, $chance));

        if (rand(1, 100) <= $chance) {
            $experiencia = rand(10, 30);
            $jogador->setExperiencia($jogador->getExperiencia() + $experiencia);
            $jogador = $this->verificarNivel($jogador);
            $dinheiro = rand(100, 300);

            return [
                "venceu" => true,
                "experiencia" => $experiencia,
                "dinheiro" => $dinheiro,
                "mensagem" => "Voce venceu e ganhou {$experiencia} XP e R$ {$dinheiro}!"
            ];
        }

        $dinheiro = rand(50, 150);
        return [
            "venceu" => false,
            "experiencia" => 0,
            "dinheiro" => -$dinheiro,
            "mensagem" => "Voce perdeu e perdeu R$ {$dinheiro}!"
        ];
    }

    public function tentarCaptura(Pokemon $Selvagem, $raridade, $tentativa)
    {
        $chance = $this->raridades[$raridade]["chance"] - (($tentativa - 1) * 5);
        return rand(1, 100) <= max(5, $chance);
    }

    private function sortearRaridade()
    {
        $numero = rand(1, 100);
        $acumulado = 0;

        foreach ($this->raridades as $nome => $dados) {
            $acumulado += $dados["peso"];
            if ($numero <= $acumulado) {
                return $nome;
            }
        }

        return "Comum";
    }

    private function verificarNivel(Pokemon $pokemon)
    {
        if ($pokemon->getNivel() < 100 &&
            $pokemon->getExperiencia() >= 100) {
            $pokemon->setNivel($pokemon->getNivel() + 1);
            $pokemon->setExperiencia($pokemon->getExperiencia() - 100);
            $pokemon->setAtaque($pokemon->getAtaque() + rand(1, 3));
            $pokemon->setDefesa($pokemon->getDefesa() + rand(1, 3));
            $pokemon->setPontosVida($pokemon->getPontosVida() + rand(1, 5));
            $pokemon->setVelocidade($pokemon->getVelocidade() + rand(1, 2));
        }

        return $pokemon;
    }
}
