<?php

include_once './system/functions.php';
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

?>

<!DOCTYPE html>
<html >
<head>
	<meta charset="UTF-8">
	<title><?php echo !empty($titulo) ? $titulo : $server_name ?> :: GERENCIADOR</title>
	<link rel="shortcut icon" href="temp/assets/images/favicon.ico">
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">

	<link rel='stylesheet prefetch' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css'>

	<link rel="stylesheet" href="temp/assets/css/style.css">


</head>

<body>
	<body>
		<div class="image-container set-full-height" style="background-image: url('./temp/assets/images/bac.svg')">
			<!--   Creative Tim Branding   -->
			<a>
				<div class="logo-container">
					<div class="logo">
						<img src="<?php echo !empty($logotipo) ? $logotipo : LOGOTIPO_PAINEL ?>">
					</div>
					<div class="brand">
						<?php echo !empty($titulo) ? $titulo : LOGOTIPO_NOME_PAINEL ?>
					</div>
				</div>
			</a>

			<!--  Made With Material Kit  -->
			<a href="dash.php" class="made-with-mk">
				<div class="brand">XX</div>
				<div class="made-with"><strong>Voltar inicio</strong></div>
			</a>

			<!--   Big container   -->
			<div class="container">
				<div class="row">
					<div class="col-sm-8 col-sm-offset-2">
						<!-- Wizard container -->
						<div class="wizard-container">
							<div class="card wizard-card" data-color="red" id="wizard">
								<form action="" method="POST">
									<!--You can switch " data-color="blue" "  with one of the next bright colors: "green", "orange", "red","purple" -->

									<div class="wizard-header">
										<h3 class="wizard-title">Comprar créditos</h3>
										<h5>Recarregue seu painel automáticamente</h5>
									</div>
									<div class="wizard-navigation">
										<ul>
											<li><a href="#details" data-toggle="tab">Quantidade</a></li>
											<li><a href="#captain" data-toggle="tab">Forma de pagamento</a></li>
											<li><a href="#description" data-toggle="tab">Finalizar</a></li>
										</ul>
									</div>

									<div class="tab-content">
										<div class="tab-pane" id="details">
											<h4 class="info-text">Escolha a quantidade de créditos </h4>
											<div class="row">
												<div class="col-sm-10 col-sm-offset-1">
													<div>
														<input class="form-control" name="valor_unitario" id="valor_unitario" type="hidden" value="10"/>
													</div>
													<div class="col-sm-4">
														<div class="choice" data-toggle="wizard-radio">
															<input class="form-control" name="qnt" id="qnt" type="text" value="0" data-decimals="0" min="0" max="9999" step="1"/>
															<h6>Quantidade de créditos</h6>
														</div>
													</div>

													<div class="col-sm-4">
														<div class="choice" data-toggle="wizard-radio">
															<input class="form-control" name="total" id="total" readonly="readonly" type="text"/>
															<h6>Total da compra</h6>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane" id="captain">
											<h4 class="info-text">Qual a sua forma de pagamento? </h4>
											<div class="row">
												<div class="col-sm-10 col-sm-offset-1">
													<div class="col-sm-4">
														<div class="choice" data-toggle="wizard-radio" rel="tooltip" title="Boletos, Cartão ou Lotérica">
															<input type="radio" name="job" value="Design">
															<div class="icon">
																<span class="avatar avatar-online">
																	<i>
																		<img src="./temp/assets/images/mercadopago.png" alt="...">
																	</i>
																</span>
															</div>
															<h6>Mercado-pago</h6>
														</div>
													</div>
													<div class="col-sm-4">
														<div class="choice" data-toggle="wizard-radio" rel="tooltip" title="Boletos ou Cartão">
															<input type="radio" name="job" value="Code">
															<div class="icon">
																<span class="avatar avatar-online">
																	<i>
																		<img src="./temp/assets/images/pagseguro.png" alt="...">
																	</i>
																</span>
															</div>
															<h6>Pag-seguro</h6>
														</div>
													</div>
													<div class="col-sm-4">
														<div class="choice" data-toggle="wizard-radio" rel="tooltip" title="Boletos ou Cartão">
															<input type="radio" name="job" value="Code">
															<div class="icon">
																<span class="avatar avatar-online">
																	<i>
																		<img src="./temp/assets/images/picpay.png" alt="...">
																	</i>
																</span>
															</div>
															<h6>Pic-pay</h6>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane" id="description">
											<div class="row">
												<h4 class="info-text"> Drop us a small description.</h4>
												<div class="col-sm-6 col-sm-offset-1">
													<div class="form-group">
														<label>Room description</label>
														<textarea class="form-control" placeholder="" rows="6"></textarea>
													</div>
												</div>
												<div class="col-sm-4">
													<div class="form-group">
														<label class="control-label">Example</label>
														<p class="description">"The room really nice name is recognized as being a really awesome room. We use it every sunday when we go fishing and we catch a lot. It has some kind of magic shield around it."</p>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="wizard-footer">
										<div class="pull-right">
											<input type='button' class='btn btn-next btn-fill btn-danger btn-wd' name='next' value='Next' />
											<input type='button' class='btn btn-finish btn-fill btn-danger btn-wd' name='finish' value='Finish' />
										</div>
										<div class="pull-left">
											<input type='button' class='btn btn-previous btn-fill btn-default btn-wd' name='previous' value='Previous' />
										</div>
										<div class="clearfix"></div>
									</div>
								</form>
							</div>
						</div> <!-- wizard container -->
					</div>
				</div> <!-- row -->
			</div> <!--  big container -->

			<div class="footer">
				<div class="container text-center">
					<p><?php if(!empty($copyright)){echo $copyright;}else{echo "Reservado a i9 - Team";} ?></p>
					<p>© <?php echo date("Y"); ?>. All RIGHT RESERVED.</p>
				</div>
			</div>
		</div>
	</body>
	<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js'></script>
	<script src='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js'></script>
	<script src="temp/assets/js/index.js"></script>
	<script src="temp/assets/js/bootstrap-input-spinner.js"></script>
	<script>
		$("input[type='number']").inputSpinner()
	</script>
	<script type="text/javascript">
		function id(el) {
			return document.getElementById( el );
		}
		function total( un, qnt ) {
			return parseFloat(un.replace(',', '.'), 10) * parseFloat(qnt.replace(',', '.'), 10);
		}
		window.onload = function() {
			id('valor_unitario').addEventListener('keyup', function() {
				var result = total( this.value , id('qnt').value );
				id('total').value = String(result.toFixed(2)).formatMoney();
			});

			id('qnt').addEventListener('keyup', function(){
				var result = total( id('valor_unitario').value , this.value );
				id('total').value = String(result.toFixed(2)).formatMoney();
			});
		}

		String.prototype.formatMoney = function() {
			var v = this;

			if(v.indexOf('.') === -1) {
				v = v.replace(/([\d]+)/, "$1,00");
			}

			v = v.replace(/([\d]+)\.([\d]{1})$/, "$1,$20");
			v = v.replace(/([\d]+)\.([\d]{2})$/, "$1,$2");
			v = v.replace(/([\d]+)([\d]{3}),([\d]{2})$/, "$1.$2,$3");

			return isNaN(v[0]) ? '' : v;
		};
	</script>

</body>
</html>
