<?php

require_once 'Personagem.php';

class UsuarioMaldicao extends Personagem{

    private string $organizacao;
    private float $recompensaCabeca;
    private string $aliadoPrincipal;
    private string $taticaCombate;
    private int $historicoFugas;

    public function __construct(string $nome, string $tecnicaAmaldicoada, string $grau, int $energiaAmaldicoada, string $expansaoDominio, string $afilicao, string $organizacao, float $recompensaCabeca, string $aliadoPrincipal, string $taticaCombate, int $historicoFugas){
        parent::__construct($nome, $tecnicaAmaldicoada, $grau, $energiaAmaldicoada, $expansaoDominio, $afilicao);
        $this->organizacao = $organizacao;
        $this->recompensaCabeca = $recompensaCabeca;
        $this->aliadoPrincipal = $aliadoPrincipal;
        $this->taticaCombate = $taticaCombate;
        $this->historicoFugas = $historicoFugas;
    }

    public function getTipo(): string{
        return "Usuário de Maldição";
    }

    public function __toString(): string{
        return parent::__toString() . "Organização: " . $this->organizacao . "\n" .
        "Recompensa por Cabeça: " . $this->recompensaCabeca . "\n" .
        "Aliado Principal: " . $this->aliadoPrincipal . "\n" .
        "Tática de Combate: " . $this->taticaCombate . "\n" .
        "Histórico de Fugas: " . $this->historicoFugas . "\n" .
        "__________________________________________________________________\n";
    }


    /**
     * Get the value of organizacao
     *
     * @return  string
     */
    public function getOrganizacao()
    {
        return $this->organizacao;
    }

    /**
     * Set the value of organizacao
     *
     * @param  string  $organizacao
     *
     * @return  self
     */
    public function setOrganizacao( $organizacao)
    {
        $this->organizacao = $organizacao;

        return $this;
    }

    /**
     * Get the value of recompensaCabeca
     *
     * @return  float
     */
    public function getRecompensaCabeca()
    {
        return $this->recompensaCabeca;
    }

    /**
     * Set the value of recompensaCabeca
     *
     * @param  float  $recompensaCabeca
     *
     * @return  self
     */
    public function setRecompensaCabeca( $recompensaCabeca)
    {
        $this->recompensaCabeca = $recompensaCabeca;

        return $this;
    }

    /**
     * Get the value of aliadoPrincipal
     *
     * @return  string
     */
    public function getAliadoPrincipal()
    {
        return $this->aliadoPrincipal;
    }

    /**
     * Set the value of aliadoPrincipal
     *
     * @param  string  $aliadoPrincipal
     *
     * @return  self
     */
    public function setAliadoPrincipal( $aliadoPrincipal)
    {
        $this->aliadoPrincipal = $aliadoPrincipal;

        return $this;
    }

    /**
     * Get the value of taticaCombate
     *
     * @return  string
     */
    public function getTaticaCombate()
    {
        return $this->taticaCombate;
    }

    /**
     * Set the value of taticaCombate
     *
     * @param  string  $taticaCombate
     *
     * @return  self
     */
    public function setTaticaCombate( $taticaCombate)
    {
        $this->taticaCombate = $taticaCombate;

        return $this;
    }

    /**
     * Get the value of historicoFugas
     *
     * @return  int
     */
    public function getHistoricoFugas()
    {
        return $this->historicoFugas;
    }

    /**
     * Set the value of historicoFugas
     *
     * @param  int  $historicoFugas
     *
     * @return  self
     */
    public function setHistoricoFugas( $historicoFugas)
    {
        $this->historicoFugas = $historicoFugas;

        return $this;
    }
}