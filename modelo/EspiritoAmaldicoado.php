<?php

require_once 'Personagem.php';

class EspiritoAmaldicoado extends Personagem{

    private string $tipoMaldicao;
    private string $manifestacao;
    private bool $nucleoAtivo;
    private int $niveAgressividade;
    private string $habilidadeInata;

    public function __construct(string $nome, string $tecnicaAmaldicoada, string $grau, int $energiaAmaldicoada, string $expansaoDominio, string $afilicao, string $tipoMaldicao, string $manifestacao, bool $nucleoAtivo, int $niveAgressividade, string $habilidadeInata){
        parent::__construct($nome, $tecnicaAmaldicoada, $grau, $energiaAmaldicoada, $expansaoDominio, $afilicao);
        $this->tipoMaldicao = $tipoMaldicao;
        $this->manifestacao = $manifestacao;
        $this->nucleoAtivo = $nucleoAtivo;
        $this->niveAgressividade = $niveAgressividade;
        $this->habilidadeInata = $habilidadeInata;
    }

    public function getTipo(): string{
        return "Espírito Amaldiçoado";
    }

    public function __tostring(): string{
        return parent::__tostring() . "Tipo de Maldição: " . $this->tipoMaldicao . "\n" .
        "Manifestação: " . $this->manifestacao . "\n" .
        "Núcleo Ativo: " . ($this->nucleoAtivo ? "Sim" : "Não") . "\n" .
        "Nível de Agressividade: " . $this->niveAgressividade . "\n" .
        "Habilidade Inata: " . $this->habilidadeInata . "\n" .
        "__________________________________________________________________\n";
    }

    

    /**
     * Get the value of tipoMaldicao
     *
     * @return  string
     */
    public function getTipoMaldicao()
    {
        return $this->tipoMaldicao;
    }

    /**
     * Set the value of tipoMaldicao
     *
     * @param  string  $tipoMaldicao
     *
     * @return  self
     */
    public function setTipoMaldicao( $tipoMaldicao)
    {
        $this->tipoMaldicao = $tipoMaldicao;

        return $this;
    }

    /**
     * Get the value of manifestacao
     *
     * @return  string
     */
    public function getManifestacao()
    {
        return $this->manifestacao;
    }

    /**
     * Set the value of manifestacao
     *
     * @param  string  $manifestacao
     *
     * @return  self
     */
    public function setManifestacao( $manifestacao)
    {
        $this->manifestacao = $manifestacao;

        return $this;
    }

    /**
     * Get the value of nucleoAtivo
     *
     * @return  bool
     */
    public function isNucleoAtivo()
    {
        return $this->nucleoAtivo;
    }

    /**
     * Set the value of nucleoAtivo
     *
     * @param  bool  $nucleoAtivo
     *
     * @return  self
     */
    public function setNucleoAtivo( $nucleoAtivo)
    {
        $this->nucleoAtivo = $nucleoAtivo;

        return $this;
    }

    /**
     * Get the value of niveAgressividade
     *
     * @return  int
     */
    public function getNiveAgressividade()
    {
        return $this->niveAgressividade;
    }

    /**
     * Set the value of niveAgressividade
     *
     * @param  int  $niveAgressividade
     *
     * @return  self
     */
    public function setNiveAgressividade( $niveAgressividade)
    {
        $this->niveAgressividade = $niveAgressividade;

        return $this;
    }

    /**
     * Get the value of habilidadeInata
     *
     * @return  string
     */
    public function getHabilidadeInata()
    {
        return $this->habilidadeInata;
    }

    /**
     * Set the value of habilidadeInata
     *
     * @param  string  $habilidadeInata
     *
     * @return  self
     */
    public function setHabilidadeInata( $habilidadeInata)
    {
        $this->habilidadeInata = $habilidadeInata;

        return $this;
    }
}