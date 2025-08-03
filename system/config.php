<?php
/* OFFICE PANEL DATABASE SETTINGS */ /* CONFIGURAÇÕES DO BANCO DE DADOS DO PAINEL OFFICE */
define("OFFICE_DB_HOST", "127.0.0.1");
define("OFFICE_DB_PORT", "3306");
define("OFFICE_DB_NAME", "office4");
define("OFFICE_DB_USER", "root");
define("OFFICE_DB_PASS", "");

/* XTREAM PANEL DATABASE SETTINGS */ /* CONFIGURAÇÕES DO BANCO DE DADOS DO SERVIDOR XTREAM CODES */
define("DB_HOST", "127.0.0.1");
define("DB_PORT", "3306");
define("DB_NAME", "xtreamui");
define("DB_USER", "root");
define("DB_PASS", "xtream2025panel!");

/* SHORTENER SETTINGS */ /* CONFIGURAÇÕES DO ENCURTADOR DE LINK */
define("SHORTENER_URL", "http://e.oneiptvplay.com.br");

/* ALLOWED EMAILS FOR TESTS */ /* EMAILS PERMITIDOS PARA TESTES */
define ("ALLOWED_EMAILS", serialize (array ("root@localhost.com", "exemplo2@gmail.com", "exemplo2@live.com", "exemplo2@hotmail.com", "exemplo2@outlook.com")));

/* ENABLE DEBUG LOG */
define("OFFICE_DEBUG", 1);

/* CONFIGURAR REQUISITOS DE ACESSO AO PAINEL */
define("CREDITO_MIN", 0);

/* CONFIGURAR LOGOTIPO PÁGIINA DE LOGIN */
define("LOGOTIPO_TITULO", "ONE IPTV PLAY");
define("LOGOTIPO_LOGIN", "./temp/assets/images/logo_smalll.png");

/* CONFIGURAR LOGOTIPO PÁGINA PAINEL GERAL */
define("LOGOTIPO_NOME_PAINEL", "ONE IPTV PLAY");
define("LOGOTIPO_PAINEL", "./temp/assets/images/logo_smalll.png");

/* CONFIGURAR LOGOTIPO WEB PLAYER */
define("LOGOTIPO_WEBPLAYER", "./../temp/assets/images/logo_smalll.png");

/* WEB PLAYER */
define("DNS_XTREAM_CODES", "http://assistaiptvplay.com:8080");
?>

