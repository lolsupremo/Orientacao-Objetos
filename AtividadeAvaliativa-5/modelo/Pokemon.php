<?php

class Pokemon
{

    private $id;
    private $id_treinador;
    private $nome;
    private $tipo;
    private $experiencia;
    private $ataque;
    private $defesa;
    private $pontosVida;
    private $velocidade;
    private $nivel;

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getIdTreinador()
    {
        return $this->id_treinador;
    }

    public function setIdTreinador($id_treinador)
    {
        $this->id_treinador = $id_treinador;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function getExperiencia()
    {
        return $this->experiencia;
    }

    public function setExperiencia($experiencia)
    {
        $this->experiencia = $experiencia;
    }

    public function getAtaque()
    {
        return $this->ataque;
    }

    public function setAtaque($ataque)
    {
        $this->ataque = $ataque;
    }

    public function getDefesa()
    {
        return $this->defesa;
    }

    public function setDefesa($defesa)
    {
        $this->defesa = $defesa;
    }

    public function getPontosVida()
    {
        return $this->pontosVida;
    }

    public function setPontosVida($pontosVida)
    {
        $this->pontosVida = $pontosVida;
    }

    public function getVelocidade()
    {
        return $this->velocidade;
    }

    public function setVelocidade($velocidade)
    {
        $this->velocidade = $velocidade;
    }

    public function getNivel()
    {
        return $this->nivel;
    }

    public function setNivel($nivel)
    {
        $this->nivel = $nivel;
    }


    function batalha()
    {
        if (rand(1, 100) <= 50) {
            
            $this->experiencia += rand(10, 50);
            $this->aumentarNivel();

            return "O pokemon " . $this->nome . " venceu a batalha!";
            

        } else {

            return "O pokemon " . $this->nome . " perdeu a batalha!";
           
        }
    } 
    function aumentarstatus()
    {
        $this->ataque += rand(1, 3);
        $this->defesa += rand(1, 3);
        $this->pontosVida += rand(1, 5);
        $this->velocidade += rand(1, 2);
    }
    function aumentarNivel()
    {
        if ($this->nivel <= 100) {
            if ($this->experiencia >= 100) {
                $this->nivel += 1;
                $this->experiencia -= 100;
                $this->aumentarstatus();
            }
        }
    }
   
}