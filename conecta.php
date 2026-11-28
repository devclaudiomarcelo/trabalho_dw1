<?php
// ============================================================================
// Camada de Conexão e Infraestrutura (conecta.php)
// Conexão centralizada com MySQL/MariaDB do XAMPP + auto-criação das tabelas
// ============================================================================

date_default_timezone_set('America/Sao_Paulo');

$host = '127.0.0.1';
$usuario = 'root';
$senha = '';
$banco = 'feiralivre';

$conexao = mysqli_connect($host, $usuario, $senha);

if (!$conexao) {
    die('Falha na conexão com o servidor MySQL do XAMPP: ' . mysqli_connect_error());
}

mysqli_set_charset($conexao, 'utf8mb4');

// Garante que o banco de dados e as tabelas existam automaticamente na 1ª execução
mysqli_query(
    $conexao,
    "CREATE DATABASE IF NOT EXISTS `{$banco}` DEFAULT CHARACTER SET utf8mb4 DEFAULT COLLATE utf8mb4_unicode_ci"
);
mysqli_select_db($conexao, $banco);

mysqli_query($conexao, "CREATE TABLE IF NOT EXISTS tipoproduto (
    codtipo INT NOT NULL AUTO_INCREMENT,
    nometipo VARCHAR(100) NOT NULL,
    PRIMARY KEY (codtipo),
    UNIQUE KEY uk_tipoproduto_nometipo (nometipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conexao, "CREATE TABLE IF NOT EXISTS produto (
    codproduto INT NOT NULL AUTO_INCREMENT,
    nomeproduto VARCHAR(150) NOT NULL,
    quantidade DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    valor DECIMAL(10,2) NOT NULL,
    datavencimento DATE NOT NULL,
    codtipofk INT NOT NULL,
    PRIMARY KEY (codproduto),
    KEY idx_produto_codtipofk (codtipofk),
    CONSTRAINT fk_produto_tipoproduto
        FOREIGN KEY (codtipofk) REFERENCES tipoproduto (codtipo)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conexao, "CREATE TABLE IF NOT EXISTS fotos (
    codfoto INT NOT NULL AUTO_INCREMENT,
    descricao VARCHAR(255) DEFAULT NULL,
    caminhofoto VARCHAR(255) NOT NULL,
    codprodutofk INT NOT NULL,
    PRIMARY KEY (codfoto),
    KEY idx_fotos_codprodutofk (codprodutofk),
    CONSTRAINT fk_fotos_produto
        FOREIGN KEY (codprodutofk) REFERENCES produto (codproduto)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
?>
