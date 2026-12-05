<?php

require_once 'modelo/UsuarioMaldicao.php';
require_once 'modelo/EspiritoAmaldicoado.php';
require_once 'modelo/Feiticeiro.php';
require_once 'modelo/Personagem.php';

class PersonagemDAO
{

    public function inserir(Personagem $personagem)
    {

        $sql = "INSERT INTO personagen (
            tipo, nome, tecnica_amaldicoada, grau, energia_amaldicoada, expansao_dominio, afilicao,
            escola, dominio_simples, energia_reversa, ferramenta_amaldicoada, missoes_concluidas,
            organizacao, recompensa_cabeca, aliado_principal, tatica_combate, historico_fugas,
            tipo_maldicao, manifestacao, nucleo_ativo, nive_agressividade, habilidade_inata
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $conexao = Conexao::getConexao();
        $stmt = $conexao->prepare($sql);

        // campos comuns a todos (vindos de Personagem)
        $base = array(
            $personagem->getTipo(),
            $personagem->getNome(),
            $personagem->getTecnicaAmaldicoada(),
            $personagem->getGrau(),
            $personagem->getEnergiaAmaldicoada(),
            $personagem->getExpansaoDominio(),
            $personagem->getAfilicao()
        );

        if ($personagem instanceof Feiticeiro) {
            $stmt->execute(array_merge(
                $base,
                array(
                    $personagem->getEscola(),
                    (int) $personagem->isDominioSimples(),
                    (int) $personagem->isEnergiaReversa(),
                    $personagem->getFerramentaAmaldicoada(),
                    $personagem->getMissoesConcluidas()
                ),
                array_fill(0, 10, null) // usuário de maldição (5) + espírito (5)
            ));
        } else if ($personagem instanceof UsuarioMaldicao) {
            $stmt->execute(array_merge(
                $base,
                array_fill(0, 5, null), // feiticeiro
                array(
                    $personagem->getOrganizacao(),
                    $personagem->getRecompensaCabeca(),
                    $personagem->getAliadoPrincipal(),
                    $personagem->getTaticaCombate(),
                    $personagem->getHistoricoFugas()
                ),
                array_fill(0, 5, null) // espírito
            ));
        } else if ($personagem instanceof EspiritoAmaldicoado) {
            $stmt->execute(array_merge(
                $base,
                array_fill(0, 10, null), // feiticeiro (5) + usuário de maldição (5)
                array(
                    $personagem->getTipoMaldicao(),
                    $personagem->getManifestacao(),
                    (int) $personagem->isNucleoAtivo(),
                    $personagem->getNiveAgressividade(),
                    $personagem->getHabilidadeInata()
                )
            ));
        }
    }

    public function listar() 
    {
        $sql = "SELECT * FROM personagen";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $clientes = $this->mapear($dados);
        return $clientes;
    }

    public function buscarPorId(int $id)
    {
         $sql = "SELECT * FROM personagen WHERE id = " . $id;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        if(count($dados) == 0)
            return null;

        $clientes = $this->mapear($dados);
        return $clientes[0];
    }

    public function excluir(int $id)
    {
        $sql = "DELETE FROM personagen WHERE id = " . $id;
        $conexao = Conexao::getConexao();
        $stmt = $conexao->prepare($sql);
        $stmt->execute();
    }

    private function mapear(array $dados): array
    {
        $personagens = [];

        foreach ($dados as $d) {
            $tipo = $d['tipo'];
            $personagem = null;

            if ($tipo === 'Feiticeiro') {
                $personagem = new Feiticeiro(
                    (string) $d['nome'],
                    (string) $d['tecnica_amaldicoada'],
                    (string) $d['grau'],
                    (int) $d['energia_amaldicoada'],
                    (string) $d['expansao_dominio'],
                    (string) $d['afilicao'],
                    (string) $d['escola'],
                    (bool) $d['dominio_simples'],
                    (bool) $d['energia_reversa'],
                    (string) $d['ferramenta_amaldicoada'],
                    (int) $d['missoes_concluidas']
                );
            } elseif ($tipo === 'Usuário de Maldição') {
                $personagem = new UsuarioMaldicao(
                    (string) $d['nome'],
                    (string) $d['tecnica_amaldicoada'],
                    (string) $d['grau'],
                    (int) $d['energia_amaldicoada'],
                    (string) $d['expansao_dominio'],
                    (string) $d['afilicao'],
                    (string) $d['organizacao'],
                    (float) $d['recompensa_cabeca'],
                    (string) $d['aliado_principal'],
                    (string) $d['tatica_combate'],
                    (int) $d['historico_fugas']
                );
            } elseif ($tipo === 'Espírito Amaldiçoado') {
                $personagem = new EspiritoAmaldicoado(
                    (string) $d['nome'],
                    (string) $d['tecnica_amaldicoada'],
                    (string) $d['grau'],
                    (int) $d['energia_amaldicoada'],
                    (string) $d['expansao_dominio'],
                    (string) $d['afilicao'],
                    (string) $d['tipo_maldicao'],
                    (string) $d['manifestacao'],
                    (bool) $d['nucleo_ativo'],
                    (int) $d['nive_agressividade'],
                    (string) $d['habilidade_inata']
                );
            } else {
                continue;
            }

            if (isset($d['id']) && method_exists($personagem, 'setId')) {
                $personagem->setId((int) $d['id']);
            }

            $personagens[] = $personagem;
        }

        return $personagens;
    }
}
