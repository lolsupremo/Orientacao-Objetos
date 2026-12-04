<?php

require_once 'modelo/Pokemon.php';
require_once 'modelo/Treinador.php';
require_once 'modelo/Pokedex.php';
require_once 'modelo/Matinho.php';
require_once 'dao/PokemonDAO.php';
require_once 'dao/TreinadorDAO.php';

function criarPokemonDoPokedex(array $dados)
{
    $pokemon = new Pokemon();
    $pokemon->setNome($dados[0]);
    $pokemon->setTipo($dados[1]);
    $pokemon->setPontosVida($dados[2]);
    $pokemon->setAtaque($dados[3]);
    $pokemon->setDefesa($dados[4]);
    $pokemon->setVelocidade($dados[5]);
    $pokemon->setExperiencia(0);
    $pokemon->setNivel(5);
    return $pokemon;
}

function adicionarPokemonAoTreinador(Treinador $treinador, Pokemon $pokemon)
{
    $espacos = [
        1 => $treinador->getPokemon1Id(),
        2 => $treinador->getPokemon2Id(),
        3 => $treinador->getPokemon3Id(),
        4 => $treinador->getPokemon4Id(),
        5 => $treinador->getPokemon5Id(),
        6 => $treinador->getPokemon6Id()
    ];

    foreach ($espacos as $numero => $id) {
        if ($id == null) {
            if ($numero == 1) {
                $treinador->setPokemon1Id($pokemon->getId());
            } elseif ($numero == 2) {
                $treinador->setPokemon2Id($pokemon->getId());
            } elseif ($numero == 3) {
                $treinador->setPokemon3Id($pokemon->getId());
            } elseif ($numero == 4) {
                $treinador->setPokemon4Id($pokemon->getId());
            } elseif ($numero == 5) {
                $treinador->setPokemon5Id($pokemon->getId());
            } else {
                $treinador->setPokemon6Id($pokemon->getId());
            }
            return true;
        }
    }

    return false;
}

$treinadorDAO = new TreinadorDAO();
$pokemonDAO = new PokemonDAO();
$matinho = new Matinho();
$pokedex = new Pokedex();

echo "Voce ja tem um treinador salvo? (s/n): ";
$resposta = readline();

if ($resposta == 's') {
    $nome = readline("Digite o nome do treinador: ");
    $treinador = $treinadorDAO->buscarPorNome($nome);

    if ($treinador == null) {
        echo "Treinador nao encontrado.\n";
        exit;
    }

    $pokemons = $pokemonDAO->buscarPorTreinador($treinador->getId());
    if (count($pokemons) == 0) {
        echo "Nenhum Pokemon salvo para este treinador.\n";
        exit;
    }
    $pokemonAtivo = $pokemons[0];
} elseif ($resposta === 'n') {
    $nome = trim(readline("Digite o nome do seu treinador: "));
    $treinador = new Treinador($nome);
    $treinadorDAO->inserir($treinador);

    echo "\nEscolha seu Pokemon inicial:\n";
    echo "1 - Bulbasaur\n";
    echo "2 - Charmander\n";
    echo "3 - Squirtle\n";
    $escolha = readline("Digite 1, 2 ou 3: ");

    if ($escolha > 0 and $escolha < 4) {
        if ($escolha == 1) {
            $pokemonInicial = 1; // Bulbasaur
        } elseif ($escolha == 2) {
            $pokemonInicial = 4; // Charmander
        } else {
            $pokemonInicial = 7; // Squirtle
        }
        $pokemonAtivo = criarPokemonDoPokedex(
            $pokedex->RetornarPokemons()[$pokemonInicial]
        );
        $pokemonAtivo->setIdTreinador($treinador->getId());
        $pokemonDAO->inserir($pokemonAtivo);

        $treinador->setPokemon1Id($pokemonAtivo->getId());
        $treinadorDAO->atualizar($treinador);
        $pokemons = [$pokemonAtivo];
    } else {
        echo "Escolha invalida.\n";
        exit;
    }
} else {
    echo "Resposta invalida.\n";
    exit;
}

while (true) {
    system("clear");
    echo "Treinador: " . $treinador->getNome() . "\n";
    echo "Dinheiro: R$ " . $treinador->getDinheiro() . "\n";
    echo "Pokemon ativo: " . $pokemonAtivo->getNome() . "\n\n";
    echo "1 - Ver status do pokemon ativo\n";
    echo "2 - Entrar no matinho\n";
    echo "3 - Selecionar Pokemon\n";
    echo "4 - Salvar\n";
    echo "5 - Sair\n";
    $opcao = trim(readline("Escolha uma opcao: "));

    switch ($opcao) {
        case '1':
            echo "\nNome: " . $pokemonAtivo->getNome() . "\n";
            echo "Tipo: " . $pokemonAtivo->getTipo() . "\n";
            echo "Nivel: " . $pokemonAtivo->getNivel() . "\n";
            echo "Experiencia: " . $pokemonAtivo->getExperiencia() . "\n";
            echo "Ataque: " . $pokemonAtivo->getAtaque() . "\n";
            echo "Defesa: " . $pokemonAtivo->getDefesa() . "\n";
            echo "Pontos de Vida: " . $pokemonAtivo->getPontosVida() . "\n";
            echo "Velocidade: " . $pokemonAtivo->getVelocidade() . "\n";
            readline("\nPressione Enter para continuar...");
            break;
        case '2':
            $encontro = $matinho->encontrarPokemon($pokemonAtivo->getNivel());
            $selvagem = $encontro["pokemon"];
            $raridade = $encontro["raridade"];

            echo "\nUm " . $selvagem->getNome() . " apareceu!\n";
            echo "Tipo: " . $selvagem->getTipo() . " | Raridade: " . $raridade . "\n";

            $fugiu = false;
            $capturou = false;
            $batalhaConcluida = false;

            for ($tentativa = 1; $tentativa <= 5; $tentativa++) {
                echo "\nTentativa {$tentativa} de 5\n";
                echo "1 - Capturar\n";
                echo "2 - Batalhar\n";
                echo "3 - Fugir\n";
                $acao = trim(readline("Escolha uma opcao: "));

                if ($acao == '1') {
                    if ($matinho->tentarCaptura($selvagem, $raridade, $tentativa)) {
                        $selvagem->setIdTreinador($treinador->getId());
                        $pokemonDAO->inserir($selvagem);
                        $pokemons[] = $selvagem;

                        if (adicionarPokemonAoTreinador($treinador, $selvagem) == false) {
                            echo "\nOs seis espacos da equipe estao ocupados.\n";
                        } else {
                            $treinadorDAO->atualizar($treinador);
                        }

                        echo "\nCapturado! {$selvagem->getNome()} agora faz parte da equipe.\n";
                        $capturou = true;
                        readline("Pressione Enter para continuar...");
                        break;
                    }

                    echo "\n{$selvagem->getNome()} escapou da Pokebola.\n";
                } elseif ($acao == '2') {
                    $resultado = $matinho->batalhar($pokemonAtivo, $selvagem);
                    echo "\n" . $resultado["mensagem"] . "\n";
                    $treinador->setDinheiro(
                        $treinador->getDinheiro() + $resultado["dinheiro"]
                    );

                    if ($resultado["dinheiro"] > 0) {
                        $pokemonDAO->atualizar($pokemonAtivo);
                    }
                    $treinadorDAO->atualizar($treinador);

                    if ($treinador->getDinheiro() <= 0) {
                        echo "\nSeu dinheiro acabou. Voce perdeu o jogo!\n";
                        exit;
                    }

                    if ($resultado["venceu"]) {
                        echo $selvagem->getNome() . " foi derrotado.\n";
                        $batalhaConcluida = true;
                        break;
                    }

                    if ($resultado["fugiu"]) {
                        $fugiu = true;
                        break;
                    }
                } elseif ($acao == '3') {
                    echo "\nVoce fugiu.\n";
                    $fugiu = true;
                    break;
                } else {
                    echo "\nOpcao invalida.\n";
                    $tentativa--;
                }
            }

            if (!$capturou && !$fugiu && !$batalhaConcluida) {
                echo "\n" . $selvagem->getNome() . " fugiu apos cinco tentativas.\n";
            }

            readline("\nPressione Enter para continuar...");
            break;

        case '3':
            echo "\nSua equipe:\n";
            foreach ($pokemons as $indice => $pokemonEquipe) {
                echo ($indice + 1) . " - " . $pokemonEquipe->getNome()
                    . " (nivel " . $pokemonEquipe->getNivel() . ")\n";
            }

            $escolha = trim(readline("Selecione o numero do Pokemon: "));
            if ($pokemons[$escolha - 1] != null) {
                $pokemonAtivo = $pokemons[$escolha - 1];
            } else {
                echo "\nSelecao invalida.\n";
            }
            readline("\nPressione Enter para continuar...");


            break;

        case '4':
            foreach ($pokemons as $pokemonEquipe) {
                $pokemonDAO->atualizar($pokemonEquipe);
            }
            $treinadorDAO->atualizar($treinador);
            echo "\nJogo salvo!\n";
            readline("Pressione Enter para continuar...");
            break;

        case '5':
            echo "\nObrigado por jogar!\n";
            exit;
            break;

        default:
            echo "\nOpcao invalida.\n";
            readline("Pressione Enter para continuar...");
            break;
    }
}
