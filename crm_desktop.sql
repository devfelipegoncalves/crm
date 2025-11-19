-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 19/11/2025 às 13:54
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
-- Banco de dados: `crm_desktop`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `chamados`
--

CREATE TABLE `chamados` (
  `id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text NOT NULL,
  `prioridade` enum('baixa','media','alta','urgente') NOT NULL DEFAULT 'media',
  `status` enum('aberto','em_andamento','aguardando','resolvido','fechado') NOT NULL DEFAULT 'aberto',
  `cliente_id` int(11) NOT NULL,
  `equipe_id` int(11) DEFAULT NULL,
  `produto_id` int(11) DEFAULT NULL,
  `responsavel_id` int(11) DEFAULT NULL,
  `criado_por` int(11) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `chamados`
--

INSERT INTO `chamados` (`id`, `titulo`, `descricao`, `prioridade`, `status`, `cliente_id`, `equipe_id`, `produto_id`, `responsavel_id`, `criado_por`, `criado_em`, `atualizado_em`) VALUES
(1, 'Site fora do ar', 'O site da empresa está fora do ar desde às 08h', 'urgente', 'resolvido', 1, NULL, 1, 2, 7, '2024-09-05 11:15:00', '2025-11-04 16:22:11'),
(2, 'Lentidão no sistema', 'Sistema muito lento durante o horário comercial', 'alta', 'resolvido', 2, NULL, 3, 2, 8, '2024-09-08 13:30:00', '2025-11-04 16:22:11'),
(3, 'Erro ao fazer backup', 'Backup automático apresentando erro', 'media', 'resolvido', 3, NULL, 2, 4, 9, '2024-09-12 17:20:00', '2025-11-04 16:22:11'),
(4, 'Atualização de SSL', 'Certificado SSL vai vencer em 15 dias', 'alta', 'resolvido', 1, NULL, 1, 4, 7, '2024-09-15 12:00:00', '2025-11-04 16:22:11'),
(5, 'Desenvolvimento de novo módulo', 'Preciso de um módulo de relatórios', 'media', 'resolvido', 4, NULL, 4, 2, 10, '2024-09-18 14:45:00', '2025-11-04 16:22:11'),
(6, 'Problema no email', 'Emails não estão sendo enviados', 'urgente', 'resolvido', 5, NULL, 1, 3, 11, '2024-09-20 10:30:00', '2025-11-04 16:22:11'),
(7, 'Migração de servidor', 'Preciso migrar para servidor mais potente', 'alta', 'resolvido', 2, NULL, 2, 4, 8, '2024-09-23 19:00:00', '2025-11-04 16:22:11'),
(8, 'Suporte técnico', 'Dúvidas sobre funcionalidades do sistema', 'baixa', 'resolvido', 6, NULL, 3, 2, 1, '2024-09-25 16:20:00', '2025-11-04 16:22:11'),
(9, 'Erro 500 no painel', 'Painel administrativo retornando erro 500', 'urgente', 'resolvido', 7, NULL, 3, 2, 1, '2024-10-02 11:00:00', '2025-11-04 16:22:11'),
(10, 'Aumento de capacidade', 'Preciso aumentar espaço em disco', 'media', 'resolvido', 3, NULL, 2, 4, 9, '2024-10-05 13:15:00', '2025-11-04 16:22:11'),
(11, 'Integração com API', 'Integrar sistema com API de pagamento', 'alta', 'resolvido', 8, NULL, 4, 2, 1, '2024-10-08 17:30:00', '2025-11-04 16:22:11'),
(12, 'SEO do site', 'Melhorar ranqueamento no Google', 'media', 'resolvido', 9, NULL, 5, 6, 1, '2024-10-10 12:45:00', '2025-11-04 16:22:11'),
(13, 'Bug no cadastro', 'Erro ao cadastrar novos usuários', 'alta', 'resolvido', 1, NULL, 3, 3, 7, '2024-10-12 14:00:00', '2025-11-04 16:22:11'),
(14, 'Backup corrompido', 'Arquivo de backup está corrompido', 'urgente', 'resolvido', 10, NULL, 2, 4, 1, '2024-10-15 10:20:00', '2025-11-04 16:22:11'),
(15, 'Otimização de banco', 'Banco de dados muito lento', 'alta', 'resolvido', 2, NULL, 3, 3, 8, '2024-10-18 18:40:00', '2025-11-04 16:22:11'),
(16, 'Desenvolvimento app', 'Criar aplicativo mobile', 'media', 'resolvido', 4, NULL, 4, 2, 10, '2024-10-20 13:00:00', '2025-11-04 16:22:11'),
(17, 'Problema DNS', 'Site não abre com www', 'media', 'resolvido', 5, NULL, 1, 4, 11, '2024-10-22 16:15:00', '2025-11-04 16:22:11'),
(18, 'Atualização WordPress', 'Preciso atualizar WordPress', 'baixa', 'resolvido', 6, NULL, 3, 2, 1, '2024-10-25 19:30:00', '2025-11-04 16:22:11'),
(19, 'Campanha Google Ads', 'Criar campanha de marketing', 'media', 'resolvido', 7, NULL, 5, 6, 1, '2024-10-28 12:20:00', '2025-11-04 16:22:11'),
(20, 'Site lento após atualização', 'Após última atualização, site ficou lento', 'alta', 'em_andamento', 8, NULL, 3, 2, 1, '2024-11-01 11:30:00', '2025-11-04 16:22:11'),
(21, 'Novo servidor necessário', 'Servidor atual não suporta tráfego', 'urgente', 'em_andamento', 9, NULL, 2, 4, 1, '2024-11-02 17:00:00', '2025-11-04 16:22:11'),
(22, 'Erro no formulário', 'Formulário de contato não envia emails', 'alta', 'aberto', 1, NULL, 3, 2, 7, '2024-11-03 13:15:00', '2025-11-04 16:22:11'),
(23, 'Implementar chat online', 'Adicionar chat ao vivo no site', 'media', 'em_andamento', 10, NULL, 4, 3, 1, '2024-11-04 14:45:00', '2025-11-04 16:22:11'),
(24, 'Redesign da landing page', 'Criar nova landing page moderna', 'media', 'aberto', 2, NULL, 5, 6, 8, '2024-11-04 18:20:00', '2025-11-04 16:22:11'),
(25, 'Falha no pagamento online', 'Sistema de pagamento rejeitando cartões', 'urgente', 'aberto', 3, NULL, 4, 2, 9, '2024-11-04 12:00:00', '2025-11-04 16:22:11'),
(26, 'Relatório mensal', 'Gerar relatório de acessos do mês', 'baixa', 'aguardando', 4, NULL, 3, 3, 10, '2024-11-04 16:30:00', '2025-11-04 16:22:11'),
(27, 'Migração de emails', 'Migrar emails para novo servidor', 'alta', 'aberto', 5, NULL, 1, 4, 11, '2024-11-04 19:00:00', '2025-11-04 16:22:11'),
(28, 'Problema com SSL', 'Certificado SSL não está validando', 'urgente', 'aberto', 6, NULL, 1, 4, 1, '2024-11-04 10:45:00', '2025-11-04 16:22:11'),
(29, 'Atualização de plugins', 'Atualizar todos os plugins do WordPress', 'media', 'aberto', 7, NULL, 3, 2, 1, '2024-11-04 17:10:00', '2025-11-04 16:22:11'),
(30, 'Backup automático', 'Configurar backup automático diário', 'media', 'em_andamento', 8, NULL, 2, 4, 1, '2024-11-04 13:30:00', '2025-11-04 16:22:11'),
(31, 'Dúvida sobre faturamento', 'Preciso entender a cobrança do mês', 'baixa', 'aberto', 9, NULL, 3, 6, 1, '2024-11-04 18:50:00', '2025-11-04 16:22:11'),
(32, 'Adicionar nova funcionalidade', 'Implementar sistema de notificações', 'alta', 'aberto', 10, NULL, 4, 2, 1, '2024-11-04 14:20:00', '2025-11-04 16:22:11'),
(33, 'Site invadido', 'Site foi hackeado, preciso de ajuda urgente', 'urgente', 'resolvido', 1, NULL, 1, 3, 7, '2024-11-04 11:00:00', '2025-11-11 12:18:24'),
(34, 'Otimizar imagens', 'Imagens do site muito pesadas', 'baixa', 'aberto', 2, NULL, 5, 6, 8, '2024-11-04 19:40:00', '2025-11-04 16:22:11'),
(35, 'Teste', 'Teste', 'baixa', 'aberto', 4, NULL, 5, 6, 1, '2025-11-04 16:25:14', '2025-11-04 16:25:14'),
(36, 'Teste', 'Teste', 'media', 'aberto', 1, NULL, 7, 5, 7, '2025-11-06 23:28:12', '2025-11-06 23:29:14'),
(37, 'erro nas vendas', 'Ao confirmar com o cliente, não tá vendendo', 'media', 'em_andamento', 2, NULL, 8, 4, 1, '2025-11-19 12:39:36', '2025-11-19 12:41:12'),
(38, 'Teste de ord', 'teste 123 123', 'media', 'aberto', 7, NULL, 3, 4, 1, '2025-11-19 12:53:29', '2025-11-19 12:53:29');

-- --------------------------------------------------------

--
-- Estrutura para tabela `chamado_comentarios`
--

CREATE TABLE `chamado_comentarios` (
  `id` int(11) NOT NULL,
  `chamado_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `comentario` text NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `chamado_comentarios`
--

INSERT INTO `chamado_comentarios` (`id`, `chamado_id`, `usuario_id`, `comentario`, `criado_em`) VALUES
(1, 1, 2, 'Identificamos o problema, estava relacionado ao servidor. Já resolvido.', '2024-09-05 12:30:00'),
(2, 1, 7, 'Obrigado pelo retorno rápido!', '2024-09-05 13:00:00'),
(3, 3, 4, 'Backup configurado incorretamente. Corrigido e testado.', '2024-09-12 19:00:00'),
(4, 6, 3, 'Problema no servidor de email. Já está funcionando.', '2024-09-20 12:15:00'),
(5, 15, 2, 'Estamos trabalhando na otimização do banco de dados.', '2024-10-18 20:00:00'),
(6, 20, 2, 'Atualização realizada com sucesso.', '2024-10-25 21:00:00'),
(7, 23, 2, 'Estou analisando o código para identificar a causa da lentidão.', '2024-11-01 13:00:00'),
(8, 26, 2, 'Gateway de pagamento apresentou instabilidade. Contatando suporte.', '2024-11-04 13:30:00'),
(9, 30, 4, 'SSL renovado e instalado. Verificar em 24h.', '2024-11-04 12:00:00');

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `empresa` varchar(100) DEFAULT NULL,
  `cnpj_cpf` varchar(20) DEFAULT NULL,
  `endereco` text DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`id`, `nome`, `email`, `telefone`, `empresa`, `cnpj_cpf`, `endereco`, `usuario_id`, `ativo`, `criado_em`, `atualizado_em`) VALUES
(1, 'TechStart Ltda', 'contato@techstart.com', '(11) 98765-4321', 'TechStart Tecnologia', '12.345.678/0001-90', 'Av. Paulista, 1000 - São Paulo, SP', 7, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(2, 'Inovação Digital', 'contato@inovacaodigital.com', '(21) 97654-3210', 'Inovação Digital EIRELI', '23.456.789/0001-01', 'Rua das Flores, 250 - Rio de Janeiro, RJ', 8, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(3, 'Comercial Almeida', 'comercial@almeida.com', '(31) 96543-2109', 'Comercial Almeida e Cia 2', '34.567.890/0001-12', 'Av. Afonso Pena, 500 - Belo Horizonte, MG', 9, 1, '2025-11-04 16:22:11', '2025-11-06 19:32:53'),
(4, 'Construtora Brasil', 'contato@construtora.com', '(41) 95432-1098', 'Construtora Brasil S.A.', '45.678.901/0001-23', 'Rua XV de Novembro, 800 - Curitiba, PR', 10, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(5, 'Farmácia Saúde', 'contato@farmaciasaude.com', '(51) 94321-0987', 'Farmácia Saúde Ltda', '56.789.012/0001-34', 'Av. Independência, 300 - Porto Alegre, RS', 11, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(6, 'Supermercado Preço Bom', 'sac@precobom.com', '(61) 93210-9876', 'Supermercado Preço Bom', '67.890.123/0001-45', 'SQN 210 - Brasília, DF', 12, 1, '2025-11-04 16:22:11', '2025-11-06 23:10:10'),
(7, 'Auto Peças Rápido', 'vendas@autopecas.com', '(71) 92109-8765', 'Auto Peças Rápido EIRELI', '78.901.234/0001-56', 'Av. ACM, 1500 - Salvador, BA', NULL, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(8, 'Clínica MedVida', 'recepcao@medvida.com', '(81) 91098-7654', 'Clínica MedVida Ltda', '89.012.345/0001-67', 'Rua da Aurora, 200 - Recife, PE', NULL, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(9, 'Escola Futuro', 'secretaria@escolafuturo.com', '(85) 90987-6543', 'Escola Futuro LTDA', '90.123.456/0001-78', 'Av. Beira Mar, 1200 - Fortaleza, CE', NULL, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(10, 'Hotel Boa Vista', 'reservas@hotelboavista.com', '(48) 89876-5432', 'Hotel Boa Vista S.A.', '01.234.567/0001-89', 'Av. Atlântica, 3000 - Florianópolis, SC', NULL, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(11, 'Carlos Miguel', 'ti@fabianaeaylatransportesme.com.br', '(11) 3923-1401', 'Fabiana e Ayla Transportes ME', '55.091.436/0001-25', 'Rua Visconde de Balsemão', 13, 1, '2025-11-11 12:47:51', '2025-11-11 12:48:11');

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipes`
--

CREATE TABLE `equipes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `equipes`
--

INSERT INTO `equipes` (`id`, `nome`, `descricao`, `criado_em`, `atualizado_em`) VALUES
(1, 'Suporte Técnico', 'Equipe responsável pelo suporte técnico', '2025-11-03 17:45:46', '2025-11-03 17:45:46'),
(2, 'Vendas', 'Equipe de vendas e relacionamento', '2025-11-03 17:45:46', '2025-11-03 17:45:46'),
(3, 'Desenvolvimento', 'Equipe de desenvolvimento de software', '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(4, 'Infraestrutura', 'Equipe de infraestrutura e DevOps', '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(5, 'Comercial', 'Equipe comercial e vendas', '2025-11-04 16:22:11', '2025-11-04 16:22:11');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `ativo`, `criado_em`, `atualizado_em`) VALUES
(1, 'Sistema CRM', 'Sistema de gerenciamento de relacionamento com cliente', 1, '2025-11-03 17:45:46', '2025-11-03 17:45:46'),
(2, 'Sistema ERP', 'Sistema integrado de gestão empresarial', 1, '2025-11-03 17:45:46', '2025-11-03 17:45:46'),
(3, 'Consultoria', 'Serviços de consultoria em TI', 1, '2025-11-03 17:45:46', '2025-11-03 17:45:46'),
(4, 'Hospedagem Web', 'Serviços de hospedagem de sites', 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(5, 'Cloud Computing', 'Soluções em nuvem e servidores virtuais', 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(6, 'Manutenção de Software', 'Manutenção e suporte de sistemas', 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(7, 'Desenvolvimento Mobile', 'Desenvolvimento de aplicativos mobile', 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(8, 'Marketing Digital', 'Serviços de marketing e SEO', 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('admin','cliente') NOT NULL DEFAULT 'cliente',
  `equipe_id` int(11) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `equipe_id`, `ativo`, `criado_em`, `atualizado_em`) VALUES
(1, 'Administrador', 'admin@crm.com', '$2b$10$n3ArQb/GJLAySNuNx9QoberJw2Mkqv/MPfdC4NwhjiFpnEZSn7sMS', 'admin', NULL, 1, '2025-11-03 17:45:46', '2025-11-04 11:25:23'),
(2, 'Carlos Silva', 'carlos@crm.com', '$2b$10$n3ArQb/GJLAySNuNx9QoberJw2Mkqv/MPfdC4NwhjiFpnEZSn7sMS', 'admin', 5, 1, '2025-11-04 16:22:11', '2025-11-11 18:29:08'),
(3, 'Ana Santos', 'ana@crm.com', '$2b$10$n3ArQb/GJLAySNuNx9QoberJw2Mkqv/MPfdC4NwhjiFpnEZSn7sMS', 'admin', 5, 1, '2025-11-04 16:22:11', '2025-11-11 18:29:08'),
(4, 'Pedro Costa', 'pedro@crm.com', '$2b$10$n3ArQb/GJLAySNuNx9QoberJw2Mkqv/MPfdC4NwhjiFpnEZSn7sMS', 'admin', 2, 1, '2025-11-04 16:22:11', '2025-11-11 12:17:08'),
(5, 'Julia Oliveira', 'julia@crm.com', '$2b$10$n3ArQb/GJLAySNuNx9QoberJw2Mkqv/MPfdC4NwhjiFpnEZSn7sMS', 'admin', 2, 1, '2025-11-04 16:22:11', '2025-11-11 12:17:13'),
(6, 'Roberto Alves', 'roberto@crm.com', '$2b$10$n3ArQb/GJLAySNuNx9QoberJw2Mkqv/MPfdC4NwhjiFpnEZSn7sMS', 'admin', 3, 1, '2025-11-04 16:22:11', '2025-11-11 12:17:17'),
(7, 'João da Tech', 'joao@techstart.com', '$2b$10$jrqhC6DNfQc.voBqaCiDfeGP/VlhN3DomiLsbzCahlYWUzn0gZIIi', 'cliente', NULL, 1, '2025-11-04 16:22:11', '2025-11-11 12:48:41'),
(8, 'Maria Inovação', 'maria@inovacaodigital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', NULL, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(9, 'Paulo Almeida', 'paulo@almeida.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', NULL, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(10, 'Sandra Brasil', 'sandra@construtora.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', NULL, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(11, 'Lucas Saúde', 'lucas@farmaciasaude.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', NULL, 1, '2025-11-04 16:22:11', '2025-11-04 16:22:11'),
(12, 'Supermercado Preço Bom', 'sac@precobom.com', '$2y$10$wG5.t5xo4kI0cPGrnzam9.GaExEBTuslb0DBR6vaOT4u3Ajdz2Diq', 'cliente', NULL, 1, '2025-11-06 23:10:10', '2025-11-06 23:10:10'),
(13, 'Carlos Miguel', 'ti@fabianaeaylatransportesme.com.br', '$2y$10$/WkaG8qV3CrBdvg/7pr8guBsexfLstaQHw9dKemC.NuxqweRaStza', 'cliente', NULL, 1, '2025-11-11 12:48:11', '2025-11-11 12:48:11');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `chamados`
--
ALTER TABLE `chamados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `produto_id` (`produto_id`),
  ADD KEY `responsavel_id` (`responsavel_id`),
  ADD KEY `criado_por` (`criado_por`),
  ADD KEY `idx_chamados_equipe` (`equipe_id`);

--
-- Índices de tabela `chamado_comentarios`
--
ALTER TABLE `chamado_comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chamado_id` (`chamado_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `equipes`
--
ALTER TABLE `equipes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `equipe_id` (`equipe_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `chamados`
--
ALTER TABLE `chamados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de tabela `chamado_comentarios`
--
ALTER TABLE `chamado_comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `equipes`
--
ALTER TABLE `equipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `chamados`
--
ALTER TABLE `chamados`
  ADD CONSTRAINT `chamados_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chamados_ibfk_2` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `chamados_ibfk_3` FOREIGN KEY (`responsavel_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `chamados_ibfk_4` FOREIGN KEY (`criado_por`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_chamados_equipe` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `chamado_comentarios`
--
ALTER TABLE `chamado_comentarios`
  ADD CONSTRAINT `chamado_comentarios_ibfk_1` FOREIGN KEY (`chamado_id`) REFERENCES `chamados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chamado_comentarios_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;