<?php

require_once('modelo/Participantes.php');

class Equipe extends Participantes{
    private string $diretor;
    private string $carro;
    private string $cor;

   public function getNome(){
        return $this->nome;
    }
    public function getCargo(){
        return "E";
    }

    public function __toString(): string{
    return sprintf(
        "[Equipe] ID: %d | Nome: %s | Patrocínio: %s | Diretor: %s | Carro: %s | Cor: %s",
        $this->getId(),
        $this->getNome(),
        $this->getPatrocinio(),
        $this->getDiretor(),
        $this->getCarro(),
        $this->getCor()
    );
}




    //GETs SETs

    /**
     * Get the value of diretor
     */
    public function getDiretor(): string
    {
        return $this->diretor;
    }

    /**
     * Set the value of diretor
     */
    public function setDiretor(string $diretor): self
    {
        $this->diretor = $diretor;

        return $this;
    }

    /**
     * Get the value of carro
     */
    public function getCarro(): string
    {
        return $this->carro;
    }

    /**
     * Set the value of carro
     */
    public function setCarro(string $carro): self
    {
        $this->carro = $carro;

        return $this;
    }

    /**
     * Get the value of cor
     */
    public function getCor(): string
    {
        return $this->cor;
    }

    /**
     * Set the value of cor
     */
    public function setCor(string $cor): self
    {
        $this->cor = $cor;

        return $this;
    }
}