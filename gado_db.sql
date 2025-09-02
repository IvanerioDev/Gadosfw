-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 04/08/2025 às 10:43
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `gado_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `bois`
--

CREATE TABLE `bois` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cor` varchar(50) NOT NULL,
  `pasto` enum('kalute','quine','djambeca') NOT NULL,
  `tipo` enum('cria','garrote','macho','touro','nema','vaca') NOT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `estado` enum('vivo','morto','trocado','vendido') NOT NULL,
  `detalhe_troca` text DEFAULT NULL,
  `nome_mae` varchar(100) DEFAULT NULL,
  `observacao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `bois`
--

INSERT INTO `bois` (`id`, `nome`, `cor`, `pasto`, `tipo`, `imagem`, `estado`, `detalhe_troca`, `nome_mae`, `observacao`) VALUES
(13, 'N/A', 'Ngule', 'kalute', 'cria', 'uploads/688fbb7998ed0_WhatsApp Image 2025-07-25 at 11.00.17.jpeg', 'vivo', NULL, 'N/A', ''),
(14, 'N/A', 'Ngonga', 'kalute', 'nema', 'uploads/688fbbacde661_WhatsApp Image 2025-07-25 at 11.00.18.jpeg', 'vivo', NULL, NULL, ''),
(15, 'N/A', 'Ndumbo', 'kalute', 'nema', 'uploads/688fbbdfa68ab_WhatsApp Image 2025-07-25 at 11.00.18 (1).jpeg', 'vivo', NULL, NULL, ''),
(16, 'Kwaheyolo', 'Mbambi', 'kalute', 'vaca', 'uploads/688fbc287fe8e_WhatsApp Image 2025-07-25 at 11.00.19.jpeg', 'vivo', NULL, NULL, ''),
(17, 'N/A', 'Nkuewa', 'kalute', 'nema', 'uploads/688fbc51acdd7_WhatsApp Image 2025-07-25 at 11.00.20.jpeg', 'vivo', NULL, NULL, '');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('admin','usuario') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `senha`, `tipo`) VALUES
(12, 'admin', '$2y$10$cReIv.rN5n36b6612n3ileoEkwOYsmVq/gjO9qDwsKxE6hwnnq0hm', 'admin'),
(13, 'usuario', '$2y$10$mW5r0RLBkK9/euRg1EyzrOkHTnxVEvqhjh2BzKS4cBVn5o8JA/fiu', 'usuario');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `bois`
--
ALTER TABLE `bois`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pasto` (`pasto`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `bois`
--
ALTER TABLE `bois`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
