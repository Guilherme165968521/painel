-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 28-Ago-2019 às 20:19
-- Versão do servidor: 10.3.16-MariaDB
-- versão do PHP: 7.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `office2`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `novas_series`
--

CREATE TABLE `novas_series` (
  `ID` int(11) NOT NULL,
  `titulo` varchar(220) NOT NULL,
  `diretorio_servidor` varchar(220) NOT NULL,
  `diretorio_imagem` varchar(220) NOT NULL,
  `data` datetime NOT NULL,
  `comentario` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `novos_filmes`
--

CREATE TABLE `novos_filmes` (
  `ID` int(11) NOT NULL,
  `titulo` varchar(220) NOT NULL,
  `diretorio_servidor` varchar(220) NOT NULL,
  `diretorio_imagem` varchar(220) NOT NULL,
  `data` datetime NOT NULL,
  `comentario` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `novos_filmes`
--

INSERT INTO `novos_filmes` (`ID`, `titulo`, `diretorio_servidor`, `diretorio_imagem`, `data`, `comentario`) VALUES
(113, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(114, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(115, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(116, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(117, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(118, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(119, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(120, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(121, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(122, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(123, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(124, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(125, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(126, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(127, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.'),
(128, 'Velozes & Furiosos: Hobbs & Shaw', 'Lançamentos 2019', 'temp/imagens/filmes/15668326825d63f82a572ee.jpeg', '2019-08-26 12:18:02', 'Desde que se conheceram, em \"Velozes & Furiosos 7\", Luke Hobbs (Dwayne Johnson) e Deckard Shaw (Jason Statham) constantemente bateram de frente, não só por inicialmente estarem em lados opostos mas, especialmente, pela personalidade de cada um.');

-- --------------------------------------------------------

--
-- Estrutura da tabela `office_properties`
--

CREATE TABLE `office_properties` (
  `id` int(11) NOT NULL,
  `property` varchar(255) COLLATE utf8mb4_bin NOT NULL,
  `value` text COLLATE utf8mb4_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Extraindo dados da tabela `office_properties`
--

INSERT INTO `office_properties` (`id`, `property`, `value`) VALUES
(1, 'email_settings', '{\"sender_name\":\"Assista IPTV\",\"sender_email\":\"emailassistaiptv@gmail.com\",\"use_smtp\":\"0\",\"smtp_server\":\"smtplw.com.br\",\"smtp_port\":\"465\",\"smtp_username\":\"assistaiptv\",\"smtp_password\":\"VBHiJWAa3785\",\"encryption_type\":\"TLS\"}'),
(2, 'email_messages', '{\"auto_test_subject\":\"Teste Gratuito\",\"auto_test_message\":\"<p><img alt=\\\"\\\" src=\\\"https:\\/\\/i.imgur.com\\/042pEjY.png\\\" style=\\\"height:201px; width:532px\\\" \\/><\\/p>\\r\\n\\r\\n<p><strong>Ol&aacute;<\\/strong> {USERNAME}, <strong>Como vai voc&ecirc;?<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Voc&ecirc; solicitou um teste gratuito, segue seus dados de acesso:<\\/strong><\\/p>\\r\\n\\r\\n<p><strong><img alt=\\\"\\\" src=\\\"https:\\/\\/i.imgur.com\\/nxejSa1.png\\\" style=\\\"height:86px; width:487px\\\" \\/><\\/strong><\\/p>\\r\\n\\r\\n<p>&nbsp;<\\/p>\\r\\n\\r\\n<p><strong>Usu&aacute;rio: <\\/strong><strong>{USERNAME}<\\/strong><br \\/>\\r\\n<strong>Senha: <\\/strong><strong>{PASSWORD}<\\/strong><br \\/>\\r\\n<strong>Link da Lista:<\\/strong><strong> {LIST_LINK}<\\/strong><\\/p>\\r\\n\\r\\n<p>&nbsp;<\\/p>\\r\\n\\r\\n<p><img alt=\\\"\\\" src=\\\"https:\\/\\/i.imgur.com\\/tlnxbeV.png\\\" style=\\\"height:86px; width:487px\\\" \\/><\\/p>\\r\\n\\r\\n<p><strong><a href=\\\"https:\\/\\/play.google.com\\/store\\/apps\\/details?id=com.minhatv.minhatviptvbox\\\">PLAYSTORE<\\/a>&nbsp;- Assista no seu Smartphone!<\\/strong><\\/p>\\r\\n\\r\\n<p><strong><a href=\\\"http:\\/\\/assistaiptvplay.online\\\">WEBPLAYER<\\/a>&nbsp;- Assista no seu Computador!<\\/strong><\\/p>\\r\\n\\r\\n<p>&nbsp;<\\/p>\\r\\n\\r\\n<p><strong>Atenciosamente, {SERVER_NAME}.<\\/strong><\\/p>\\r\\n\",\"pass_recovery_subject\":\"Recupera\\u00e7\\u00e3o de senha\",\"pass_recovery_message\":\"<p><strong>Ol&aacute; {USERNAME}, Como vai voc&ecirc;?<\\/strong><\\/p>\\r\\n\\r\\n<p>Algu&eacute;m solicitou uma <strong>nova senha<\\/strong>. Para alterar sua senha, clique no seguinte link: {RESET_LINK}<\\/p>\\r\\n\\r\\n<p><strong>Atenciosamente, {SERVER_NAME}.<\\/strong><\\/p>\\r\\n\"}'),
(3, 'fixed_informations', '<h3><strong>Bem Vindo Revendedor(a)</strong></h3>\r\n\r\n<p><small>leia com aten&ccedil;&atilde;o</small></p>\r\n\r\n<p>Este painel tem como fun&ccedil;&atilde;o ajudar no gerenciamento de clientes assim como realizar func&otilde;es rotineiras no seu trabalho de venda e suporte. Tenha em conta que suas a&ccedil;&otilde;es no painel como DELETAR clientes, TRANSFERIR clientes, DELETAR revenda s&atilde;o a&ccedil;&otilde;es irrevers&iacute;veis, n&atilde;o podendo ser desfeitas, utilize com aten&ccedil;&atilde;o. Basicamente todas as fun&ccedil;&otilde;es exibem uma confirma&ccedil;&atilde;o antes de ser executada. Novas funcionalidades ser&atilde;o adicionadas conforme possivel. Em caso de d&uacute;vidas solicite suporte com seu fornecedor de cr&eacute;ditos.</p>\r\n\r\n<h3><strong>INFORMA&Ccedil;&Otilde;ES E REGRAS DO SERVIDOR</strong></h3>\r\n\r\n<ol>\r\n	<li>N&atilde;o &eacute; permitido um mesmo revenda possuir 2 paineis com diferentes fornecedores, podendo ser excluido do painel.</li>\r\n	<li>N&atilde;o vendemos cr&eacute;ditos e/ou colocamos cr&eacute;ditos atrav&eacute;s de pedidos via TICKET. Voc&ecirc; devera solicitar diretamente com seu fornecedor. Evite deixar seu PAINEL ZERAR principalmente em finais de semana. Via ticket apenas prestamos suporte relativo a problemas com clientes.</li>\r\n	<li>Revendedores com sistema de gera&ccedil;&atilde;o de testes automaticos que abusarem do servi&ccedil;o ter&atilde;o sua conta suspensa.</li>\r\n	<li>N&atilde;o oferecemos SUPORTE para canais INTERNACIONAIS. Todos esses canais s&atilde;o comprados de revendedores diversos sem comprova&ccedil;&atilde;o da origem, sendo impossivel verificar se s&atilde;o canais LOCAIS ou RESTREAM. Nosso servi&ccedil;o &eacute; voltado exclusivamente para brasileiros assistirem conte&uacute;do brasileiro.</li>\r\n	<li>Todo nosso conte&uacute;do VOD (FILMES/SERIES) est&aacute; em servidores pr&oacute;prios e foram testados antes de serem adicionados e depois. Problemas como falta de Audio ou sincronismo pode ser problema no aplicativo ou Internet, ou mesmo superlota&ccedil;&atilde;o nos servidores de FILMES. Os servidores de filmes n&atilde;o possuem a mesma estrutura que os servidores de canais, nosso foco n&atilde;o &eacute; FILMES.</li>\r\n</ol>\r\n\r\n<p>Fique de olho na op&ccedil;&atilde;o CONTEUDO NOVO, todo conte&uacute;do adicionado recentemente esta disponivel.</p>\r\n'),
(17, 'allowed_bouquets', '[\"20\",\"21\",\"22\",\"37\",\"38\",\"39\"]'),
(20, 'fast_packages', '[\"23\",\"24\"]'),
(27, 'automatic_test', '1'),
(28, 'random_name_automatic_test', '1'),
(29, 'only_valid_emails_automatic_test', '1'),
(30, 'disabled_days_automatic_test', ''),
(31, 'automatic_test_packages', '[\"23\",\"24\"]'),
(32, 'automatic_test_min_credits', '1'),
(33, 'theme_color', 'skin-blue-light'),
(34, 'test_time', '1'),
(35, 'test_min_credits', '5'),
(233, 'fixed_informations2', '<h3>Como usar nosso APP na Smart TV</h3>\r\n\r\n<p>Basta alterar o&nbsp;<strong>DNS</strong>&nbsp;prim&aacute;rio para&nbsp;<span style=\"color:#00cc66\"><strong><span style=\"background-color:#ffffff\">185.182.193.25</span></strong></span><span style=\"background-color:#ffffff\">&nbsp;</span>ir na loja de aplicativos e instalar um desss aplicativos:&nbsp;<span style=\"color:#8e44ad\"><strong>Smart STB, SS-IPTV, SmartUP TV, ou IVI IPTV Portal</strong></span>. Quando abrir abrir o aplicativo, ira exibir nosso aplicativo e solicitar usu&aacute;rio e senha do CLIENTE para logar. N&atilde;o possui filmes nesse aplicativo</p>\r\n\r\n<p><strong>Como trocar o DNS na <span style=\"color:#8e44ad\">Samsung</span>:</strong></p>\r\n\r\n<p><a href=\"https://www.youtube.com/watch?v=uPIRzrPIluo\">https://www.youtube.com/watch?v=uPIRzrPIluo</a></p>\r\n\r\n<p><strong>Como Alterar o Dns na <span style=\"color:#8e44ad\">LG</span> (antiga):</strong></p>\r\n\r\n<p><a href=\"https://www.youtube.com/watch?v=aacqd-G35vQ\" target=\"_blank\">https://www.youtube.com/watch?v=aacqd-G35vQ</a></p>\r\n\r\n<p><strong>Alterar o Dns na <span style=\"color:#8e44ad\">LG</span> WebOs:</strong></p>\r\n\r\n<p><a href=\"https://www.youtube.com/watch?v=fuNiSt5SAEw\" target=\"_blank\">https://www.youtube.com/watch?v=fuNiSt5SAEw</a></p>\r\n'),
(234, 'nomeAppPlayStore1', 'My TV'),
(235, 'nomeAppPlayStore2', 'Assist.iptv pro'),
(236, 'nomeAppPlayStore3', 'Assist.iptv prem'),
(237, 'nomeAppPlayStore4', 'Assist.iptv plus'),
(238, 'nomeAppWindows', 'WINDOWS'),
(239, 'nomeAppWebPlayer', 'WEB PLAYER'),
(240, 'urlAppPlayStore1', 'https://play.google.com/store/apps/details?id=com.minhatv.minhatviptvbox'),
(241, 'urlAppPlayStore2', 'https://play.google.com/store/apps/details?id=com.art.assistaiptv'),
(242, 'urlAppPlayStore3', 'https://play.google.com/store/apps/details?id=com.nathnetwork.assistaiptv'),
(243, 'urlAppPlayStore4', 'https://play.google.com/store/apps/details?id=com.assista.assistaplus'),
(244, 'urlAppDireto1', '#'),
(245, 'urlAppDireto2', '#'),
(246, 'urlAppDireto3', '#'),
(247, 'urlAppDireto4', '#'),
(248, 'urlAppWindows', '#'),
(249, 'urlAppWebPlayer', 'http://web.assistaiptvplay.com/'),
(274, 'dns', '1'),
(275, 'pagLogin', '1'),
(276, 'apiDash', '1'),
(277, 'server_name', 'Monkey TV'),
(278, 'group_settings', '{\"admin\":\"1\",\"ultra\":\"4\",\"master\":\"5\",\"reseller\":\"6\"}'),
(279, 'allowed_groups', '[\"1\",\"4\",\"5\",\"6\"]');

-- --------------------------------------------------------

--
-- Estrutura da tabela `test_historic`
--

CREATE TABLE `test_historic` (
  `id` int(11) NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Extraindo dados da tabela `test_historic`
--

INSERT INTO `test_historic` (`id`, `email`) VALUES
(1, 'contato.clickweb1@gmail.com'),
(4, 'halihabbo123@gmail.com'),
(5, 'fernandoartesgf@gmail.com'),
(6, 'fs46417@gmail.com'),
(7, 'albertohietala@gmail.com'),
(8, 'aryelquirinocavedon@gmail.com'),
(9, 'osmaretamara@gmail.com'),
(10, 'bia33porto@gmail.com'),
(11, 'lucasjesus12000@gmail.com'),
(12, 'jesuslucas2657@gmail.com'),
(13, 'jesusluca10@gmail.com'),
(14, 'thiagopollu@gmail.com'),
(15, 'weversonf@gmail.com'),
(16, 'critaomt@hotmail.com'),
(19, 'flavigrodrigues@gmail.com'),
(20, 'luciano.pichame@hotmail.com'),
(21, 'luciano.nunes107@gmail.com'),
(48, 'jefinho.ribeiropereira@gmail.com');

-- --------------------------------------------------------

--
-- Estrutura da tabela `user_properties`
--

CREATE TABLE `user_properties` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `property` varchar(255) COLLATE utf8mb4_bin NOT NULL,
  `value` text COLLATE utf8mb4_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Extraindo dados da tabela `user_properties`
--

INSERT INTO `user_properties` (`id`, `userid`, `property`, `value`) VALUES
(1, 13, 'test_key', '27f983712cfdac6aa8f1329c278116e0'),
(2, 86, 'test_key', 'bf73c46cb48edda28549404c6c2e79d2'),
(3, 6, 'test_key', 'e71db23f26b1cb15cb121b95fbe8d0f5'),
(4, 230, 'test_key', 'f7f8d4acf59b26b8cb55f1606c15082d'),
(5, 139, 'test_key', 'bf1b7f6e14287ca71f140ce71fe52349'),
(6, 144, 'test_key', '59c1adaec25ec9a2d09975b16a59af01'),
(7, 144, 'whatsapp', ''),
(8, 144, 'telegram', ''),
(9, 343, 'test_key', '6f3ba4c6af50f3be742386e9a6c77de0'),
(10, 24, 'test_key', 'b1409f1e8c8ba857de69b3781e9ac51b'),
(11, 367, 'whatsapp', ''),
(12, 367, 'telegram', ''),
(13, 98, 'test_key', 'a370b4e9d129a29c3d20d25aad549106'),
(14, 365, 'reset_key', '239b06636693488f41b42e150b9c2344'),
(15, 183, 'test_key', '03e6334de2d78f6876f770133897bec0'),
(16, 83, 'test_key', '8986d777be67ed956dcd9e06fcca34d6'),
(17, 91, 'test_key', 'eaeba332e289631d0861fe85cb6340f5'),
(18, 62, 'test_key', 'a8c17077b92f7d53a15e40d86b53dcb6'),
(19, 228, 'test_key', '177b577fd50316154d7c346e784ab4e2'),
(20, 76, 'test_key', '3820f33facadc5cd64fb1313ab16a685'),
(21, 4, 'test_key', 'dbaaab35d1664b97989838d0e5027ff4'),
(22, 291, 'test_key', '44eb45d52f77b405c55851b93e70e5bc'),
(23, 238, 'test_key', '3b4deccb2105a7d834b05f159e96fe39'),
(24, 164, 'test_key', '60d23aa9ad953ae1f5e177671a2d4b81'),
(25, 323, 'test_key', 'bccb4572d0c99432e87b026e7885445f'),
(26, 33, 'test_key', 'cb5abfa7d79e37cc604cd3023bdf3132'),
(27, 368, 'test_key', '03b14086d0a33ab2cf178e2c800f1469'),
(28, 325, 'test_key', '5c1c01e9d4b5eb87ca1ae0bdb709de9f'),
(29, 159, 'test_key', '81e7c1f2b1eb0f75309571fef66c46e9'),
(30, 5, 'test_key', '14bdc6cff7ef81dfca3de06190351a4a'),
(31, 302, 'test_key', 'f8db0adba4f3f0b2fd2bf6488a12e5b0'),
(32, 243, 'test_key', '4e44d0619c71f542637204f0be182689'),
(33, 185, 'test_key', '6877f23d5e25c78108563b6aacc0917b'),
(34, 150, 'test_key', 'dedb0903a83829628567dca284d7527f'),
(35, 334, 'test_key', 'd91eaea15a78e02c6e6a59809489be23'),
(36, 238, 'whatsapp', 'x'),
(37, 238, 'telegram', '65999111852'),
(38, 335, 'test_key', '19751f3072f2b3607890a992ca71b07a'),
(39, 149, 'test_key', '3cd79eea45c2e991959ad2a1cd4e5cdb'),
(40, 151, 'test_key', 'fce7e1403d2fb221cfd28f74fd2ac31b'),
(41, 118, 'test_key', 'e7b22ef844235e030df237de48ebebb0'),
(42, 130, 'test_key', '301272f58572efe4b0f0e1a8d8fbbaa7'),
(43, 52, 'test_key', '0d29b150cfe5addb89a6f5888a7f1b63'),
(44, 205, 'test_key', '084fe78e60a05f10fcbb9cb96dc6076d'),
(45, 121, 'test_key', '87841d346ed97f88f84dcf3b9ab82c6c'),
(46, 372, 'test_key', 'f786c964029c894fe9eb13d1562465e9'),
(47, 115, 'test_key', '0dd4a460f33d440dc2958871c1b107ab'),
(48, 117, 'test_key', 'b447e6996ed2d6d1a3ca122485e4be91'),
(49, 81, 'test_key', '0d6a149c91b9a663b60e66fd25f772f4'),
(51, 281, 'test_key', '25af07474a941c517e650d32a8dd2254'),
(52, 276, 'test_key', '8ba1f5fc8ceb30498046c0ddb44cb786'),
(53, 132, 'test_key', 'c800e7540fb66564caafd796c4059c84'),
(54, 374, 'test_key', '71b3854dad22dd5677957ccad66e1213'),
(55, 307, 'test_key', '382e83103ae53dd2223f58e6aff71c7d'),
(56, 133, 'test_key', 'dec66ee97db72c4cefbea899416d88ea'),
(57, 229, 'test_key', '1f5ae1dc69f9025d89c3dca7e7dcb7ac'),
(58, 261, 'test_key', 'e980fd5530d2275a065ce7aefd3aeefe'),
(59, 263, 'test_key', '4c1a57201a3cb51da93e1ed2fe6dbe3c'),
(60, 154, 'test_key', '62659e6689baf4eb0f94a5a58e7ff3c6'),
(61, 138, 'test_key', 'ad925f745eb1589da836afba185ccca5'),
(62, 120, 'test_key', '13f2c3ed49c189a604af2a91ea341acf'),
(63, 397, 'test_key', 'c607848ab5d2b3156b88f2cf8355eefa'),
(64, 382, 'test_key', '50dc282416637936bd6ed0dbd68c7031'),
(66, 204, 'test_key', '06a7e12b34cf5bd4bf79fe276ec9195a'),
(67, 364, 'test_key', '13913c21a2bfb5553413369337d5aba6'),
(68, 409, 'test_key', '71d9e5b19df9612426af8103bbc0aac7'),
(69, 222, 'reset_key', '11029758d69ea19079f23ac073ff50bb'),
(72, 412, 'test_key', '5e48a5caa944d909bfae9c0133b31a97'),
(75, 412, 'whatsapp', ''),
(76, 412, 'telegram', ''),
(77, 416, 'test_key', '9a9920ffc1a225a2f56a732701523980'),
(78, 417, 'test_key', '1a2ccb2a27f028122d08b6e7f822740d'),
(79, 189, 'test_key', '15a04bfec2e276fad152a07977472ca8'),
(80, 215, 'test_key', '93e07d7fd5d3b6edb460027584c35b7d'),
(81, 422, 'test_key', 'c5f7a4faedee7ec428af949bd5d2ce41'),
(82, 401, 'test_key', '880d15dc130f03c5c4336a32195acf70'),
(83, 425, 'test_key', 'deffb5660a15fefbaa440ed09cb1f303'),
(86, 432, 'whatsapp', ''),
(87, 432, 'telegram', ''),
(88, 432, 'test_key', '334b4ea108d67af3dfc81ba16fa152de'),
(89, 59, 'test_key', '7eb073baf61f10b2bd22b34d1c526711'),
(90, 92, 'test_key', 'f1b24405d5fe3356e86e6b578d89bfc3'),
(91, 92, 'whatsapp', '1397416195o'),
(92, 92, 'telegram', '13974161959'),
(94, 207, 'test_key', '83410bb15ba6bf50b2eced109a3a6e7d'),
(96, 418, 'test_key', '3429808f228672eb42d42e5d3c5a5abc'),
(97, 442, 'test_key', '62962a9cfb5f8ed1f8212dd063d92459'),
(98, 197, 'test_key', 'd147d10b696746d25a50af15cf38f4e5'),
(99, 441, 'test_key', '2d4983e6573a30de5f441166bdfbee36'),
(100, 775, 'test_key', '5ffa9b3b0967c22e76a9a94cf78ba04a'),
(101, 809, 'test_key', 'f7e90d259182c68ba3da21446a8355cd'),
(102, 810, 'test_key', '389da875f58482323fead8df0e18580b'),
(103, 814, 'test_key', '4ad87bac6be5174ec5ca07e8bd785fb2'),
(104, 816, 'test_key', '803a9860d79e58a7815e7301d5d3e2c0'),
(105, 822, 'test_key', '7bdab7083dc5ed1a4af008c121ad6415'),
(106, 877, 'whatsapp', '21988442380'),
(107, 877, 'telegram', ''),
(108, 795, 'test_key', '23e148c3615a88ca890878077e0f0a1b'),
(109, 347, 'test_key', '4c568f5eb624229ffe59d60bbfe1920e'),
(110, 459, 'test_key', '00d0523a238cbbd8456ab50c129b768d'),
(111, 16, 'test_key', 'e9f92ef9b876d243e77618d0ef109c13'),
(112, 578, 'test_key', 'd215257e1870446890264c29f256cccc'),
(113, 539, 'test_key', '04815d46ab32364f0bd3b9e5fe792548'),
(114, 605, 'test_key', '6b048579fcc3eb0646608c07c7ae892b'),
(115, 448, 'test_key', 'c1570dedbbcd41f95e29270e6a1c7b91'),
(116, 580, 'test_key', '1b54c90406efe0581db36174b029ea6a'),
(117, 586, 'test_key', '7e67c6dbd38f58958197eaf290bd73b5'),
(118, 318, 'test_key', 'cf2a4532998432cc507657984e32c6a8'),
(119, 626, 'test_key', '5fe6f8dd76e59b0f5f1598f997ba3cfd'),
(120, 217, 'test_key', '67246a32a39c12ab585390e3cf377397'),
(121, 381, 'test_key', '32febf1fdbdad78ccdc3edec7e29cac3'),
(122, 321, 'test_key', 'dcd7b30df4b97a3839734ed67c205ecc'),
(123, 691, 'test_key', '9a066cac6a0d9ad54be0cc9eca119b92'),
(124, 114, 'test_key', 'd1af96a219508f8b3c1684a667d9944c'),
(125, 214, 'test_key', '5c2582273a3b2f4fbcc11122dd2cd300'),
(126, 701, 'test_key', '92886a5ae762e1f0003af6e8350848c1'),
(127, 544, 'test_key', 'b67fc8bb7bd104733b9c1330cbc89bb5'),
(128, 691, 'whatsapp', 'Lauander'),
(129, 691, 'telegram', '021995535215'),
(130, 636, 'test_key', 'b41148ff02f59ac31fca9d9eee7ba0ca'),
(131, 91, 'whatsapp', '999514548'),
(132, 91, 'telegram', ''),
(133, 296, 'test_key', '19fef0266bf0212c14b7540b52bba13d'),
(134, 619, 'test_key', 'be5b6ffcb90e0392483d7778f71674c2'),
(135, 778, 'test_key', 'e0e52e038ed81e0c82aadebd4795b11e'),
(136, 881, 'test_key', 'cfa2a9846686893d87fff750b80a83cd'),
(137, 246, 'test_key', 'f05aebc9abe743b18d4a5d53dd4f0dbe'),
(138, 647, 'test_key', 'ebf84001346e22a974d3996d3a856777'),
(139, 313, 'test_key', '8cace0c7f48b36ee8559ccacd0aca7e1'),
(140, 607, 'test_key', 'be464a53fd157a4c2c541404fbfd625b'),
(141, 61, 'test_key', '10f6001cc84ab301fb5be7f0477a9a58'),
(142, 650, 'test_key', '0989f4b0679b584493b2bf8c6af4c38e'),
(143, 584, 'test_key', 'e49f8b9081148a19705d91fccfdec6cb'),
(144, 553, 'test_key', '1f78a86a80c8ec23c20a05b8e5c8c557'),
(145, 618, 'test_key', '49689f0f9411a223ac412f6594f660c8'),
(146, 177, 'test_key', '886ce80b093f786e9cbf724f1892e509'),
(147, 627, 'test_key', 'cb0ecd3ba1aec7b42de6e4a635e4fd97'),
(148, 583, 'test_key', '25b0f0c4efe0e3d9f2e3432b37fda4e9'),
(149, 175, 'test_key', 'ee30a8857dd612f3b250a5aaecbe52b1'),
(150, 54, 'test_key', 'be03a99310bb8ab022e37f342c56b0cf'),
(151, 454, 'test_key', '005f01c275060f81680db4f15cdde7cf'),
(152, 363, 'test_key', '2424b7fc0ba1e5b2950042e700f2c4ef'),
(153, 635, 'test_key', '86aa3eeb3247a827fa12b7c4a554703b'),
(154, 363, 'whatsapp', '21970281466'),
(155, 363, 'telegram', '21970281466'),
(156, 302, 'whatsapp', 'Lili'),
(157, 302, 'telegram', ''),
(158, 874, 'test_key', 'ea80eb4b9f785080a62532c1a24fffac'),
(159, 460, 'test_key', 'ef6a43b8e9d2bc03f07a1b6ed91c0c9e'),
(160, 764, 'test_key', 'b4997db1c08027faee7073d72d3e4731'),
(161, 640, 'test_key', 'e57a8764edfac403eab6013efa03689c'),
(162, 764, 'whatsapp', '61999649779'),
(163, 764, 'telegram', ''),
(164, 622, 'test_key', 'cff4c193b256f6ee3f9618ce2bd64748'),
(165, 859, 'test_key', '14abe57966b38e2203416fab8076ed04'),
(166, 776, 'test_key', 'dd33a04c46d6cbe26908cf3144d6dc00'),
(167, 708, 'test_key', '22ceda17d3da65dfec58b39d1091a00e'),
(168, 793, 'test_key', '807952fe1f3955d92bf4dd6b0445e2cc'),
(169, 705, 'test_key', '5f78a9bb9fbb827707585766fde9cc95'),
(170, 611, 'test_key', 'ac3685a652e4e040e84f1cb45a6673bd'),
(171, 923, 'test_key', 'd8ce40afbf2410e092f77e0a8565b092'),
(172, 663, 'test_key', '5c52e9e4d161f932cf843e007e1805f9'),
(173, 758, 'test_key', 'd95765932da8a2c7c1531b3d3035973f'),
(174, 923, 'whatsapp', 'Lopes'),
(175, 923, 'telegram', '71081133485'),
(176, 289, 'test_key', 'e0c2a21f6ef3f90842a9707ab8814481'),
(177, 617, 'test_key', 'e4ca8fabedcee2b2ec1272e906f34275'),
(178, 629, 'test_key', 'fbb8c6aa60f5e92a45f07efe9fabe995'),
(179, 739, 'test_key', '56098fb434a70bda0568fcfbee762ee0'),
(180, 824, 'test_key', '1ffddea2f4ad9667948b903ec49a6df9'),
(181, 861, 'test_key', '2119882de90a761130909aa5e9b99227'),
(182, 573, 'test_key', '5b13d71306816a5cfe78b3c4c92c3f69'),
(183, 573, 'whatsapp', '11948183296'),
(184, 573, 'telegram', ''),
(185, 193, 'test_key', '4d79ede46f79cf5bc198bccf2a4c360d'),
(186, 613, 'test_key', '07081f84dd807c2619e632e832cba88e'),
(187, 732, 'test_key', 'd7d7a1496c8eec5a8384471028763a21'),
(193, 632, 'test_key', '250a4ef0cd4df42fe402e44fd75b6b9d'),
(194, 824, 'whatsapp', '11932840882'),
(195, 824, 'telegram', ''),
(196, 456, 'test_key', 'b67acc7dfe6d7ff5e227a1ff36c07e66'),
(197, 522, 'test_key', '4cba120505f9cc84e1b6f1e32f01d41b'),
(198, 944, 'whatsapp', '+55 17 98146-2973'),
(199, 944, 'telegram', ''),
(200, 381, 'whatsapp', 'Leonresident'),
(201, 381, 'telegram', '11957733621'),
(202, 944, 'test_key', '8bcaff7eb73b30a36e9c83eab3dc908f'),
(203, 752, 'test_key', '6228ecf8ff72453907e0b5db39991978'),
(204, 949, 'test_key', 'fcc55472d551764bd7d46fe2a0974985'),
(205, 614, 'test_key', 'bcbc5bbcd0a4daf08ac5a75c96d35526'),
(206, 657, 'test_key', 'f0e89f770c62dc2b1831128b15cf2aef'),
(207, 306, 'test_key', '034906bcc0baee8f9b2801c138910ff6'),
(208, 690, 'test_key', '8400275e4aafcf0610a904c7c34adc7c'),
(209, 279, 'test_key', 'e274ef8c9cde09c2521f5730754d46b5'),
(210, 975, 'whatsapp', ''),
(211, 975, 'telegram', ''),
(212, 975, 'test_key', 'ac8282a7dd7a74198a20a23259b95946'),
(213, 500, 'test_key', 'e228a66f7c2f4f9dd6a3165ac0ffa05c'),
(214, 645, 'test_key', '635b5af38dd9537195c68f4c5453d26c'),
(215, 710, 'test_key', 'd7610a077ce7bf74e4b23422ecced295'),
(216, 681, 'test_key', '9612b2e0d138a4bd8a6462acd16af9e2'),
(217, 267, 'test_key', '53b23b8662cc499b4bf4147c9a12043f'),
(218, 741, 'test_key', '5dae060ea7d3fb35a13e1aeef0830424'),
(219, 298, 'test_key', '136d38374e543689a70a2219650c701d'),
(220, 838, 'test_key', '0dfcffa38918340dfac7364754bd6c70'),
(221, 612, 'test_key', 'f896ef65bd3e42d1c1e4aeed6ec3d029'),
(226, 940, 'test_key', '624f4dbd57fc44166eaf7ecb9eb68c1e'),
(234, 929, 'test_key', '229cb2ab6a90629e122729c81bff300e'),
(235, 226, 'test_key', 'cb6d3c162c5d2cab990362730f5bc5f3'),
(236, 943, 'test_key', '8fea0aaaa3cdad0e60e33c609c6c6bce'),
(237, 515, 'test_key', '1f38dd3aabadbc21fbb1a6c27d9d778e'),
(238, 982, 'test_key', '91cdc4d4cc9c9976cee93b8df62c2dc0'),
(239, 259, 'whatsapp', '+55 24 98877-5856'),
(240, 259, 'telegram', ''),
(241, 259, 'test_key', '8cbfc573d4ce8f6ade7dd5575e028ca9'),
(242, 1016, 'test_key', 'f96b29dd3e2850c1686acd057cd86722'),
(243, 128, 'test_key', '46213cc406c7bb89b953efef95ac884c'),
(244, 400, 'test_key', '3dd615150071a12a64fffe0a3ef46287'),
(245, 748, 'test_key', '4ac528305220962b612a137c9eb37a22'),
(248, 701, 'whatsapp', '11975286290'),
(249, 701, 'telegram', '119875286290'),
(250, 692, 'test_key', 'c3c6e95792a2b48a7d9944931c6fb2c4'),
(251, 439, 'test_key', '68ab45dd1bcfc5dbcc7925bcecf0c4f1'),
(252, 572, 'test_key', '1012c4e095de8f98efc49ac29a609a07'),
(253, 1022, 'whatsapp', ''),
(254, 1022, 'telegram', ''),
(255, 334, 'whatsapp', '13981126142'),
(256, 334, 'telegram', ''),
(257, 145, 'test_key', '81d6a97f4d7a8a7a139fa7ac27a55d81'),
(258, 712, 'test_key', 'a119af7319414c1813b70686ddb97dce'),
(259, 853, 'test_key', 'b33ce07ec0ab7ffcafd13103a8ec5478'),
(260, 521, 'test_key', 'ae485fad451bf008344a7b48245c11ed'),
(261, 757, 'test_key', 'fa08975ae3868c9a71fa9e299d84ab80'),
(262, 909, 'test_key', '513902ff77f6121f52e06623d852a3c5'),
(263, 624, 'test_key', 'f0c59265e76d7e7a57820d9a7c6600b0'),
(264, 699, 'test_key', '88b8d88cf06035a99b300efdfcc2fd36'),
(267, 909, 'whatsapp', ''),
(268, 909, 'telegram', ''),
(269, 525, 'test_key', 'f1fe393ad29b965e24194653ef8b9e80'),
(270, 721, 'test_key', 'a4e3ef8f3220d2d92997c9d834828873'),
(271, 948, 'test_key', '1e4e0e8a35d54f6d6bfa5ba7c2b03523'),
(272, 704, 'test_key', '7da3bf8b7d1c71996c9d5d9c66132fb2'),
(273, 948, 'whatsapp', '13988097281'),
(274, 948, 'telegram', ''),
(275, 877, 'test_key', 'ce15c0ab7f06881973b86cea38398360'),
(276, 633, 'test_key', '9deb23ed8bbcfb1e0c7bc49367a08792'),
(277, 471, 'test_key', '90313cdd39dc08d4d567a8c4e6bad108'),
(281, 887, 'test_key', 'bc8ab82af3215cc0c41bab6fb49fc7a5'),
(282, 704, 'whatsapp', '083988997701'),
(283, 704, 'telegram', ''),
(284, 902, 'test_key', '2b4e204c4e187621922aa247743d283d'),
(287, 813, 'test_key', 'f1ff6fcfd0625187c9d9728e44892db2'),
(288, 791, 'test_key', '341f303d39f661ead559d6741ac8a425'),
(289, 902, 'whatsapp', '91981553159'),
(290, 902, 'telegram', ''),
(294, 776, 'whatsapp', '16991947238'),
(295, 776, 'telegram', ''),
(299, 759, 'test_key', '38e89cac37230a1e7f5fc734636ada3a'),
(300, 734, 'test_key', '992861fe22b115c644da1f93a9fa36d4'),
(301, 1030, 'whatsapp', '85992387901'),
(302, 1030, 'telegram', ''),
(303, 1030, 'test_key', '0b9603836f1fa7c367a03e94786c5c5b'),
(304, 295, 'test_key', 'e985f9af9fcd337715be4e4a81534cbf'),
(305, 178, 'test_key', 'd3a085f33ccbe9331215e47e7ccd4396'),
(306, 178, 'whatsapp', '31985035244'),
(307, 178, 'telegram', ''),
(308, 479, 'test_key', '61fdc184d2a1977c29a6fd8b281157b6'),
(309, 1031, 'test_key', '3518399d5c475f5447ffe90023d16ebe'),
(310, 730, 'test_key', '1e7c9e15dfca8913e99bcf1d4e97c38a'),
(311, 1032, 'whatsapp', ''),
(312, 1032, 'telegram', ''),
(313, 827, 'test_key', '423964757f8753d7642876b79ff72e47'),
(314, 1032, 'test_key', 'fbbc17b8ee0a1d58561b2ffcfec7c264'),
(315, 638, 'test_key', '349b82e90cc66575fe6fe7cd17aa71ee'),
(316, 1034, 'test_key', '5bc2459c02f7713877e977800407bed2'),
(317, 482, 'test_key', '74abe7514b0085cdb75c76a67a9a4e0d'),
(318, 934, 'test_key', '9c58d207a8a9c0e51d7c1288a0ab4aa2'),
(319, 955, 'test_key', '51817f09611d16c089c978100572d74d'),
(320, 590, 'test_key', '629997dc3dc19b0e41fa192a37cef13b'),
(321, 808, 'test_key', '5c985164e7a47a5d75129fe7dc985d16'),
(322, 697, 'test_key', 'c725083affe3d0cd424970d3eb5d81eb'),
(325, 808, 'whatsapp', '+5561999835203'),
(326, 808, 'telegram', ''),
(327, 1037, 'test_key', 'b313e3a0e538afa06acb43ae4b4c265e'),
(328, 911, 'test_key', '39d18748c43e56ad7c78f55dbb61652d'),
(329, 434, 'test_key', '13d851d3899d9aa58de3ebb84d1d5d73'),
(330, 85, 'test_key', '1926994840f11c4acdc6be0a604e4b15'),
(331, 771, 'test_key', '76c7207d2a7a54d295253d403238903c'),
(332, 722, 'test_key', 'b138f9cb1ae58c4f867d70695c33b572'),
(333, 628, 'test_key', 'd974b8fedefe5587b14d3b618a04e1af'),
(334, 489, 'test_key', '797ef7385ea6953ceeaa5e05bdca04ad'),
(335, 831, 'test_key', 'ba662b06f2435ab51c5f3f5794c47a31'),
(338, 1079, 'test_key', '46f064489b4f8944dfd92a27e83f605f'),
(971, 1079, 'whatsapp', '35992004418'),
(972, 1079, 'telegram', '35992004418'),
(973, 1079, 'logotipo', 'https://www.designevo.com/res/templates/thumb_small/white-square-television.png'),
(974, 1079, 'nomePainel', 'Minha Logo'),
(975, 1079, 'copyright', ''),
(1001, 347, 'whatsapp', ''),
(1002, 347, 'telegram', ''),
(1003, 347, 'logotipo', ''),
(1004, 347, 'nomePainel', ''),
(1005, 347, 'copyright', '');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `novas_series`
--
ALTER TABLE `novas_series`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `novos_filmes`
--
ALTER TABLE `novos_filmes`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `office_properties`
--
ALTER TABLE `office_properties`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `test_historic`
--
ALTER TABLE `test_historic`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `user_properties`
--
ALTER TABLE `user_properties`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `novas_series`
--
ALTER TABLE `novas_series`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `novos_filmes`
--
ALTER TABLE `novos_filmes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT de tabela `office_properties`
--
ALTER TABLE `office_properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=280;

--
-- AUTO_INCREMENT de tabela `test_historic`
--
ALTER TABLE `test_historic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de tabela `user_properties`
--
ALTER TABLE `user_properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1006;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
