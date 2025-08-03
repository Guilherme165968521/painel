<?php

$bar = '/';
$hostURL = DNS_XTREAM_CODES;
if (substr($hostURL, -1) == '/') {
	$bar = '';
}
$usuario = $_SESSION['webTvplayer']['username'];
$senha = $_SESSION['webTvplayer']['password'];
$situacao = substituiStatus($_SESSION['webTvplayer']['status'], $_SESSION['webTvplayer']['is_trial']);
$conta = verificaConta($_SESSION['webTvplayer']['is_trial']);
$telas = verificaTelas($_SESSION['webTvplayer']['max_connections']);
$bouquets = getBouquets(); // bouquet do servidor
$pacote = buscarBouquetCliente($_SESSION['webTvplayer']['username'], $_SESSION['webTvplayer']['password']); // bouquet do cliente
$bouquet_doUsuario = json_decode($pacote["bouquet"], true); // decodifica bouquet do cliente em formato json para leitura
$idVendedor = $pacote['member_id'];
$logotipo = getUserProperty($idVendedor, "logotipo");
$titulo1 = getUserProperty($idVendedor, "nomePainel");
$copyright = getUserProperty($idVendedor, "copyright");


$buscarCategoriasCanais = webtvpanel_CallApiRequest($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_live_categories');
if ($buscarCategoriasCanais) {
	$categoriaJsonCanais = json_encode($buscarCategoriasCanais);
	$categoriaFinalCanais = json_decode($categoriaJsonCanais, true);
}


$buscarCategoriasFilmes = webtvpanel_CallApiRequest($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_vod_categories');
if ($buscarCategoriasFilmes) {
	$categoriaJsonFilmes = json_encode($buscarCategoriasFilmes);
	$categoriaFinalFilmes = json_decode($categoriaJsonFilmes, true);
}

$buscarCategoriasSeries = webtvpanel_CallApiRequest($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_series_categories');
if ($buscarCategoriasSeries) {
	$categoriaJsonSeries = json_encode($buscarCategoriasSeries);
	$categoriaFinalSeries = json_decode($categoriaJsonSeries, true);
}

if (isset($_GET['cat'])) {
	$categoria_id = $_GET['cat'];
	$buscarStreamsCategoria = webtvpanel_CallApiRequest($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_live_streams&category_id='.$categoria_id.'');
	if ($buscarStreamsCategoria) {
		$streamsJsonCategoria = json_encode($buscarStreamsCategoria);
		$streamsFinalCategoria = json_decode($streamsJsonCategoria, true);


		$qtd = 50;
		$dividir = array_chunk($streamsFinalCategoria['data'], $qtd);
		$atual = (isset($_GET['pg'])) ? intval($_GET['pg']) : 1;
		$contar = count($dividir);
		$resultado = $dividir[$atual-1];
		//echo '<pre>';var_dump($epg); die();echo '</pre>';
	}
	if(isset($_GET['pesquisar'])){
		$pesquisar = $_GET['pesquisar'];
		foreach ($resultado as $value) {
			if($value['name'] == $pesquisar){

			}
		}
	}
}
if (isset($_POST['idCanal']) && isset($_POST['nomeCanal'])) {
	$streamid = $_POST['idCanal'];
	$nomeCanal = $_POST['nomeCanal'];
	$urlJwPlayerLive = $hostURL.$bar."live/".$usuario."/".$senha."/".$streamid.".m3u8";	
	$epg = webtvpanel_CallApiRequest($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_short_epg&stream_id='.$streamid.'&limit=6');
	if ($epg) {
		$epgJson = json_encode($epg);
		$epgFinal = json_decode($epgJson, true);

		
	}
}
// echo '<pre>';var_dump($epgFinal['data']['epg_listings']); die();echo '</pre>';
if (isset($_GET['ca'])) {
	$categoria_id2 = $_GET['ca'];
	$buscarFilmesCategoria = webtvpanel_CallApiRequest($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_vod_streams&category_id='.$categoria_id2.'');
	if ($buscarFilmesCategoria) {
		$filmesJsonCategoria = json_encode($buscarFilmesCategoria);
		$filmesFinalCategoria = json_decode($filmesJsonCategoria, true);

		$qtd2 = 30;
		$dividir2 = array_chunk($filmesFinalCategoria['data'], $qtd2);
		$atual2 = (isset($_GET['pgn'])) ? intval($_GET['pgn']) : 1;
		$contar2 = count($dividir2);
		$resultado2 = $dividir2[$atual2-1];
	}
	if(isset($_GET['pesquisar'])){
		$pesquisar = $_GET['pesquisar'];
		foreach ($resultado as $value) {
			if($value['name'] == $pesquisar){

			}
		}
	}
}
if (isset($_POST['idfilme']) && isset($_POST['nomefilme'])) {
	$streamid = $_POST['idfilme'];
	$nomeCanal = $_POST['nomefilme'];
	$urlJwPlayerMovie = $hostURL.$bar."movie/".$usuario."/".$senha."/".$streamid.".mp4";	
	$buscarFilmesInformacoes = webtvpanel_CallApiRequest($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_vod_info&vod_id='.$streamid.'');

	if ($buscarFilmesInformacoes) {
		$filmesJsonInformacoes = json_encode($buscarFilmesInformacoes);
		$filmesFinalInformacoes = json_decode($filmesJsonInformacoes, true);

		$descricao = (!empty($filmesFinalInformacoes['data']['info']['plot']) ? $filmesFinalInformacoes['data']['info']['plot'] : 'Descrição indiponível') ;
		$imagem = $filmesFinalInformacoes['data']['info']['cover_big'];
		$lancamento = $filmesFinalInformacoes['data']['info']['releasedate'];
		$genero = $filmesFinalInformacoes['data']['info']['genre'];
		$tempoDoFilme = $filmesFinalInformacoes['data']['info']['duration'];
		$rating = $filmesFinalInformacoes['data']['info']['rating'];
		$img1 = $filmesFinalInformacoes['data']['info']['backdrop_path'][0];
		$img2 = $filmesFinalInformacoes['data']['info']['backdrop_path'][1];
		$status = verificarLinkQuebrado($img1);
		$background = $status ? $img1 : '../temp/assets/images/bg-filme-webplayer.jpg';
		$background2 = $img2;
	}
}

if (isset($_GET['all']) == 1) {
	$buscarTodasSeries = webtvpanel_CallApiRequest($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_series');
	if ($buscarTodasSeries) {
		$seriesJsonTodas = json_encode($buscarTodasSeries);
		$seriesJsonFinal = json_decode($seriesJsonTodas, true);

		$qtd2 = 30;
		$dividir2 = array_chunk($seriesJsonFinal['data'], $qtd2);
		$atual2 = (isset($_GET['pgn'])) ? intval($_GET['pgn']) : 1;
		$contar2 = count($dividir2);
		$resultado3 = $dividir2[$atual2-1];
	}
	if(isset($_GET['pesquisar'])){
		$pesquisar = $_GET['pesquisar'];
		foreach ($resultado as $value) {
			if($value['name'] == $pesquisar){

			}
		}
	}
}

if (isset($_POST['idserie']) && isset($_POST['nomeserie'])) {
	$streamid = $_POST['idserie'];
	$nomeSerie = $_POST['nomeserie'];
	$output = json_decode(file_get_contents($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_series_info&series_id='.$streamid.''),true);	
}


if (isset($_GET['idserie'])) {
	$streamid = $_GET['idserie'];
	$output = json_decode(file_get_contents($hostURL . $bar . 'player_api.php?username=' . $usuario . '&password=' . $senha . '&action=get_series&category_id='.$streamid.''),true);	
}


if (isset($_POST['serieIDassistir']) && isset($_POST['serieNomeassistir']) && isset($_POST['descricaoEpisodio']) && isset($_POST['extensao'])) {
	$streamid1 = $_POST['serieIDassistir'];
	$nomeSerie1 = $_POST['serieNomeassistir'];	
	$descricaoEpisodio1 = $_POST['descricaoEpisodio'];	
	$extensao1 = $_POST['extensao'];	
	$urlJwPlayerSerie = $hostURL.$bar."series/".$usuario."/".$senha."/".$streamid1.".".$extensao1;	
}
//echo '<pre>'; var_dump($output[0]); die(); echo '</pre>';



















// Clima do tempo trazendo informações da regiao do usuario atual / DADOS DO SITE YAHOO
//include_once('./incluir/temperatura.php');

$dispositivo = verificaDispositivo();
$a = pegarRegiao();
$b = json_encode($a);
$infouser = json_decode($b, true);
$cidade1 = $infouser['data']['city'];
$estado1 = $infouser['data']['region'];
//echo '<pre>'; var_dump($urlJwPlayerLive); die(); echo '</pre>';

?>
<body class="animsition ecommerce_dashboard site-menubar-fold">


	<nav class="site-navbar navbar navbar-default navbar-fixed-top navbar-mega bg-indigo-600" role="navigation">

		<div class="navbar-header">
			<button type="button" class="navbar-toggler hamburger hamburger-close navbar-toggler-left hided"
			data-toggle="menubar">
			<span class="sr-only">Toggle navigation</span>
			<span class="hamburger-bar"></span>
		</button>
		<button type="button" class="navbar-toggler collapsed" data-target="#site-navbar-collapse"
		data-toggle="collapse">
		<i class="icon wb-more-horizontal" aria-hidden="true"></i>
	</button>
	<div class="navbar-brand navbar-brand-center">
		<img class="navbar-brand-logo" src="<?php echo !empty($logotipo) ? $logotipo : LOGOTIPO_WEBPLAYER ?>" title="<?php echo !empty($titulo1) ? $titulo1 : $server_name ?>">
		<span class="navbar-brand-text hidden-xs-down"><?php echo !empty($titulo1) ? $titulo1 : $server_name ?></span>
	</div>
</div>

<div class="navbar-container container-fluid">
	<!-- Navbar Collapse -->
	<div class="collapse navbar-collapse navbar-collapse-toolbar" id="site-navbar-collapse">
		<!-- Navbar Toolbar -->
		<ul class="nav navbar-toolbar">
			<li class="nav-item hidden-float" id="toggleMenubar">
				<a class="nav-link" data-toggle="menubar" href="#" role="button">
					<i class="icon hamburger hamburger-arrow-left">
						<span class="sr-only">Toggle menubar</span>
						<span class="hamburger-bar"></span>
					</i>
				</a>
			</li>
			<li class="site-menu-item hidden-sm-down">
				<span class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Sua conta está <?php echo $situacao['texto']; ?>" data-placement="bottom" data-original-title="" title="">
					<button type="button" class="btn btn-<?php echo $situacao['cor']; ?> btn-round btn-sm">
						<i aria-hidden="true"></i>Status: <?php echo $situacao['texto']; ?>
					</button>
				</span>
			</li>

			<li class="site-menu-item hidden-sm-down">
				<span class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Sua conta é <?php echo $conta['texto']; ?>" data-placement="bottom" data-original-title="" title="">
					<button type="button" class="btn btn-<?php echo $conta['cor']; ?> btn-round btn-sm">
						<i aria-hidden="true"></i><?php echo $conta['texto']; ?>
					</button>
				</span>
			</li>

			<li class="site-menu-item hidden-sm-down">
				<span class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Você pode acessar até <?php echo $telas['texto']; ?> dispositivos" data-placement="bottom" data-original-title="" title="">
					<button type="button" class="btn btn-<?php echo $telas['cor']; ?> btn-round btn-sm">
						<i aria-hidden="true"></i>Telas: <?php echo $telas['texto']; ?>
					</button>
				</span>
			</li>

		</ul>
		<!-- End Navbar Toolbar -->

		<!-- Navbar Toolbar Right -->
		<ul class="nav navbar-toolbar navbar-right navbar-toolbar-right">
			<li class="nav-item">
				<a class="nav-link arrow-none" href="#" role="button">
					<img class="mr-1" height="25" alt="Tempo nublado" src="https://hgbrasil.com/assets/weather/cloud-bd8c19f3fb8cfc3f756be187fc021b8b570cfbd844288e4ca68e4251a2dec4b3.svg"> <span class="align-middle"><?php echo $infouser['data']['query'] == '::1'? 'AQUI SÓ FUNCIONA ONLINE' : $cidade1; ?></span> - <?php echo $estado1; ?> <i class="mdi mdi-chevron-down"></i>
				</a>
			</li>
			<li class="nav-item">
				<span class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Seja bem vindo" data-placement="bottom" data-original-title="" title="">
					<button type="button" class="btn btn-danger btn-round btn-sm">
						<i class="icon fa-user" aria-hidden="true"></i><?php echo $nomeCliente; ?>
					</button>
				</span>
			</li>
			<li class="nav-item">
				<a href="../sair.php" class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Sair" data-placement="bottom" data-original-title="" title="">
					<i class="icon icon-circle icon wb-power bg-red-600 white" aria-hidden="true" id="navSair"></i> 
				</a> 
			</li>
		</ul>
		<!-- End Navbar Toolbar Right -->
	</div>
	<!-- End Navbar Collapse -->

	<!-- Site Navbar Seach -->
	<div class="collapse navbar-search-overlap" id="site-navbar-search">
		<form role="search">
			<div class="form-group">
				<div class="input-search">
					<i class="input-search-icon wb-search" aria-hidden="true"></i>
					<input type="text" class="form-control" name="site-search" placeholder="Search...">
					<button type="button" class="input-search-close icon wb-close" data-target="#site-navbar-search"
					data-toggle="collapse" aria-label="Close"></button>
				</div>
			</div>
		</form>
	</div>
	<!-- End Site Navbar Seach -->
</div>
</nav>    
<div class="site-menubar mm-menu mm-hasnavbar-bottom-1 site-menubar-light">
	<div class="site-menubar-body">
		<div>
			<div>
				<ul class="site-menu" data-plugin="menu">
					<li class="site-menu-category">STREAMING</li>
					<li class="site-menu-item has-sub active open">
						<a href="dashboard.php">
							<i class="site-menu-icon wb-clipboard" aria-hidden="true"></i>
							<span class="site-menu-title">Principal</span>
						</a>
					</li>
					<li class="site-menu-item has-sub">
						<a href="javascript:void(0)">
							<i class="site-menu-icon wb-users" aria-hidden="true"></i>
							<span class="site-menu-title">Canais</span>
							<span class="site-menu-arrow"></span>
						</a>
						<ul class="site-menu-sub">
							<?php  
							$n = 0;
							foreach ($categoriaFinalCanais['data'] as $key => $value):?>
								<li class="site-menu-item">
									<a class="animsition-link" href="selecionar-streaming.php?cat=<?php echo($categoriaFinalCanais['data'][$key]['category_id']);?>">
										<span class="site-menu-title" data-trigger="hover" data-toggle="popover" data-content="<?php echo($categoriaFinalCanais['data'][$key]['category_name']);?>" data-placement="bottom" data-original-title="" title=""><?php echo($categoriaFinalCanais['data'][$key]['category_name']);?></span>
									</a>
								</li>
							<?php endforeach ?> 
						</ul>
					</li>
					<li class="site-menu-item has-sub">
						<a href="javascript:void(0)">
							<i class="site-menu-icon wb-time" aria-hidden="true"></i>
							<span class="site-menu-title">Filmes</span>
							<span class="site-menu-arrow"></span>
						</a>
						<ul class="site-menu-sub">
							<?php  
							$n = 0;
							foreach ($categoriaFinalFilmes['data'] as $key => $value):?>
								<li class="site-menu-item">
									<a class="animsition-link" href="selecionar-filme.php?ca=<?php echo($categoriaFinalFilmes['data'][$key]['category_id']);?>">
										<span class="site-menu-title" data-trigger="hover" data-toggle="popover" data-content="<?php echo($categoriaFinalFilmes['data'][$key]['category_name']);?>" data-placement="bottom" data-original-title="" title=""><?php echo($categoriaFinalFilmes['data'][$key]['category_name']);?></span>
									</a>
								</li>
							<?php endforeach ?> 
						</ul>
					</li>
					<li class="site-menu-item has-sub">
						<a href="javascript:void(0)">
							<i class="site-menu-icon wb-time" aria-hidden="true"></i>
							<span class="site-menu-title">Séries</span>
							<span class="site-menu-arrow"></span>
						</a>
						
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="todas-series.php?all=1">
									<span class="site-menu-title">Todas as séries</span>
								</a>
							</li>
							<?php  
							$n = 0;
							foreach ($categoriaFinalSeries['data'] as $key => $value):?>
								<li class="site-menu-item">
									<a class="animsition-link" href="selecionar-serie.php?idserie=<?php echo($categoriaFinalSeries['data'][$key]['category_id']);?>">
										<span class="site-menu-title" data-trigger="hover" data-toggle="popover" data-content="<?php echo($categoriaFinalSeries['data'][$key]['category_name']);?>" data-placement="bottom" data-original-title="" title=""><?php echo($categoriaFinalSeries['data'][$key]['category_name']);?></span>
									</a>
								</li>
							<?php endforeach ?> 
						</ul>

					</li>
					<li class="site-menu-category">Marketing</li>
					<li class="site-menu-item has-sub">
						<a href="javascript:void(0)">
							<i class="site-menu-icon wb-grid-4" aria-hidden="true"></i>
							<span class="site-menu-title">VOD</span>
							<span class="site-menu-arrow"></span>
						</a>
						<?php if (isAdmin($logged_user)) {?>
							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="pag-add-filmes.php">
										<span class="site-menu-title">Adicionar filmes</span>
									</a>
								</li>
							</ul>

							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="pag-add-series.php">
										<span class="site-menu-title">Adicionar séries</span>
									</a>
								</li>
							</ul>
						<?php } ?>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="#">
									<span class="site-menu-title">Novos filmes - banners</span>
								</a>
							</li>
						</ul>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="#">
									<span class="site-menu-title">Novas séries - banners</span>
								</a>
							</li>
						</ul>
					</li>
					<li class="site-menu-category">Tutoriais</li>
					<li class="site-menu-item has-sub">
						<a href="javascript:void(0)">
							<i class="site-menu-icon wb-grid-4" aria-hidden="true"></i>
							<span class="site-menu-title">Android</span>
							<span class="site-menu-arrow"></span>
						</a>
						<?php if (isAdmin($logged_user)) {?>
							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="#">
										<span class="site-menu-title">Adicionar a Celular</span>
									</a>
								</li>
							</ul>

							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="#">
										<span class="site-menu-title">Adicionar a Tv Box</span>
									</a>
								</li>
							</ul>
						<?php } ?>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="#">
									<span class="site-menu-title">Celular</span>
								</a>
							</li>
						</ul>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="#">
									<span class="site-menu-title">Tv Box</span>
								</a>
							</li>
						</ul>
					</li>
					<li class="site-menu-item has-sub">
						<a href="javascript:void(0)">
							<i class="site-menu-icon wb-grid-4" aria-hidden="true"></i>
							<span class="site-menu-title">Smart TV</span>
							<span class="site-menu-arrow"></span>
						</a>
						<?php if (isAdmin($logged_user)) {?>
							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="#">
										<span class="site-menu-title">Adicionar a Samsung</span>
									</a>
								</li>
							</ul>

							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="#">
										<span class="site-menu-title">Adicionar a LG</span>
									</a>
								</li>
							</ul>
						<?php } ?>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="#">
									<span class="site-menu-title">Samsung</span>
								</a>
							</li>
						</ul>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="#">
									<span class="site-menu-title">LG</span>
								</a>
							</li>
						</ul>
					</li>
				</ul>
			</div>      
		</div>
	</div>
</div>


</div>