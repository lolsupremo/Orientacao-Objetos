<?php

require_once 'modelo/Pokedex.php';
require_once 'modelo/Pokemon.php';

class Matinho
{
    private $vantagens = [
        "FO" => ["PL", "IN", "GE", "AC"],
        "AG" => ["FO", "TE", "PE"],
        "PL" => ["AG", "TE", "PE"],
        "EL" => ["AG", "VO"],
        "TE" => ["FO", "EL", "VE", "PE", "AC"],
        "IN" => ["PL", "PS"],
        "VO" => ["PL", "LU", "IN"],
        "PS" => ["LU", "VE"],
        "LU" => ["NO", "GE", "PE", "AC"],
        "GE" => ["PL", "TE", "DR", "VO"],
        "PE" => ["FO", "IN", "VO", "GE"],
        "DR" => ["DR"],
        "VE" => ["PL", "FA"],
        "FT" => ["PS", "FT"],
        "AC" => ["GE", "PE", "FA"],
        "FA" => ["LU", "DR"]
    ];

    private $resistencias = [
        "FO" => ["FO", "AG", "PE", "DR"],
        "AG" => ["AG", "PL", "DR"],
        "PL" => ["FO", "PL", "VO", "IN", "VE", "DR", "AC"],
        "EL" => ["EL", "PL", "DR"],
        "TE" => ["PL", "IN"],
        "IN" => ["FO", "LU", "VO", "VE", "FT", "AC", "FA"],
        "VO" => ["EL", "PE", "AC"],
        "PS" => ["PS", "AC"],
        "LU" => ["VE", "VO", "PS", "IN", "FA"],
        "GE" => ["FO", "AG", "GE", "AC"],
        "PE" => ["LU", "TE", "AC"],
        "DR" => ["AC"],
        "VE" => ["VE", "TE", "PE"],
        "FT" => ["NO"],
        "AC" => ["FO", "AG", "EL", "AC"],
        "FA" => ["FO", "VE", "AC"]
    ];

    private $raridades = [
        "Comum" => ["peso" => 60, "chance" => 55],
        "Incomum" => ["peso" => 25, "chance" => 40],
        "Rara" => ["peso" => 10, "chance" => 25],
        "Epica" => ["peso" => 4, "chance" => 12],
        "Lendaria" => ["peso" => 1, "chance" => 5]
    ];

    public function encontrarPokemon($nivelTreinador = 5)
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
        $Selvagem->setNivel(max(1, $nivelTreinador + rand(-2, 2)));

        return [
            "pokemon" => $Selvagem,
            "raridade" => $raridade,
            "chance" => $this->raridades[$raridade]["chance"]
        ];
    }

    public function batalhar(Pokemon $jogador, Pokemon $Selvagem)
    {
        $hpJogador = $jogador->getPontosVida();
        $hpSelvagem = $Selvagem->getPontosVida();

        echo "\nA batalha comeca! (A) atacar ou (F) fugir.\n";
        while ($hpJogador > 0 && $hpSelvagem > 0) {
            echo "\n{$jogador->getNome()} HP: $hpJogador | ";
            echo "{$Selvagem->getNome()} HP: $hpSelvagem\n";
            $acao = trim(readline("[a/f ]: "));

            if ($acao === "f") {
                return [
                    "venceu" => false,
                    "fugiu" => true,
                    "experiencia" => 0,
                    "dinheiro" => 0,
                    "mensagem" => "Voce fugiu da batalha."
                ];
            }

            if ($acao !== "a" && $acao !== "") {
                echo "Opcao invalida. Digite a para atacar ou f para fugir.\n";
                continue;
            }

            if ($jogador->getVelocidade() >= $Selvagem->getVelocidade()) {
                $this->aplicarAtaque($jogador, $Selvagem, $hpSelvagem);
                if ($hpSelvagem > 0) {
                    $this->aplicarAtaque($Selvagem, $jogador, $hpJogador);
                }
            } else {
                $this->aplicarAtaque($Selvagem, $jogador, $hpJogador);
                if ($hpJogador > 0) {
                    $this->aplicarAtaque($jogador, $Selvagem, $hpSelvagem);
                }
            }
        }

        if ($hpJogador > 0) {
            $experiencia = rand(10, 30) + ($Selvagem->getNivel() * 2);
            $jogador->setExperiencia($jogador->getExperiencia() + $experiencia);
            $this->verificarNivel($jogador);
            $dinheiro = rand(100, 300);

            return [
                "venceu" => true,
                "fugiu" => false,
                "experiencia" => $experiencia,
                "dinheiro" => $dinheiro,
                "mensagem" => "Voce venceu! Ganhou {$experiencia} XP e R$ {$dinheiro}."
            ];
        }

        $dinheiro = rand(50, 150);
        return [
            "venceu" => false,
            "fugiu" => false,
            "experiencia" => 0,
            "dinheiro" => -$dinheiro,
            "mensagem" => "Seu Pokemon foi derrotado. Voce perdeu R$ {$dinheiro}."
        ];
    }

    private function executarAtaque(Pokemon $atacante, Pokemon $defensor)
    {
        $eficacia = $this->calcularEficacia(
            $atacante->getTipo(),
            $defensor->getTipo()
        );
        $precisao = 75 + (($atacante->getNivel() - $defensor->getNivel()) * 3);
        $precisao += $eficacia > 1 ? 10 : ($eficacia < 1 ? -10 : 0);
        $precisao = max(35, min(95, $precisao));

        if (rand(1, 100) > $precisao) {
            return ["acertou" => false, "dano" => 0, "eficacia" => $eficacia];
        }

        if ($eficacia === 0) {
            return ["acertou" => true, "dano" => 0, "eficacia" => $eficacia];
        }

        $danoBase = ($atacante->getAtaque() * 0.5)
            + ($atacante->getNivel() * 1.5)
            - ($defensor->getDefesa() * 0.2);
        $dano = max(1, (int) round($danoBase * $eficacia * (rand(85, 115) / 100)));

        return ["acertou" => true, "dano" => $dano, "eficacia" => $eficacia];
    }

    private function aplicarAtaque(Pokemon $atacante, Pokemon $defensor, &$hpDefensor)
    {
        $resultado = $this->executarAtaque($atacante, $defensor);
        if (!$resultado["acertou"]) {
            echo $atacante->getNome() . " errou o ataque.\n";
            return;
        }

        if ($resultado["eficacia"] === 0) {
            echo "O ataque nao teve efeito.\n";
            return;
        }

        $hpDefensor = max(0, $hpDefensor - $resultado["dano"]);
        echo $atacante->getNome() . " causou " . $resultado["dano"] . " de dano.\n";
        if ($resultado["eficacia"] > 1) {
            echo "Foi super efetivo!\n";
        } elseif ($resultado["eficacia"] < 1) {
            echo "Nao foi muito efetivo...\n";
        }
    }

    private function calcularEficacia($tipoAtaque, $tipoDefesa)
    {
        if (($tipoAtaque === "EL" && $tipoDefesa === "TE")
            || ($tipoAtaque === "NO" && $tipoDefesa === "FT")
            || ($tipoAtaque === "LU" && $tipoDefesa === "FT")) {
            return 0;
        }

        if (in_array($tipoDefesa, $this->vantagens[$tipoAtaque] ?? [], true)) {
            return 2;
        }

        if (in_array($tipoDefesa, $this->resistencias[$tipoAtaque] ?? [], true)) {
            return 0.5;
        }

        return 1;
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
        while ($pokemon->getNivel() < 100 &&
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
