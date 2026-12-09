<?php

abstract class Participantes{
    protected int $id;
    protected string $nome;
    protected string $patrocinio;

    public abstract function getNome();
    public abstract function getCargo();

    
    //GETs SETs

    /**
     * Get the value of id
     */
    public function getId(): int
    {
        return $this->id;   
    }

    /**
     * Set the value of id
     */
    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Set the value of nome
     */
    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of patrocinio
     */
    public function getPatrocinio(): string
    {
        return $this->patrocinio;
    }

    /**
     * Set the value of patrocinio
     */
    public function setPatrocinio(string $patrocinio): self
    {
        $this->patrocinio = $patrocinio;

        return $this;
    }
}