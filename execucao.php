<?php

require_once 'modelo/UsuarioMaldicao.php';
require_once 'modelo/EspiritoAmaldicoado.php';
require_once 'modelo/Feiticeiro.php';
require_once 'modelo/Personagem.php';
require_once 'dao/PersonagemDAO.php';

require_once("util/Conexao.php");

$conexao = Conexao::getConexao();
/*
print_r($conexao);
exit;
*/

$clienteDAO = new PersonagemDAO();

do {

    echo "Menu Jujutsu:\n";
    echo "1 - Cadastrar Usuario de Maldição\n";
    echo "2 - Cadastrar Espirito Amaldicoado\n";
    echo "3 - Cadastrar Feiticeiro\n";
    echo "4 - Listar Personagens\n";
    echo "5 - Buscar Personagem\n";
    echo "6 - Excluir Personagem\n";
    echo "0 - Sair\n";

    $opcao = readline("Escolha uma opção: ");

    switch ($opcao) {
        case 1:

            system("clear");
            echo "Cadastro de Usuario de Maldição\n";
            $UsuarioMaldicao = new UsuarioMaldicao(
                readline("Nome: "),
                readline("Técnica Amaldiçoada: "),
                readline("Grau: "),
                (int)readline("Energia Amaldiçoada: "),
                readline("Expansão de Domínio: "),
                readline("Afiliação: "),
                readline("Organização: "),
                (float)readline("Recompensa de Cabeça: "),
                readline("Aliado Principal: "),
                readline("Tática de Combate: "),
                (int)readline("Histórico de Fugas: ")
            );

            $clienteDAO->inserir($UsuarioMaldicao);
            system("clear");
            readline("Pressione Enter para continuar...");
            break;

        case 2:
            system("clear");
            echo "Cadastro de Espirito Amaldicoado\n";
            $EspiritoAmaldicoado = new EspiritoAmaldicoado(
                readline("Nome: "),
                readline("Técnica Amaldiçoada: "),
                readline("Grau: "),
                (int)readline("Energia Amaldiçoada: "),
                readline("Expansão de Domínio: "),
                readline("Afiliação: "),
                readline("Tipo de Maldição: "),
                readline("Manifestação: "),
                (bool)readline("Núcleo Ativo (1 para sim, 0 para não): "),
                (int)readline("Nível de Agressividade: "),
                readline("Habilidade Inata: ")
            );

            $clienteDAO->inserir($EspiritoAmaldicoado);
            system("clear");
            readline("Pressione Enter para continuar...");
            break;

        case 3:
            system("clear");
            echo "Cadastro de Feiticeiro\n";
            $Feiticeiro = new Feiticeiro(
                readline("Nome: "),
                readline("Técnica Amaldiçoada: "),
                readline("Grau: "),
                (int)readline("Energia Amaldiçoada: "),
                readline("Expansão de Domínio: "),
                readline("Afiliação: "),
                readline("Escola: "),
                (bool)readline("Domínio Simples (1 para sim, 0 para não): "),
                (bool)readline("Energia Reversa (1 para sim, 0 para não): "),
                readline("Ferramenta Amaldiçoada: "),
                (int)readline("Missões Concluídas: ")
            );

            $clienteDAO->inserir($Feiticeiro);
            system("clear");
            readline("Pressione Enter para continuar...");
            break; 

        case 0:
            system("clear");
            echo "Saindo...\n";
            exit;
        default:
            # code...
            break;
    }
} while (true);
