-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 10-Jun-2024 às 22:54
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `login`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuario`
--

CREATE TABLE `usuario` (
  `Id` int(100) NOT NULL,
  `nome` varchar(140) NOT NULL,
  `nasc` varchar(10) NOT NULL,
  `mae` varchar(140) NOT NULL,
  `cep` varchar(10) NOT NULL,
  `login` varchar(6) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(20) NOT NULL,
  `tipo` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuario`
--

INSERT INTO `usuario` (`Id`, `nome`, `nasc`, `mae`, `cep`, `login`, `email`, `senha`, `tipo`) VALUES
(1, 'vinicius', '1985', 'Regina', '21061130', 'loginc', 'usuariocomum@teste.com', 'senhacom', 1),
(2, 'vinicius2', '1988', 'celia', '21840510', 'loginm', 'usuariomaster@teste.com', 'senhamas', 2);

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--
-- Erro ao ler a estrutura para a tabela login.usuarios: #1932 - Table &#039;login.usuarios&#039; doesn&#039;t exist in engine
-- Erro ao ler dados para tabela login.usuarios: #1064 - Você tem um erro de sintaxe no seu SQL próximo a &#039;FROM `login`.`usuarios`&#039; na linha 1

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `Id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
