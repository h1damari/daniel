<?php

require_once('modelo/Participantes.php');

class Piloto extends Participantes{
    private string $nroPiloto;
    private string $idade;
    private string $nacionalidade;

    public function getNome(){
        return $this->nome;
    }

    public function getCargo(){
        return "P";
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

   } 