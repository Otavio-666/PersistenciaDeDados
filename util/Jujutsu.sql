CREATE DATABASE IF NOT EXISTS Jujutsu;
use Jujutsu;

CREATE TABLE personagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50) NOT NULL,
    nome VARCHAR(100) NOT NULL,
    tecnica_amaldicoada VARCHAR(150) NOT NULL,
    grau VARCHAR(50) NOT NULL,
    energia_amaldicoada INT NOT NULL,
    expansao_dominio VARCHAR(150) NOT NULL,
    afilicao VARCHAR(150) NOT NULL,
    -- Feiticeiro
    escola VARCHAR(150) NULL,
    dominio_simples TINYINT(1) NULL,
    energia_reversa TINYINT(1) NULL,
    ferramenta_amaldicoada VARCHAR(150) NULL,
    missoes_concluidas INT NULL,
    -- Usuário de Maldição
    organizacao VARCHAR(150) NULL,
    recompensa_cabeca DECIMAL(15,2) NULL,
    aliado_principal VARCHAR(100) NULL,
    tatica_combate VARCHAR(255) NULL,
    historico_fugas INT NULL,
    -- Espírito Amaldiçoado
    tipo_maldicao VARCHAR(150) NULL,
    manifestacao VARCHAR(255) NULL,
    nucleo_ativo TINYINT(1) NULL,
    nive_agressividade INT NULL,
    habilidade_inata VARCHAR(255) NULL
);