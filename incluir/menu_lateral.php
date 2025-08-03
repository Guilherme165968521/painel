<body class="animsition ecommerce_dashboard">


	<nav class="site-navbar navbar navbar-default navbar-fixed-top navbar-mega bg-purple-600" role="navigation">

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
		<img class="navbar-brand-logo" src="<?php echo !empty($logotipo) ? $logotipo : LOGOTIPO_PAINEL ?>" title="<?php echo !empty($titulo) ? $titulo : $server_name ?>">
		<span class="navbar-brand-text hidden-xs-down"><?php echo !empty($titulo) ? $titulo : $server_name ?></span>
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
			<li class="nav-item hidden-sm-down" id="toggleFullscreen">
				<a class="nav-link icon icon-fullscreen" data-toggle="fullscreen" href="#" role="button">
					<span class="sr-only">Toggle fullscreen</span>
				</a>
			</li>
		</ul>
		<!-- End Navbar Toolbar -->

		<!-- Navbar Toolbar Right -->
		<ul class="nav navbar-toolbar navbar-right navbar-toolbar-right">
			<li class="nav-item">
				<span class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Créditos" data-placement="bottom" data-original-title="" title="">
					<button type="button" class="btn bg-purple-600 white btn-round btn-sm">
						<i class="icon fa-dollar" aria-hidden="true"></i><?php echo $logged_user["credits"];?> créditos
					</button>
				</span>
			</li>
			<!-- 
			<li class="nav-item">
				<a target="_blank" href="https://cms-eu.xtream-codes.com/xc39617f" class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Ir para painel Xtream" data-placement="bottom" data-original-title="" title="">
					<i class="icon icon-circle fa fa-share bg-red-600 white" aria-hidden="true"></i> 
				</a> 
			</li> -->
			<li class="nav-item dropdown">
				<a href="meu_perfil.php" class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Meu perfil" data-placement="bottom" data-original-title="" title="">
					<i class="icon icon-circle wb-user bg-purple-600 white" aria-hidden="true"></i> 
				</a> 
				<?php 
				if (isAdmin($logged_user)) {
					?>
					<li class="nav-item">
						<a href="config-painel.php" class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Configurar painel" data-placement="bottom" data-original-title="" title="">
							<i class="icon icon-circle wb-settings bg-purple-600 white" aria-hidden="true"></i> 
						</a> 
					</li>
					<?php 
				}
				?> 
			</li>
			<li class="nav-item">
				<a href="sair.php" class="nav-link navbar-avatar" data-trigger="hover" data-toggle="popover" data-content="Sair" data-placement="bottom" data-original-title="" title="">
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
					<li class="site-menu-category">CLIENTES</li>
					<li class="site-menu-item has-sub active open">
						<a href="dash.php">
							<i class="site-menu-icon wb-clipboard" aria-hidden="true"></i>
							<span class="site-menu-title">Principal</span>
						</a>
					</li>
					<li class="site-menu-item has-sub">
						<a href="javascript:void(0)">
							<i class="site-menu-icon wb-users" aria-hidden="true"></i>
							<span class="site-menu-title">Meus Clientes</span>
							<span class="site-menu-arrow"></span>
						</a>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="clientes_criar.php">
									<span class="site-menu-title">Criar Cliente</span>
								</a>
							</li>
						</ul>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="clientes_geral.php">
									<span class="site-menu-title">Todos Clientes</span>
								</a>
							</li>
						</ul>
						<ul class="site-menu-sub">
							<li class="site-menu-item">
								<a class="animsition-link" href="clientes_online.php">
									<span class="site-menu-title">Clientes Online</span>
								</a>
							</li>
						</ul>
					</li>
					<li class="site-menu-item has-sub">
						<a href="javascript:void(0)">
							<i class="site-menu-icon wb-time" aria-hidden="true"></i>
							<span class="site-menu-title">Gerar Testes</span>
							<span class="site-menu-arrow"></span>
						</a>
						<ul class="site-menu-sub">
							<!-- <?php 
							$packages = getPackages();
							foreach ($fast_packages as $package_id) {
								$package_key = array_search($package_id, array_column($packages, "id"));
								if ($package_key !== false) {
									$current_package = $packages[$package_key];
									if ($current_package["is_trial"] == 1) { 
										?>
										<li class="site-menu-item has-sub">
											<a href="./system/API.php?action=create_test&package_id=<?php echo $current_package['id'];?>">
												<span class="site-menu-title"><?php  echo $current_package["package_name"]; ?></span>
											</a>
										</li>
										<?php 
									}
								}
							}
							?> -->
							<li class="site-menu-item">
								<a class="animsition-link" href="criar-teste-customizado.php">
									<span class="site-menu-title">Customizado</span>
								</a>
							</li>
						</ul>
					</li>
					
					<?php 
					if (isAdmin($logged_user) || isUltra($logged_user) || isMaster($logged_user)) {
						?>
						<li class="site-menu-category">REVENDAS</li>
						<li class="site-menu-item has-sub">
							<a href="javascript:void(0)">
								<i class="site-menu-icon wb-users" aria-hidden="true"></i>
								<span class="site-menu-title">Meus Revendas</span>
								<span class="site-menu-arrow"></span>
							</a>
							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="criar-revenda-master.php">
										<span class="site-menu-title">Criar Revendedor</span>
									</a>
								</li>
							</ul> 
							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="revendedor_geral.php">
										<span class="site-menu-title">Listar revendedores</span>
									</a>
								</li>
							</ul>
						</li>
						<?php 
					}
					?>
					<?php 
					if (isAdmin($logged_user)) {
						?>
						<li class="site-menu-category">SISTEMA</li>
						<li class="site-menu-item has-sub">
							<a href="javascript:void(0)">
								<i class="site-menu-icon fa-play-circle-o" aria-hidden="true"></i>
								<span class="site-menu-title">Canais</span>
								<span class="site-menu-arrow"></span>
							</a>
							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="gerir-streams.php">
										<span class="site-menu-title">Gerir streams</span>
									</a>
								</li>
							</ul>
							<li class="site-menu-item has-sub">
							<a href="javascript:void(0)">
								<i class="site-menu-icon fa-youtube-play" aria-hidden="true"></i>
								<span class="site-menu-title">Filmes</span>
								<span class="site-menu-arrow"></span>
							</a>
							<ul class="site-menu-sub">
								<li class="site-menu-item">
									<a class="animsition-link" href="gerir-filmes.php">
										<span class="site-menu-title">Gerir filmes</span>
									</a>
								</li>
							</ul>
							<li class="site-menu-item has-sub">
								<a href="javascript:void(0)">
									<i class="site-menu-icon fa-exchange" aria-hidden="true"></i>
									<span class="site-menu-title">Categorias</span>
									<span class="site-menu-arrow"></span>
								</a>
								<ul class="site-menu-sub">
									<li class="site-menu-item">
										<a class="animsition-link" href="add-categoria.php">
											<span class="site-menu-title">Adicionar categoria</span>
										</a>
									</li>
								</ul> 
								<ul class="site-menu-sub">
									<li class="site-menu-item">
										<a class="animsition-link" href="gerir-categorias.php">
											<span class="site-menu-title">Gerir categorias</span>
										</a>
									</li>
								</ul> 
								<li class="site-menu-item has-sub">
									<a href="javascript:void(0)">
										<i class="site-menu-icon fa-exchange" aria-hidden="true"></i>
										<span class="site-menu-title">Pacotes</span>
										<span class="site-menu-arrow"></span>
									</a>
									<ul class="site-menu-sub">
										<li class="site-menu-item">
											<a class="animsition-link" href="gerir-pacotes.php">
												<span class="site-menu-title">Gerir pacotes</span>
											</a>
										</li>
									</ul>
									<li class="site-menu-item has-sub">
										<a href="javascript:void(0)">
											<i class="site-menu-icon fa-dedent" aria-hidden="true"></i>
											<span class="site-menu-title">Epg</span>
											<span class="site-menu-arrow"></span>
										</a>
										<ul class="site-menu-sub">
											<li class="site-menu-item">
												<a class="animsition-link" href="gerir-epg.php">
													<span class="site-menu-title">Gerir epg</span>
												</a>
											</li>
										</ul>
										<li class="site-menu-item has-sub">
											<a href="javascript:void(0)">
												<i class="site-menu-icon fa-users" aria-hidden="true"></i>
												<span class="site-menu-title">Grupos</span>
												<span class="site-menu-arrow"></span>
											</a>
											<ul class="site-menu-sub">
												<li class="site-menu-item">
													<a class="animsition-link" href="gerir-grupos.php">
														<span class="site-menu-title">Gerir grupos</span>
													</a>
												</li>
											</ul>   
										</li>
									<?php } ?> 
									<li class="site-menu-category">GERENCIAR</li>
									<li class="site-menu-item has-sub">
										<li class="site-menu-item has-sub">
											<a href="encurtar-link.php">
												<i class="site-menu-icon wb-link-broken" aria-hidden="true"></i>
												<span class="site-menu-title">Encurtador</span>
											</a>
										</li>
										<li class="site-menu-item has-sub">
											<a href="ferramentas-disp.php">
												<i class="site-menu-icon wb-hammer" aria-hidden="true"></i>
												<span class="site-menu-title">Ferramentas</span>
											</a>
										</li>
										<li class="site-menu-item has-sub">
											<a href="javascript:void(0)">
												<i class="site-menu-icon wb-library" aria-hidden="true"></i>
												<span class="site-menu-title">Novos Conteúdos</span>
												<span class="site-menu-arrow"></span>
											</a>
											<ul class="site-menu-sub">
												<li class="site-menu-item">
													<a class="animsition-link" href="nvs-canais.php">
														<span class="site-menu-title">Canais</span>
													</a>
												</li>
												<li class="site-menu-item">
													<a class="animsition-link" href="nvs-filmes.php">
														<span class="site-menu-title">Filmes</span>
													</a>
												</li>
												<li class="site-menu-item">
													<a class="animsition-link" href="nvs-series.php">
														<span class="site-menu-title">Séries</span>
													</a>
												</li>
											</ul>
										</li>
										<li class="site-menu-item has-sub">
											<a href="javascript:void(0)">
												<i class="site-menu-icon wb-chat" aria-hidden="true"></i>
												<span class="site-menu-title">Suporte Técnico</span>
												<span class="site-menu-arrow"></span>
											</a>
											<ul class="site-menu-sub">
												<li class="site-menu-item">
													<a class="animsition-link" href="abrir-chamado.php">
														<span class="site-menu-title">Abrir Ticket</span>
													</a>
												</li>
												<li class="site-menu-item">
													<a class="animsition-link" href="listar-chamado.php">
														<span class="site-menu-title">Meus Tickets</span>
													</a>
												</li>
											</ul>
										</li>
										<li class="site-menu-item has-sub">
											<a href="meu_perfil.php">
												<i class="site-menu-icon wb-user-circle" aria-hidden="true"></i>
												<span class="site-menu-title">Meu Perfil</span>
											</a>
										</li>



										<li class="site-menu-category">Recargas & Relatórios</li>
										<li class="site-menu-item has-sub">
											<a href="javascript:void(0)">
												<i class="site-menu-icon wb-grid-4" aria-hidden="true"></i>
												<span class="site-menu-title">Relatório da conta</span>
												<span class="site-menu-arrow"></span>
											</a>
											<ul class="site-menu-sub">
												<li class="site-menu-item">
													<a class="animsition-link" href="logs-creditos.php">
														<span class="site-menu-title">Logs de créditos</span>
													</a>
												</li>
											</ul>
											<ul class="site-menu-sub">
												<li class="site-menu-item">
													<a class="animsition-link" href="#">
														<span class="site-menu-title">Logs de ações</span>
													</a>
												</li>
											</ul>
										</li>

						<!--
						<li class="site-menu-item has-sub">
							<a href="pagar-agora.php">
								<i class="site-menu-icon fa fa-money" aria-hidden="true"></i>
								<span class="site-menu-title">Recarregar painel</span>
							</a>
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
					-->
				</ul>
			</div>      
		</div>
	</div>
</div>


</div>