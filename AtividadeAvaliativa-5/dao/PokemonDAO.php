<?php

require_once 'modelo/Pokemon.php';
require_once 'util/Conexao.php';

class PokemonDAO
{
    public function inserir(Pokemon $pokemon)
    {
        $sql = "INSERT INTO pokemons
            ( nome, tipo, experiencia, ataque, defesa, pontos_vida, velocidade, nivel)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array(
            $pokemon->getNome(),
            $pokemon->getTipo(),
            $pokemon->getExperiencia(),
            $pokemon->getAtaque(),
            $pokemon->getDefesa(),
            $pokemon->getPontosVida(),
            $pokemon->getVelocidade(),
            $pokemon->getNivel()
        ));
        $pokemon->setId((int) $conexao->lastInsertId());
        return $pokemon->getId();
    }

    public function atualizar(Pokemon $pokemon)
    {
        $sql = "UPDATE pokemons SET nome = ?, tipo = ?, experiencia = ?, ataque = ?,
            defesa = ?, pontos_vida = ?, velocidade = ?, nivel = ? WHERE id = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        return $stm->execute(array(
            $pokemon->getNome(),
            $pokemon->getTipo(),
            $pokemon->getExperiencia(),
            $pokemon->getAtaque(),
            $pokemon->getDefesa(),
            $pokemon->getPontosVida(),
            $pokemon->getVelocidade(),
            $pokemon->getNivel(),
            $pokemon->getId()
        ));
    }
     
    public function buscarPokemonPorId($id)
    {
        $sql = "SELECT * FROM pokemons WHERE id = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array($id));
        $dados = $stm->fetchAll();
        $pokemons = $this->mapear($dados);

        if(count($pokemons) > 0) {
            return $pokemons[0];
        }

        return null;
    }

    public function buscarTimePorId($id)
    {
        $sql = "SELECT * FROM pokemons WHERE id = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array($id));
        $dados = $stm->fetchAll();
        $pokemons = $this->mapear($dados);

        if(count($pokemons) > 0) {
            return $pokemons;
        }

        return null;
    }

    private function mapear(array $dados): array
    {

        $Pokemons = [];

        foreach ($dados as $d) {
            $pokemon = null;

            $pokemon = new Pokemon();
            $pokemon->setId($d['id']);
            $pokemon->setNome($d['nome']);
            $pokemon->setTipo($d['tipo']);
            $pokemon->setExperiencia($d['experiencia']);
            $pokemon->setAtaque($d['ataque']);
            $pokemon->setDefesa($d['defesa']);
            $pokemon->setPontosVida($d['pontos_vida']);
            $pokemon->setVelocidade($d['velocidade']);
            $pokemon->setNivel($d['nivel']);

            $Pokemons[] = $pokemon;
        }

        return $Pokemons;
    }
}

