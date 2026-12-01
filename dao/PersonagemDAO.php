<?php

require_once 'modelo/UsuarioMaldicao.php';
require_once 'modelo/EspiritoAmaldicoado.php';
require_once 'modelo/Feiticeiro.php';
require_once 'modelo/Personagem.php';

class PersonagemDAO
{

    public function inserir(Personagem $personagem)
    {

        $sql = "INSERT INTO personagens (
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
}
