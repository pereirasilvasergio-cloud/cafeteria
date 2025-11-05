-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 04/11/2025 às 12:00
-- Versão do servidor: 8.3.0
-- Versão do PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `projetofinal`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cliente`
--

DROP TABLE IF EXISTS `cliente`;
CREATE TABLE IF NOT EXISTS `cliente` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` int NOT NULL,
  `nome` varchar(50) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `datanascimento` date NOT NULL,
  `foto` longblob,
  `email` varchar(45) NOT NULL,
  `pontos_fidelidade` int DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Despejando dados para a tabela `cliente`
--

INSERT INTO `cliente` (`id`, `codigo`, `nome`, `telefone`, `datanascimento`, `foto`, `email`, `pontos_fidelidade`) VALUES
(1, 1, 'Cliente Balcão', '(00) 0000-0000', '2000-01-01', NULL, 'balcao@cafe.com', 0),
(2, 2, 'Ronye Peterson', '(45) 9928-2922', '2000-12-19', NULL, 'ronye@cafe.com', 10);  -- Exemplo com pontos

-- --------------------------------------------------------

--
-- Estrutura para tabela `itempedido`
--

DROP TABLE IF EXISTS `itempedido`;
CREATE TABLE IF NOT EXISTS `itempedido` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `idpedido` bigint NOT NULL,
  `idproduto` bigint NOT NULL,
  `qtd` double(10,2) NOT NULL,
  `valorunitario` double(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idPedido` (`idpedido`),
  KEY `idProduto` (`idproduto`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido`
--

DROP TABLE IF EXISTS `pedido`;
CREATE TABLE IF NOT EXISTS `pedido` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `datapedido` date NOT NULL,
  `idcliente` bigint NOT NULL,
  `valortotalpedido` double(10,2) NOT NULL,
  `idusuario` bigint NOT NULL,
  `status` varchar(50) DEFAULT NULL,
  `metododepagamento` varchar(85) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idUsuario` (`idusuario`),
  KEY `idCliente` (`idcliente`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto`
--

DROP TABLE IF EXISTS `produto`;
CREATE TABLE IF NOT EXISTS `produto` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(15) NOT NULL,
  `descricao` varchar(50) NOT NULL,
  `unidademedida` varchar(5) NOT NULL,
  `qtd` double(10,2) NOT NULL,
  `valorunitario` double(10,2) NOT NULL,
  `caminhoImagem` varchar(255) NOT NULL,
  `codigodebarra` varchar(20) DEFAULT NULL,
  `categoria` varchar(100) NOT NULL,
  `insumos` varchar(255) DEFAULT NULL,
  `desconto` double(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo_AK` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1;

--
-- Despejando dados para a tabela `produto` (do array cardapio no script.js)
--

INSERT INTO `produto` (`id`, `codigo`, `descricao`, `unidademedida`, `qtd`, `valorunitario`, `caminhoImagem`, `codigodebarra`, `categoria`, `insumos`, `desconto`) VALUES
(1, 'CQ1', 'Café Espresso', 'UN', 100.00, 5.90, 'http://localhost/sistema-cafe/public/uploads/espresso.jpg', NULL, 'Cafés Quentes', '18g café', 0.00),
(2, 'CQ2', 'Café Americano', 'UN', 100.00, 6.50, 'http://localhost/sistema-cafe/public/uploads/americano.jpg', NULL, 'Cafés Quentes', 'café + água', 0.00),
(3, 'CQ3', 'Cappuccino', 'UN', 100.00, 9.90, 'http://localhost/sistema-cafe/public/uploads/cappuccino.jpg', NULL, 'Cafés Quentes', 'espresso + leite vaporizado', 0.00),
(4, 'CQ4', 'Latte Macchiato', 'UN', 100.00, 10.90, 'http://localhost/sistema-cafe/public/uploads/latte.jpg', NULL, 'Cafés Quentes', 'leite + espresso', 0.00),
(5, 'CQ5', 'Mocha', 'UN', 100.00, 12.90, 'http://localhost/sistema-cafe/public/uploads/mocha.jpg', NULL, 'Cafés Quentes', 'espresso + chocolate + leite', 0.00),
(6, 'CG1', 'Frappé Caramel', 'UN', 100.00, 14.90, 'http://localhost/sistema-cafe/public/uploads/frappe.jpg', NULL, 'Cafés Gelados', 'café + leite + caramelo', 0.00),
(7, 'CG2', 'Iced Latte', 'UN', 100.00, 11.90, 'http://localhost/sistema-cafe/public/uploads/iced_latte.jpg', NULL, 'Cafés Gelados', 'espresso + leite gelado', 0.00),
(8, 'CG3', 'Cold Brew', 'UN', 100.00, 13.50, 'http://localhost/sistema-cafe/public/uploads/cold_brew.jpg', NULL, 'Cafés Gelados', 'café infusionado 12h', 0.00),
(9, 'CH1', 'Chá de Camomila', 'UN', 100.00, 7.90, 'http://localhost/sistema-cafe/public/uploads/camomila.jpg', NULL, 'Chás', 'sachê + água quente', 0.00),
(10, 'CH2', 'Chá Mate Gelado', 'UN', 100.00, 8.90, 'http://localhost/sistema-cafe/public/uploads/mate.jpg', NULL, 'Chás', 'mate + gelo + limão', 0.00),
(11, 'CH3', 'Chá Verde c/ Hortelã', 'UN', 100.00, 9.50, 'http://localhost/sistema-cafe/public/uploads/verde_hortela.jpg', NULL, 'Chás', 'folhas + água', 0.00),
(12, 'BE1', 'Chocolate Quente', 'UN', 100.00, 11.90, 'http://localhost/sistema-cafe/public/uploads/chocolate_quente.jpg', NULL, 'Bebidas Especiais', 'chocolate + leite', 0.00),
(13, 'BE2', 'Milkshake de Baunilha', 'UN', 100.00, 15.90, 'http://localhost/sistema-cafe/public/uploads/milkshake.jpg', NULL, 'Bebidas Especiais', 'sorvete + leite', 0.00),
(14, 'BE3', 'Suco Natural (Laranja)', 'UN', 100.00, 9.90, 'http://localhost/sistema-cafe/public/uploads/suco_laranja.jpg', NULL, 'Bebidas Especiais', '3 laranjas', 0.00),
(15, 'LS1', 'Croissant Presunto & Queijo', 'UN', 100.00, 12.90, 'http://localhost/sistema-cafe/public/uploads/croissant.jpg', NULL, 'Lanches', 'croissant + recheio', 0.00),
(16, 'LS2', 'Pão de Queijo (3 un)', 'UN', 100.00, 8.90, 'http://localhost/sistema-cafe/public/uploads/pao_queijo.jpg', NULL, 'Lanches', 'massa + queijo', 0.00),
(17, 'LS3', 'Torrada com Manteiga', 'UN', 100.00, 6.50, 'http://localhost/sistema-cafe/public/uploads/torrada.jpg', NULL, 'Lanches', 'pão + manteiga', 0.00),
(18, 'SO1', 'Brownie', 'UN', 100.00, 9.90, 'http://localhost/sistema-cafe/public/uploads/brownie.jpg', NULL, 'Sobremesas', 'chocolate + nozes', 0.00),
(19, 'SO2', 'Bolo de Cenoura c/ Chocolate', 'UN', 100.00, 10.90, 'http://localhost/sistema-cafe/public/uploads/bolo_cenoura.jpg', NULL, 'Sobremesas', 'fatias', 0.00),
(20, 'SO3', 'Cookie de Chocolate', 'UN', 100.00, 6.90, 'http://localhost/sistema-cafe/public/uploads/cookie.jpg', NULL, 'Sobremesas', '1 un grande', 0.00),
(21, 'CO1', 'Combo Café + Croissant', 'UN', 100.00, 14.90, 'http://localhost/sistema-cafe/public/uploads/combo1.jpg', NULL, 'Combos', 'espresso + croissant', 2.50),
(22, 'CO2', 'Combo Latte + Bolo', 'UN', 100.00, 18.90, 'http://localhost/sistema-cafe/public/uploads/combo2.jpg', NULL, 'Combos', 'latte + fatia bolo', 3.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

DROP TABLE IF EXISTS `usuario`;
CREATE TABLE IF NOT EXISTS `usuario` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `login` varchar(10) NOT NULL,
  `senha` varchar(255) NOT NULL,  -- Atualizado para suportar password_hash
  `tipo` smallint NOT NULL,  -- 1: admin, 2: atendente
  `telefone` varchar(20) NOT NULL,
  `cidade` varchar(100) NOT NULL,
  `cargo` varchar(50) NOT NULL,
  `nome` varchar(80) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id`, `login`, `senha`, `tipo`, `telefone`, `cidade`, `cargo`, `nome`) VALUES
(1, 'admin', 'admin', 1, '', '', 'Administrador', 'Admin Café'),  -- Senha: admin
(2, 'atendente', '123', 2, '', '', 'Atendente', 'Atendente Café');  -- Senha: 123

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `itempedido`
--
ALTER TABLE `itempedido`
  ADD CONSTRAINT `fk_pedido` FOREIGN KEY (`idpedido`) REFERENCES `pedido` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_produto` FOREIGN KEY (`idproduto`) REFERENCES `produto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `pedido`
--
ALTER TABLE `pedido`
  ADD CONSTRAINT `fk_cliente` FOREIGN KEY (`idcliente`) REFERENCES `cliente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usuario` FOREIGN KEY (`idusuario`) REFERENCES `usuario` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;