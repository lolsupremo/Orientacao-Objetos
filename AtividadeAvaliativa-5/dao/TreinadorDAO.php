<?php

require_once 'modelo/Treinador.php';
require_once 'util/Conexao.php';

class TreinadorDAO
{
    public function inserir(Treinador $treinador)
    {
        $sql = "INSERT INTO treinador
            (nome, dinheiro, ginasios_vencidos, pokemon_1_id, pokemon_2_id, pokemon_3_id,
             pokemon_4_id, pokemon_5_id, pokemon_6_id)
            VALUES (?, ?, ?, NULL, NULL, NULL, NULL, NULL, NULL)";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array(
            $treinador->getNome(),
            $treinador->getDinheiro(),
            implode(',', $treinador->getGinasiosVencidos())
        ));
        $treinador->setId((int) $conexao->lastInsertId());
        return $treinador->getId();
    }

    public function atualizar(Treinador $treinador)
    {
        $sql = "UPDATE treinador SET nome = ?, dinheiro = ?, ginasios_vencidos = ?,
            pokemon_1_id = ?, pokemon_2_id = ?, pokemon_3_id = ?, pokemon_4_id = ?,
            pokemon_5_id = ?, pokemon_6_id = ? WHERE id = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        return $stm->execute(array(
            $treinador->getNome(),
            $treinador->getDinheiro(),
            implode(',', $treinador->getGinasiosVencidos()),
            $treinador->getPokemon1Id(),
            $treinador->getPokemon2Id(),
            $treinador->getPokemon3Id(),
            $treinador->getPokemon4Id(),
            $treinador->getPokemon5Id(),
            $treinador->getPokemon6Id(),
            $treinador->getId()
        ));
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM treinador WHERE id = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array($id));
        $dados = $stm->fetch();
        return $dados ? $this->mapear($dados) : null;
    }

    public function buscarPorNome($nome)
    {
        $sql = "SELECT * FROM treinador WHERE nome = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array($nome));
        $dados = $stm->fetch();
        return $dados ? $this->mapear($dados) : null;
    }

    private function mapear(array $dados)
    {
        $treinador = new Treinador($dados['nome'], $dados['pokemon_1_id']);
        $treinador->setId($dados['id']);
        $treinador->setDinheiro($dados['dinheiro']);

        $ginasios = $dados['ginasios_vencidos'] !== ''
            ? explode(',', $dados['ginasios_vencidos'])
            : [];
        $treinador->setGinasiosVencidos($ginasios);

        $treinador->setPokemon2Id($dados['pokemon_2_id']);
        $treinador->setPokemon3Id($dados['pokemon_3_id']);
        $treinador->setPokemon4Id($dados['pokemon_4_id']);
        $treinador->setPokemon5Id($dados['pokemon_5_id']);
        $treinador->setPokemon6Id($dados['pokemon_6_id']);
        return $treinador;
    }
}
