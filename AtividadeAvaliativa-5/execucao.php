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
        1 => $treinador->getPokemon1(),
        2 => $treinador->getPokemon2(),
        3 => $treinador->getPokemon3(),
        4 => $treinador->getPokemon4(),
        5 => $treinador->getPokemon5(),
        6 => $treinador->getPokemon6()
    ];

    foreach ($espacos as $numero => $id) {
        if ($id == null) {
            if ($numero == 1) {
                $treinador->setPokemon1($pokemon);
            } elseif ($numero == 2) {
                $treinador->setPokemon2($pokemon);
            } elseif ($numero == 3) {
                $treinador->setPokemon3($pokemon);
            } elseif ($numero == 4) {
                $treinador->setPokemon4($pokemon);
            } elseif ($numero == 5) {
                $treinador->setPokemon5($pokemon);
            } else {
                $treinador->setPokemon6($pokemon);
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
do {
    $continuar = true;
    echo "Voce ja tem um treinador salvo? (s/n) Ou deseja listar? (l): ";
    $resposta = readline();

    if ($resposta == 's') {
        $nome = readline("Digite o nome do treinador: ");
        $treinadores = $treinadorDAO->buscarPorNome($nome);

        if ($treinadores == null) {
            echo "Treinador nao encontrado.\n";
        } else {
            $treinador = $treinadores[0];

            $pokemons = $treinador->getPokemons();
            if (count($pokemons) == 0) {
                echo "Nenhum Pokemon salvo para este treinador.\n";
            } else {
                $pokemonAtivo = $pokemons[0];
                $continuar = false;
            }
        }
    } elseif ($resposta == 'n') {
        $nome = readline("Digite o nome do seu treinador: ");
        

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
            $treinador = new Treinador($nome);
            $treinador->setPokemon1($pokemonAtivo);
            $treinador = $treinadorDAO->inserir($treinador);

            $pokemonDAO->inserir($pokemonAtivo);

            $treinador->setPokemon1($pokemonAtivo);
            $treinadorDAO->atualizar($treinador);
            $pokemons = [$pokemonAtivo];
            $continuar = false;
        } else {
            echo "Escolha invalida.\n";
        }
    } elseif ($resposta == 'l') {
        foreach ($treinadorDAO->ListarTreinadores() as $treinador) {
            echo $treinador;
            echo "-------------------------\n";
        }
    } else {
        echo "Resposta invalida.\n";
    }
} while ($continuar);


while (true) {
    system("clear");
    echo "Treinador: " . $treinador->getNome() . "\n";
    echo "Dinheiro: R$ " . $treinador->getDinheiro() . "\n";
    echo "Pokemon ativo: " . $pokemonAtivo->getNome() . "\n\n";
    echo "1 - Ver status do pokemon ativo\n";
    echo "2 - Entrar no matinho\n";
    echo "3 - Selecionar Pokemon\n";
    echo "4 - Liberar Pokemon\n";
    echo "5 - Salvar\n";
    echo "6 - Sair\n";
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
                switch ($acao) {
                    case '1':
                        if ($matinho->tentarCaptura($raridade)) {
                            $selvagem;
                            $pokemonDAO->inserir($selvagem);
                            $pokemons[] = $selvagem;

                            if (adicionarPokemonAoTreinador($treinador, $selvagem) == false) {
                                echo "\nOs seis espacos da equipe estao ocupados.\n";
                            } else {
                                $treinadorDAO->atualizar($treinador);
                            }

                            echo "\nCapturado! {$selvagem->getNome()} agora faz parte da equipe.\n";
                            $capturou = true;
                            break;
                        }

                        echo "\n{$selvagem->getNome()} escapou da Pokebola.\n";
                        break;
                    case '2':
                        $resultado = $matinho->batalhar($pokemonAtivo, $selvagem);
                        echo "\n" . $resultado["mensagem"] . "\n";
                        $treinador->setDinheiro(
                            $treinador->getDinheiro() + $resultado["dinheiro"]
                        );
                        $pokemonAtivo->setExperiencia(
                            $pokemonAtivo->getExperiencia() + $resultado["experiencia"]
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
                    case '3':
                        echo "\nVoce fugiu.\n";
                        $fugiu = true;
                        break;
                    default:
                        echo "\nOpcao invalida.\n";
                        $tentativa--;
                        break;
                }
                if ($capturou or $fugiu or $batalhaConcluida) {
                    break;
                }
            }
            if (!$capturou && !$fugiu && !$batalhaConcluida) {
                echo "\n" . $selvagem->getNome() . " fugiu apos cinco tentativas.\n";
            }

            readline("\nPressione Enter para continuar...");
            break;


        case '3':
            echo "\nSua equipe:\n";
            $pokemons = array_values(array_filter($pokemons));
            foreach ($pokemons as $indice => $pokemonEquipe) {
                if ($pokemonEquipe == null) {
                    continue;
                }
                echo ($indice + 1) . " - " . $pokemonEquipe->getNome()
                    . " (nivel " . $pokemonEquipe->getNivel() . ")\n";
            }

            $escolha = trim(readline("Selecione o numero do Pokemon: "));
            if ($escolha < 1 || $escolha > count($pokemons) || $pokemons[$escolha - 1] == null) {
                echo "\nSelecao invalida.\n";
                readline("Pressione Enter para continuar...");
                break;
            }

            $pokemonAtivo = $pokemons[$escolha - 1];
            readline("\nPressione Enter para continuar...");


            break;

        case '4':
            echo "\nSua equipe:\n";
            $pokemons = array_values(array_filter($pokemons));
            foreach ($pokemons as $indice => $pokemonEquipe) {
                if ($pokemonEquipe == null) {
                    continue;
                }
                echo ($indice + 1) . " - " . $pokemonEquipe->getNome()
                    . " (nivel " . $pokemonEquipe->getNivel() . ")\n";
            }
            echo "\nSelecione o numero do Pokemon que deseja liberar (ou qualquer coisa para sair): ";
            $escolha = readline();
            if ($escolha < 1 || $escolha > count($pokemons) || $pokemons[$escolha - 1] == null) {
                echo "\nSelecao invalida.\n";
                readline("Pressione Enter para continuar...");
                break;
            }
            switch ($escolha) {
                case '1':
                    $treinador->setPokemon1(null);           
                    array_splice($pokemons, 0, 1);
                    break;
                case '2':
                    $treinador->setPokemon2(null);
                    array_splice($pokemons, 1, 1);
                    break;
                case '3':
                    $treinador->setPokemon3(null);
                    array_splice($pokemons, 2, 1);
                    break;
                case '4':
                    $treinador->setPokemon4(null);
                    array_splice($pokemons, 3, 1);
                    break;
                case '5':
                    $treinador->setPokemon5(null);
                    array_splice($pokemons, 4, 1);
                    break;
                case '6':
                    $treinador->setPokemon6(null);
                    array_splice($pokemons, 5, 1);
                    break;
            }



            break;
        case '5':
            foreach ($pokemons as $pokemonEquipe) {
                $pokemonDAO->atualizar($pokemonEquipe);
            }
            $treinadorDAO->atualizar($treinador);
            echo "\nJogo salvo!\n";
            readline("Pressione Enter para continuar...");
            break;

        case '6':
            foreach ($pokemons as $pokemonEquipe) {
                $pokemonDAO->atualizar($pokemonEquipe);
            }
            $treinadorDAO->atualizar($treinador);
            echo "\nObrigado por jogar!\n";
            exit;

        default:
            echo "\nOpcao invalida.\n";
            readline("Pressione Enter para continuar...");
            break;
    }
}
