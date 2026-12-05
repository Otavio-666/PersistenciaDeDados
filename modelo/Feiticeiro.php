<?php

require_once 'Personagem.php';

class Feiticeiro extends Personagem{

    private string $escola;
    private bool $dominioSimples;
    private bool $energiaReversa;
    private string $ferramentaAmaldicoada;
    private int $missoesConcluidas;

    public function __construct(string $nome, string $tecnicaAmaldicoada, string $grau, int $energiaAmaldicoada, string $expansaoDominio, string $afilicao, string $escola, bool $dominioSimples, bool $energiaReversa, string $ferramentaAmaldicoada, int $missoesConcluidas){
        parent::__construct($nome, $tecnicaAmaldicoada, $grau, $energiaAmaldicoada, $expansaoDominio, $afilicao);
        $this->escola = $escola;
        $this->dominioSimples = $dominioSimples;
        $this->energiaReversa = $energiaReversa;
        $this->ferramentaAmaldicoada = $ferramentaAmaldicoada;
        $this->missoesConcluidas = $missoesConcluidas;
    }

    public function getTipo(): string{
        return "Feiticeiro";
    }

    public function __toString(): string{
        return parent::__toString() . "Escola: " . $this->escola . "\n" .
        "Domínio Simples: " . ($this->dominioSimples ? "Sim" : "Não") . "\n" .
        "Energia Reversa: " . ($this->energiaReversa ? "Sim" : "Não") . "\n" .
        "Ferramenta Amaldiçoada: " . $this->ferramentaAmaldicoada . "\n" .
        "Missões Concluídas: " . $this->missoesConcluidas . "\n" . 
        "__________________________________________________________________\n";
    }


    /**
     * Get the value of escola
     *
     * @return  string
     */
    public function getEscola()
    {
        return $this->escola;
    }

    /**
     * Set the value of escola
     *
     * @param  string  $escola
     *
     * @return  self
     */
    public function setEscola( $escola)
    {
        $this->escola = $escola;

        return $this;
    }

    /**
     * Get the value of dominioSimples
     *
     * @return  bool
     */
    public function isDominioSimples()
    {
        return $this->dominioSimples;
    }

    /**
     * Set the value of dominioSimples
     *
     * @param  bool  $dominioSimples
     *
     * @return  self
     */
    public function setDominioSimples( $dominioSimples)
    {
        $this->dominioSimples = $dominioSimples;

        return $this;
    }

    /**
     * Get the value of energiaReversa
     *
     * @return  bool
     */
    public function isEnergiaReversa()
    {
        return $this->energiaReversa;
    }

    /**
     * Set the value of energiaReversa
     *
     * @param  bool  $energiaReversa
     *
     * @return  self
     */
    public function setEnergiaReversa( $energiaReversa)
    {
        $this->energiaReversa = $energiaReversa;

        return $this;
    }

    /**
     * Get the value of ferramentaAmaldicoada
     *
     * @return  string
     */
    public function getFerramentaAmaldicoada()
    {
        return $this->ferramentaAmaldicoada;
    }

    /**
     * Set the value of ferramentaAmaldicoada
     *
     * @param  string  $ferramentaAmaldicoada
     *
     * @return  self
     */
    public function setFerramentaAmaldicoada( $ferramentaAmaldicoada)
    {
        $this->ferramentaAmaldicoada = $ferramentaAmaldicoada;

        return $this;
    }

    /**
     * Get the value of missoesConcluidas
     *
     * @return  int
     */
    public function getMissoesConcluidas()
    {
        return $this->missoesConcluidas;
    }

    /**
     * Set the value of missoesConcluidas
     *
     * @param  int  $missoesConcluidas
     *
     * @return  self
     */
    public function setMissoesConcluidas( $missoesConcluidas)
    {
        $this->missoesConcluidas = $missoesConcluidas;

        return $this;
    }
}