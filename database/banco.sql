
CREATE DATABASE IF NOT EXISTS feiralivre
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE feiralivre;

-- Remove tabelas em ordem reversa das chaves estrangeiras para reimportação limpa
DROP TABLE IF EXISTS fotos;
DROP TABLE IF EXISTS produto;
DROP TABLE IF EXISTS tipoproduto;

-- ----------------------------------------------------------------------------
-- Tabela 1: tipoproduto (Categorias de produtos da feira)
-- ----------------------------------------------------------------------------
CREATE TABLE tipoproduto (
  codtipo INT NOT NULL AUTO_INCREMENT,
  nometipo VARCHAR(100) NOT NULL,
  PRIMARY KEY (codtipo),
  UNIQUE KEY uk_tipoproduto_nometipo (nometipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabela 2: produto (Itens da feira com estoque, preço e validade)
-- ON DELETE RESTRICT impede excluir categoria que ainda possua produtos
-- ----------------------------------------------------------------------------
CREATE TABLE produto (
  codproduto INT NOT NULL AUTO_INCREMENT,
  nomeproduto VARCHAR(150) NOT NULL,
  quantidade DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  valor DECIMAL(10,2) NOT NULL,
  datavencimento DATE NOT NULL,
  codtipofk INT NOT NULL,
  PRIMARY KEY (codproduto),
  KEY idx_produto_codtipofk (codtipofk),
  CONSTRAINT fk_produto_tipoproduto
    FOREIGN KEY (codtipofk)
    REFERENCES tipoproduto (codtipo)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT chk_produto_quantidade CHECK (quantidade >= 0),
  CONSTRAINT chk_produto_valor CHECK (valor >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabela 3: fotos (Galeria com múltiplas fotos por produto - Relação 1:N)
-- ON DELETE CASCADE remove automaticamente as fotos ao excluir um produto
-- ----------------------------------------------------------------------------
CREATE TABLE fotos (
  codfoto INT NOT NULL AUTO_INCREMENT,
  descricao VARCHAR(255) DEFAULT NULL,
  caminhofoto VARCHAR(255) NOT NULL,
  codprodutofk INT NOT NULL,
  PRIMARY KEY (codfoto),
  KEY idx_fotos_codprodutofk (codprodutofk),
  CONSTRAINT fk_fotos_produto
    FOREIGN KEY (codprodutofk)
    REFERENCES produto (codproduto)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Dados iniciais de exemplo (categorias e produtos sem fotos artificiais)
-- ----------------------------------------------------------------------------
INSERT INTO tipoproduto (codtipo, nometipo) VALUES
  (1, 'Frutas'),
  (2, 'Verduras'),
  (3, 'Legumes'),
  (4, 'Laticínios'),
  (5, 'Temperos');

INSERT INTO produto (codproduto, nomeproduto, quantidade, valor, datavencimento, codtipofk) VALUES
  (1, 'Tomate Italiano (kg)', 25.50, 8.90, DATE_ADD(CURDATE(), INTERVAL 12 DAY), 3),
  (2, 'Banana Nanica (dúzia)', 18.00, 6.50, DATE_ADD(CURDATE(), INTERVAL 4 DAY), 1),
  (3, 'Queijo Minas Frescal (un)', 8.00, 28.00, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 4),
  (4, 'Alface Crespa (maço)', 30.00, 4.00, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 2);
