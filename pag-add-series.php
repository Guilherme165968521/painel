<?php
include_once "./system/functions.php";
isLogged();
$logged_user = getLoggedUser();
if (!isAdmin($logged_user) && getServerProperty("manutencaoPainel", 0)) {
  header("Location: ./sair.php");
  exit();
}
$server_name = getServerProperty("server_name");
$logotipo = getUserProperty($logged_user['id'], "logotipo");
$titulo = getUserProperty($logged_user['id'], "nomePainel");
$copyright = getUserProperty($logged_user['id'], "copyright");
if (!isAdmin($logged_user)) {
	header("Location: ./index.php");
	exit;}


// verifica se foi enviado um arquivo
	if ( isset( $_FILES[ 'arquivo' ][ 'name' ] ) && $_FILES[ 'arquivo' ][ 'error' ] == 0 && isset($_POST['titulo']) && isset($_POST['diretorio-servidor']) && isset($_POST['sinopse'])) {
		header("location: pag-add-series.php?result=success");

		$arquivo_tmp = $_FILES[ 'arquivo' ][ 'tmp_name' ];
		$nome = $_FILES[ 'arquivo' ][ 'name' ];
		$titulo = $_POST['titulo'];
		$diretorioServidor = $_POST['diretorio-servidor'];
		$sinopse = $_POST['sinopse'];



    // Pega a extensão
		$extensao = pathinfo ( $nome, PATHINFO_EXTENSION );

    // Converte a extensão para minúsculo
		$extensao = strtolower ( $extensao );

    // Somente imagens, .jpg;.jpeg;.gif;.png
    // Aqui eu enfileiro as extensões permitidas e separo por ';'
    // Isso serve apenas para eu poder pesquisar dentro desta String
		if ( strstr ( '.jpg;.jpeg;.gif;.png', $extensao ) ) {
        // Cria um nome único para esta imagem
        // Evita que duplique as imagens no servidor.
        // Evita nomes com acentos, espaços e caracteres não alfanuméricos
			$novoNome = uniqid ( time () ) . '.' . $extensao;

        // Concatena a pasta com o nome
			$destino = 'temp/imagens/series/' . $novoNome;

        // tenta mover o arquivo para o destino
			if ( @move_uploaded_file ( $arquivo_tmp, $destino ) ) {
				$resultadoImg = uploadPaginaSeries($titulo, $diretorioServidor, $destino, $data, $sinopse);
			}
			else
				header("location: pag-add-series.php?result=erro");
		}
		else
			header("location: pag-add-series.php?result=erro_formato_img");
	}
	?>
	<!DOCTYPE html>
	<html class="no-js css-menubar" lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="description" content="bootstrap admin template">
		<meta name="author" content="">

		<title><?php echo !empty($titulo) ? $titulo : $server_name ?> :: GERENCIADOR</title>

		<link rel="apple-touch-icon" href="temp/assets/images/apple-touch-icon.png">
		<link rel="shortcut icon" href="temp/assets/images/favicon.ico">

		<!-- Stylesheets -->
		<link rel="stylesheet" href="temp/global/css/bootstrap.min.css">
		<link rel="stylesheet" href="temp/global/css/bootstrap-extend.min.css">
		<link rel="stylesheet" href="temp/assets/css/site.min.css">
		<link rel="stylesheet" href="temp/global/vendor/toastr/toastr.css">
		<link rel="stylesheet" href="temp/assets/examples/css/advanced/toastr.css">

		<!-- Plugins -->
		<link rel="stylesheet" href="temp/global/vendor/animsition/animsition.css">
		<link rel="stylesheet" href="temp/global/vendor/asscrollable/asScrollable.css">
		<link rel="stylesheet" href="temp/global/vendor/switchery/switchery.css">
		<link rel="stylesheet" href="temp/global/vendor/intro-js/introjs.css">
		<link rel="stylesheet" href="temp/global/vendor/slidepanel/slidePanel.css">
		<link rel="stylesheet" href="temp/global/vendor/flag-icon-css/flag-icon.css">
		<link rel="stylesheet" href="temp/global/vendor/blueimp-file-upload/jquery.fileupload.css">
		<link rel="stylesheet" href="temp/global/vendor/dropify/dropify.css">


		<!-- Fonts -->
		<link rel="stylesheet" href="temp/global/fonts/font-awesome/font-awesome.css">
		<link rel="stylesheet" href="temp/global/fonts/web-icons/web-icons.min.css">
		<link rel="stylesheet" href="temp/global/fonts/brand-icons/brand-icons.min.css">
		<link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>



		<!-- Scripts -->
		<script src="temp/global/vendor/breakpoints/breakpoints.js"></script>
		<script>
			Breakpoints();
		</script>
	</head>
	<?php 
	include_once "./incluir/menu_lateral.php";
	?>

	<!-- Page -->
	<div class="page">
		<div class="page-header">
			<h1 class="page-title">Adicionar capas</h1>
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="/">Painel</a></li>

				<li class="breadcrumb-item active">Adicionar capas</li>
			</ol>
			<div class="page-header-actions">

				<button type="button" class="btn btn-sm btn-icon btn-default btn-outline btn-round" data-toggle="tooltip" data-original-title="Refresh" id="goBack">
					<i class="icon wb-refresh" aria-hidden="true"></i>
				</button>

			</div>
		</div>

		<div class="page-content">
			<?php 
			if (isset($_GET["result"])) {
				$result = $_GET["result"];
				$result_message = "Aconteceu um problema, tente novamente mais tarde!";
				$result_type = "error";
				switch ($result) {
					case "success":
					$result_message = "Imagem enviada com sucesso";
					$result_type = "success";
					break;
					case "erro":
					$result_message = "Erro ao salvar o arquivo. Aparentemente você não tem permissão de escrita.";
					$result_type = "error";
					break;
					case "erro_formato_img":
					$result_message = "Você poderá enviar apenas arquivos [ <b>.jpg, .jpeg, .gif, .png</b> ]";
					$result_type = "warning";
					break;
				}
				echo '<div id="toast-bottomFullWidth" class="toast-bottom-full-width" aria-live="polite" role="alert"><div class="toast toast-'.$result_type.'" style=""><div class="toast-message">'.$result_message.'</div></div></div>';
			}
			?>   
			<div class="panel">
				<div class="panel-body container-fluid">
					<div class="row row-lg">
						<div class="col-md-6">
							<!-- Example Basic Form (Form grid) -->
							<div class="example-wrap">

								<div class="example">
									<form autocomplete="off" action="pag-add-series.php" method="post" name="frm1" enctype="multipart/form-data" class="fv-form fv-form-bootstrap4"><button type="submit" class="fv-hidden-submit" style="display: none; width: 0px; height: 0px;"></button>
										<div class="row">
											<div class="form-group col-md-12">
												<label class="form-control-label"><b>Titulo</b></label>
												<input type="text" class="form-control" required="" placeholder="Titulo do filme/série" autocomplete="off" value="" name="titulo"  data-fv-field="titulo">
											</div>
											<div class="form-group col-md-6">
												<label class="form-control-label" for="inputBasicLastName"><b>Diretório do filme/série no servidor</b></label>
												<input type="text" class="form-control" required="" placeholder="ex: Lançamentos, Aventura, Ação, Suspense" autocomplete="off" value="" name="diretorio-servidor" data-fv-field="diretorio-servidor">
											</div>
										</div>
										<div class="form-group">
											<label class="form-control-label"><b>Sinopse</b></label>
											<textarea class="form-control" placeholder="Adicione uma pequena Sinopse para o filme/série." name="sinopse"></textarea>
										</div>

										<!-- Example Default -->
										<div class="row row-lg">
											<div class="form-group col-md-6">
												<!-- Example Default -->
												<div class="example-wrap">
													<div class="example">
														<input type="file" name="arquivo" data-plugin="dropify"/>
													</div>
												</div>
												<!-- End Example Default -->
											</div>
										</div>
										<button type="submit" class="btn btn-success">Adicionar imagem</button>
									</form>
								</div>
							</div>
							<!-- End Example Basic Form (Form grid) -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>



</div>
</div>
</div>
</div>
<!-- End Page -->


<!-- Footer -->
<footer class="site-footer">
	<?php 
	include_once "./incluir/footer.php";
	?>
</footer>
<!-- Core  -->
<script src="temp/global/vendor/babel-external-helpers/babel-external-helpers.js"></script>
<script src="temp/global/vendor/jquery/jquery.js"></script>
<script src="temp/global/vendor/popper-js/umd/popper.min.js"></script>
<script src="temp/global/vendor/bootstrap/bootstrap.js"></script>
<script src="temp/global/vendor/animsition/animsition.js"></script>
<script src="temp/global/vendor/mousewheel/jquery.mousewheel.js"></script>
<script src="temp/global/vendor/asscrollbar/jquery-asScrollbar.js"></script>
<script src="temp/global/vendor/asscrollable/jquery-asScrollable.js"></script>
<script src="temp/global/vendor/ashoverscroll/jquery-asHoverScroll.js"></script>

<!-- Plugins -->
<script src="temp/global/vendor/switchery/switchery.js"></script>
<script src="temp/global/vendor/intro-js/intro.js"></script>
<script src="temp/global/vendor/screenfull/screenfull.js"></script>
<script src="temp/global/vendor/slidepanel/jquery-slidePanel.js"></script>
<script src="temp/global/vendor/moment/moment.min.js"></script>
<script src="temp/global/vendor/toastr/toastr.js"></script>
<script src="temp/global/vendor/dropify/dropify.min.js"></script>

<!-- Scripts -->
<script src="temp/global/js/Component.js"></script>
<script src="temp/global/js/Plugin.js"></script>
<script src="temp/global/js/Base.js"></script>
<script src="temp/global/js/Config.js"></script>

<script src="temp/assets/js/Section/Menubar.js"></script>
<script src="temp/assets/js/Section/GridMenu.js"></script>
<script src="temp/assets/js/Section/Sidebar.js"></script>
<script src="temp/assets/js/Section/PageAside.js"></script>
<script src="temp/assets/js/Plugin/menu.js"></script>

<script src="temp/global/js/config/colors.js"></script>
<script src="temp/assets/js/config/tour.js"></script>
<script>Config.set('assets', 'temp/assets');</script>

<!-- Page -->
<script src="temp/assets/js/Site.js"></script>
<script src="temp/global/js/Plugin/asscrollable.js"></script>
<script src="temp/global/js/Plugin/slidepanel.js"></script>
<script src="temp/global/js/Plugin/switchery.js"></script>
<script src="temp/global/js/Plugin/dropify.js"></script>
<script src="temp/global/js/Plugin/toastr.js"></script>

<script src="temp/assets/examples/js/tables/footable.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/multiselect/2.2.9/js/multiselect.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/multiselect/2.2.9/js/multiselect.min.js"></script>
<script type="text/javascript">
	$('.dropify').dropify();
</script>
<script type="text/javascript">
	$("#toast-bottomFullWidth").show();
	setTimeout(function () {
		$("#toast-bottomFullWidth").fadeOut();
	}, 6000);
</script>
</body>
</html>
