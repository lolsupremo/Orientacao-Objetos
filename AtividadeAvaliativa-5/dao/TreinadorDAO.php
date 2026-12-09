<?php

require_once 'modelo/Treinador.php';
require_once 'util/Conexao.php';
require_once 'dao/PokemonDAO.php';

class TreinadorDAO
{
    public function inserir(Treinador $treinador)
    {
        $sql = "INSERT INTO treinador
            (nome, dinheiro, pokemon_1_id, pokemon_2_id, pokemon_3_id,
             pokemon_4_id, pokemon_5_id, pokemon_6_id)
            VALUES (?, ?, NULL, NULL, NULL, NULL, NULL, NULL)";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array(
            $treinador->getNome(),
            $treinador->getDinheiro(),
        ));
        $treinador->setId((int) $conexao->lastInsertId());
        return $treinador;
    }

    public function atualizar(Treinador $treinador)
    {
        $sql = "UPDATE treinador SET nome = ?, dinheiro = ?,
            pokemon_1_id = ?, pokemon_2_id = ?, pokemon_3_id = ?, pokemon_4_id = ?,
            pokemon_5_id = ?, pokemon_6_id = ? WHERE id = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        return $stm->execute(array(
            $treinador->getNome(),
            $treinador->getDinheiro(),
            $treinador->getPokemon1() ? $treinador->getPokemon1()->getId() : null,
            $treinador->getPokemon2() ? $treinador->getPokemon2()->getId() : null,
            $treinador->getPokemon3() ? $treinador->getPokemon3()->getId() : null,
            $treinador->getPokemon4() ? $treinador->getPokemon4()->getId() : null,
            $treinador->getPokemon5() ? $treinador->getPokemon5()->getId() : null,
            $treinador->getPokemon6() ? $treinador->getPokemon6()->getId() : null,
            $treinador->getId()
        ));
    }

    public function ListarTreinadores () {

        $sql = "SELECT * FROM treinador";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();
        
        return $this->mapear($dados);
        

    }


    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM treinador WHERE id = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute($id);
        $dados = $stm->fetch();

        return $this->mapear($dados);
    }

    public function buscarPorNome($nome)
    {
        $sql = "SELECT * FROM treinador WHERE nome = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array($nome));
        $dados = $stm->fetchAll();

        return $this->mapear($dados);
    }

    private function mapear(array $dados)
    {
        $treinadores = [];
        $pokemonDAO = new PokemonDAO();
        foreach ($dados as $d) {
            $treinador = new Treinador($d['nome']);
            $treinador->setId($d['id']);
            $treinador->setDinheiro($d['dinheiro']);
            $treinador->setPokemon1($pokemonDAO->buscarPokemonPorId($d['pokemon_1_id'])); 
            $treinador->setPokemon2($pokemonDAO->buscarPokemonPorId($d['pokemon_2_id']));
            $treinador->setPokemon3($pokemonDAO->buscarPokemonPorId($d['pokemon_3_id']));
            $treinador->setPokemon4($pokemonDAO->buscarPokemonPorId($d['pokemon_4_id']));
            $treinador->setPokemon5($pokemonDAO->buscarPokemonPorId($d['pokemon_5_id']));
            $treinador->setPokemon6($pokemonDAO->buscarPokemonPorId($d['pokemon_6_id']));
            $treinadores[] = $treinador;
        }
        
        return $treinadores;
    }
}
