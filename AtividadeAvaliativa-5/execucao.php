<?php

print " Bem-vindo ao mundo dos pokemons! \nVocê tem R$" . $dinhero . " para gastar em pokebolas, poções e outros itens para ajudar seus pokemons a vencerem as batalhas!\nE se você falir você perde o jogo. \n\n";

print "Digite o seu nome: ";
$nome = readline();

print "Escolha o seu pokemon inicial: \n1 - Charmander\n2 - Squirtle\nDesculpe, mas estamos sem o bulbasaur no momento pois o ultimo treinado era um nerdola que queria fazer nuzlock. \n\n";

$escolha = readline("Digite o número do pokemon escolhido: ");



system('cls');

print "Você escolheu o pokemon " . $pokemon->nome . " do tipo " . $pokemon->tipo . ". \n\n";

while (true) {
    system('cls');
    print "Dinheiro: R$" . $dinhero . "               Usuário: " . $nome . "\n\n";
    print "O que você deseja fazer? \n1 - Batalhar\n2 - Ver status do pokemon\n3 - Sair do jogo\n";
    $opcao = readline("Digite o número da opção desejada: ");
    if ($opcao == 1) {
        print $pokemon->batalha() . "\n\n";
    } elseif ($opcao == 2) {
        print "Nome: " . $pokemon->nome . "\n";
        print "Tipo: " . $pokemon->tipo . "\n";
        print "Experiência: " . $pokemon->experiencia . "\n";
        print "Ataque: " . $pokemon->ataque . "\n";
        print "Defesa: " . $pokemon->defesa . "\n";
        print "Pontos de Vida: " . $pokemon->pontosVida . "\n";
        print "Velocidade: " . $pokemon->velocidade . "\n";
        print "Nível: " . $pokemon->nivel . "\n\n";
        readline("Pressione Enter para continuar...");
    } elseif ($opcao == 3) {
        print "Obrigado por jogar! Até a próxima!";
        sleep(4);
        break;
    } else {
        print "Opção inválida. Por favor, escolha uma opção válida.\n\n";
    }
}