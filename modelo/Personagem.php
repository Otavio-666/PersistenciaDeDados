<?php

abstract class Personagem{

    protected int $id;
    protected string $nome;
    protected string $tecnicaAmaldicoada;
    protected string $grau;
    protected int $energiaAmaldicoada;
    protected string $expansaoDominio;
    protected string $afilicao;

    public function __construct(string $nome, string $tecnicaAmaldicoada, string $grau, int $energiaAmaldicoada, string $expansaoDominio, string $afilicao){
        $this->nome = $nome;
        $this->tecnicaAmaldicoada = $tecnicaAmaldicoada;
        $this->grau = $grau;
        $this->energiaAmaldicoada = $energiaAmaldicoada;
        $this->expansaoDominio = $expansaoDominio;
        $this->afilicao = $afilicao;
    }

    abstract public function getTipo(): string;

    public function __tostring(): string{
        return "ID: " . $this->id . "\n" .
        "Nome: " . $this->nome . "\n" .
        "Técnica Amaldiçoada: " . $this->tecnicaAmaldicoada . "\n" .
        "Grau: " . $this->grau . "\n" .
        "Energia Amaldiçoada: " . $this->energiaAmaldicoada . "\n" .
        "Expansão de Domínio: " . $this->expansaoDominio . "\n" .
        "Afiliação: " . $this->afilicao . "\n" . 
        "Tipo: " . $this->getTipo() . "\n";

    }

    /**
     * Get the value of nome
     *
     * @return  string
     */
    public function getNome()
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     *
     * @param  string  $nome
     *
     * @return  self
     */
    public function setNome( $nome)
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of tecnicaAmaldicoada
     *
     * @return  string
     */
    public function getTecnicaAmaldicoada()
    {
        return $this->tecnicaAmaldicoada;
    }

    /**
     * Set the value of tecnicaAmaldicoada
     *
     * @param  string  $tecnicaAmaldicoada
     *
     * @return  self
     */
    public function setTecnicaAmaldicoada( $tecnicaAmaldicoada)
    {
        $this->tecnicaAmaldicoada = $tecnicaAmaldicoada;

        return $this;
    }

    /**
     * Get the value of grau
     *
     * @return  string
     */
    public function getGrau()
    {
        return $this->grau;
    }

    /**
     * Set the value of grau
     *
     * @param  string  $grau
     *
     * @return  self
     */
    public function setGrau( $grau)
    {
        $this->grau = $grau;

        return $this;
    }

    /**
     * Get the value of energiaAmaldicoada
     *
     * @return  int
     */
    public function getEnergiaAmaldicoada()
    {
        return $this->energiaAmaldicoada;
    }

    /**
     * Set the value of energiaAmaldicoada
     *
     * @param  int  $energiaAmaldicoada
     *
     * @return  self
     */
    public function setEnergiaAmaldicoada( $energiaAmaldicoada)
    {
        $this->energiaAmaldicoada = $energiaAmaldicoada;

        return $this;
    }

    /**
     * Get the value of expansaoDominio
     *
     * @return  string
     */
    public function getExpansaoDominio()
    {
        return $this->expansaoDominio;
    }

    /**
     * Set the value of expansaoDominio
     *
     * @param  string  $expansaoDominio
     *
     * @return  self
     */
    public function setExpansaoDominio( $expansaoDominio)
    {
        $this->expansaoDominio = $expansaoDominio;

        return $this;
    }

    /**
     * Get the value of afilicao
     *
     * @return  string
     */
    public function getAfilicao()
    {
        return $this->afilicao;
    }

    /**
     * Set the value of afilicao
     *
     * @param  string  $afilicao
     *
     * @return  self
     */
    public function setAfilicao( $afilicao)
    {
        $this->afilicao = $afilicao;

        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}