<?php

require_once('Participantes.php');

class Piloto extends Participantes{
    private string $nroPiloto;
    private string $idade;
    private string $nacionalidade;
    private int $pontos;

    public function getNome(){
        return $this->nome;
    }

    public function getCargo(){
        return "P";
    }

    public function disputarCorrida(ParticipantesDAO $participantesDAO){
            sleep(1); echo "."; sleep(1); echo "."; sleep(1); echo "."; sleep(1) . "\n";
            return $participantesDAO->adicionarPontoPiloto($this->getId());
        }

    public function __toString(): string{
        return sprintf(
            "[Piloto] ID: %d | Nome: %s | Nº: %d | Idade: %d | Nacionalidade: %s | Pontos: %d | Patrocínio: %s",
            $this->getId(),
            $this->getNome(),
            $this->getNroPiloto(),
            $this->getIdade(),
            $this->getNacionalidade(),
            $this->getPontos(),
            $this->getPatrocinio()
    );
}    
   



    //GETs SETs


    /**
     * Get the value of nroPiloto
     */
    public function getNroPiloto(): string
    {
        return $this->nroPiloto;
    }

    /**
     * Set the value of nroPiloto
     */
    public function setNroPiloto(string $nroPiloto): self
    {
        $this->nroPiloto = $nroPiloto;

        return $this;
    }

    /**
     * Get the value of idade
     */
    public function getIdade(): string
    {
        return $this->idade;
    }

    /**
     * Set the value of idade
     */
    public function setIdade(string $idade): self
    {
        $this->idade = $idade;

        return $this;
    }

    /**
     * Get the value of nacionalidade
     */
    public function getNacionalidade(): string
    {
        return $this->nacionalidade;
    }

    /**
     * Set the value of nacionalidade
     */
    public function setNacionalidade(string $nacionalidade): self
    {
        $this->nacionalidade = $nacionalidade;

        return $this;
    }

    public function getPontos(): int
    {
        return $this->pontos;
    }

    public function setPontos(int $pontos): self
    {
        $this->pontos = $pontos;

        return $this;
    }

 
} 