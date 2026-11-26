<?php

class Pokemon
{

    protected $dono;
    protected $nome;
    protected $tipo;
    protected $experiencia;
    protected $ataque;
    protected $defesa;
    protected $pontosVida;
    protected $velocidade;
    protected $nivel;


    function batalha()
    {
        if (rand(1, 100) <= 50) {
            
            $this->experiencia += rand(10, 50);
            $this->aumentarNivel();
            global $dinhero;
            $dinhero += rand(100, 500);
            return "O pokemon " . $this->nome . " venceu a batalha!";
            

        } else {
            global $dinhero;
            $dinhero -= rand(100, 500);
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