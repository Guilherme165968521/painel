<?php

include_once "./system/functions.php";
isLogged();
$logged_user = getLoggedUser();
if (!isAdmin($logged_user) && getServerProperty("manutencaoPainel", 0)) {
  header("Location: ./sair.php");
  exit();
}
if (!isAdmin($logged_user)) {
  header("Location: ./index.php");
  exit;
}
$server_name = getServerProperty("server_name");

$logotipo = getUserProperty($logged_user['id'], "logotipo");
$titulo = getUserProperty($logged_user['id'], "nomePainel");
$copyright = getUserProperty($logged_user['id'], "copyright");
$server_dns = getServerDNS();


if (isset($_POST['id']) && isset($_POST['nome_pacote']) && isset($_POST['eTeste']) && isset($_POST['tempoDeTeste'])  && isset($_POST['creditosTeste']) && isset($_POST['eOfficial']) && isset($_POST['tempoOfficial']) && isset($_POST['creditosOficial']) && isset($_POST['hora_teste']) && isset($_POST['hora_official'])) {

	$id = $_POST['id'];
	$pac_nome = $_POST['nome_pacote'];
	$eTeste = $_POST['eTeste'];
	$tempo_teste = $_POST['tempoDeTeste'];
	$hora_teste = $_POST['hora_teste'];
	$creditos_teste = $_POST['creditosTeste'];
	$eOfficial = $_POST['eOfficial'];
	$tempo_official = $_POST['tempoOfficial'];
	$hora_official = $_POST['hora_official'];
	$creditos_official = $_POST['creditosOficial'];
	//echo '<pre>'; var_dump($id, $pac_nome, $eTeste, $tempo_teste, $hora_teste, $creditos_teste, $eOfficial, $tempo_official, $hora_official, $creditos_official); die(); echo '</pre>';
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
	<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
	<link rel="stylesheet" href="temp/global/vendor/toastr/toastr.css">
	<link rel="stylesheet" href="temp/assets/examples/css/advanced/toastr.css">
		<link rel="stylesheet" href="temp/global/vendor/select2/select2.css">
		<link rel="stylesheet" href="temp/global/vendor/bootstrap-select/bootstrap-select.css">
		<link rel="stylesheet" href="temp/global/vendor/multi-select/multi-select.css">

	<!-- Plugins -->
	<link rel="stylesheet" href="temp/global/vendor/animsition/animsition.css">
	<link rel="stylesheet" href="temp/global/vendor/asscrollable/asScrollable.css">
	<link rel="stylesheet" href="temp/global/vendor/switchery/switchery.css">
	<link rel="stylesheet" href="temp/global/vendor/intro-js/introjs.css">
	<link rel="stylesheet" href="temp/global/vendor/slidepanel/slidePanel.css">
	<link rel="stylesheet" href="temp/global/vendor/flag-icon-css/flag-icon.css">
	<link rel="stylesheet" href="temp/global/vendor/footable/footable.core.css">
	<link rel="stylesheet" href="temp/assets/examples/css/tables/footable.css">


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
		<h1 class="page-title">Editar categoria</h1>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="/">Painel</a></li>

			<li class="breadcrumb-item active">Editar categoria</li>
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
			$result_type = "warning";
			switch ($result) {
				case "success":
				$result_message = "As alterações foram salvas com sucesso.";
				$result_type = "success";
				break;
				case "invalid_username":
				$result_message = "O nome de usuário escolhido é invalido!, deve ter no mínimo 6 caracteres.";
				break;
				case "invalid_password":
				$result_message = "A senha escolhida é invalida!, deve ter no mínimo 6 caracteres.";
				break;
				case "invalid_notes":
				$result_message = "A observação escolhida é invalida!, deve ter no máximo 500 caracteres.";
				break;
				case "invalid_bouquet":
				$result_message = "Os pacotes escolhidos são inválidos.";
				break;
			}
			echo "<div id='toast-bottomFullWidth' class='toast-bottom-full-width' aria-live='polite' role='alert'>
			<div class='toast toast-$result_type' style=''>
			<div class='toast-message'>$result_message</div>
			</div>
			</div>";
		}
		?>   
		<div class="panel">
			<div class="panel-body container-fluid">
				<div class="row row-lg">
					<div class="col-md-12">
						<!-- Example Basic Form (Form grid) -->
						<div class="example-wrap">
							<div class="example">
								<form method="post"  action="add-categoria.php" class="fv-form fv-form-bootstrap4">
									<div class="row">
										<div class="form-group col-md-6">
											<label class="form-control-label" for="inputBasicFirstName">Nome da categoria</label>
											<input type="text" class="form-control" id="inputBasicFirstName" required="" placeholder="Ex: CANAIS: ABERTOS" autocomplete="off" value="<?php echo $nome_cat; ?>" name="cat_nome" data-minlength="6">
											<span class="text-help">Adicionar nome da categoria</span>
										</div>
										<div class="form-group col-md-12">
											<label class="form-control-label" for="inputBasicFirstName">Tipo da categoria</label><br>
											<select data-plugin="selectpicker" name="cat_tipo" data-style="btn-outline btn-primary">
												<option value="live">Live</option>
												<option value="movie">Movie</option>
												<option value="series">Series</option>
											</select>
											<span class="text-help">Selecione o tipo de stream</span>
										</div>
										<div class="form-group col-md-12">
											<label class="form-control-label" for="inputBasicFirstName">Tipo da categoria</label><br>
											<select data-plugin="selectpicker" name="cat_tipo" data-style="btn-outline btn-primary">
												<option value="live">Live</option>
												<option value="movie">Movie</option>
												<option value="series">Series</option>
											</select>
											<span class="text-help">Selecione o tipo de stream</span>
										</div>
										<div class="form-group col-md-12">
											<label class="form-control-label" for="inputBasicFirstName">Tipo da categoria</label><br>
											<select data-plugin="selectpicker" name="cat_tipo" data-style="btn-outline btn-primary">
												<option value="live">Live</option>
												<option value="movie">Movie</option>
												<option value="series">Series</option>
											</select>
											<span class="text-help">Selecione o tipo de stream</span>
										</div>
									</div>
									<!-- fecha aqui -->
									<div class="form-group">
										<button type="submit" class="btn btn-primary" id="validateButton">Adicionar categoria</button>
										<input type="button" class="btn btn-danger" value="Voltar" onClick="history.go(-1)">
									</div>
								</div>
							</div>
						</form>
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
<script src="temp/global/vendor/footable/footable.min.js"></script>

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

<script src="temp/assets/examples/js/tables/footable.js"></script>
<script src="temp/assets/js/clipboard.min.js"></script>
	<script src="temp/global/vendor/select2/select2.full.min.js"></script>
	<script src="temp/global/vendor/bootstrap-select/bootstrap-select.js"></script>
	<script src="temp/global/vendor/multi-select/jquery.multi-select.js"></script>
	<script src="temp/global/js/Plugin/select2.js"></script>
	<script src="temp/global/js/Plugin/bootstrap-select.js"></script>
	<script src="temp/global/js/Plugin/multi-select.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/multiselect/2.2.9/js/multiselect.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/multiselect/2.2.9/js/multiselect.min.js"></script>
<script src="temp/global/vendor/toastr/toastr.js"></script>
<script src="temp/global/js/Plugin/toastr.js"></script>
<script type="text/javascript">
	$('#multiselect').multiselect({sort: false,keepOrder: true  });
</script>
<script type="text/javascript">
	new ClipboardJS('.btncopiar');
</script>
<script type="text/javascript">
	$("#toast-bottomFullWidth").show();
	setTimeout(function () {
		$("#toast-bottomFullWidth").fadeOut();
	}, 6000);
</script>
</body>
</html>
