<?php

require_once 'modelo/Pokemon.php';
require_once 'util/Conexao.php';

class PokemonDAO
{
    public function inserir(Pokemon $pokemon)
    {
        $sql = "INSERT INTO pokemons
            (dono_id, nome, tipo, experiencia, ataque, defesa, pontos_vida, velocidade, nivel)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array(
            $pokemon->getIdTreinador(),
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
        $sql = "UPDATE pokemons SET dono_id = ?, nome = ?, tipo = ?, experiencia = ?, ataque = ?,
            defesa = ?, pontos_vida = ?, velocidade = ?, nivel = ? WHERE id = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        return $stm->execute(array(
            $pokemon->getIdTreinador(),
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
        return $pokemons ? $pokemons[0] : null;
    }

    public function buscarPorTreinador($donoId)
    {
        $sql = "SELECT * FROM pokemons WHERE dono_id = $donoId";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $pokemons = $stm->fetchAll();
        return $this->mapear($pokemons);
        return null;
    }

    private function mapear(array $dados): array
    {

        $Pokemons = [];

        foreach ($dados as $d) {
            $pokemon = null;

            $pokemon = new Pokemon();
            $pokemon->setId($d['id']);
            $pokemon->setIdTreinador($d['dono_id']);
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

