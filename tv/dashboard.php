<?php
session_start();
include_once './../system/functions.php';
$server_name = getServerProperty("server_name");
if (!isset($_SESSION['webTvplayer']) && empty($_SESSION['webTvplayer'])) {
  echo "<script>window.location.href = './../index.php';</script>";
  exit();
}
$usuario = $_SESSION['webTvplayer']['username'];
$senha = $_SESSION['webTvplayer']['password'];
$nomeCliente = $_SESSION['webTvplayer']['username'];
$linkEncurtado = GetList($usuario, $senha);
$dataExpiracao = date("d-m-Y - H:i", $_SESSION['webTvplayer']['exp_date']);
$situacao = substituiStatus($_SESSION['webTvplayer']['status'], $_SESSION['webTvplayer']['is_trial']);
$conta = verificaConta($_SESSION['webTvplayer']['is_trial']);
$telas = verificaTelas($_SESSION['webTvplayer']['max_connections']);
$pacote = buscarBouquetCliente($_SESSION['webTvplayer']['username'], $_SESSION['webTvplayer']['password']);
$idVendedor = $pacote['member_id'];
$titulo1 = getUserProperty($idVendedor, "nomePainel");

// APLICATIVOS
$nomeAppPlayStore1 = getServerProperty("nomeAppPlayStore1");
$nomeAppPlayStore2 = getServerProperty("nomeAppPlayStore2");
$nomeAppPlayStore3 = getServerProperty("nomeAppPlayStore3");
$nomeAppPlayStore4 = getServerProperty("nomeAppPlayStore4");
$nomeAppWindows = getServerProperty("nomeAppWindows");
$nomeAppWebPlayer = getServerProperty("nomeAppWebPlayer");
$urlAppPlayStore1 = getServerProperty("urlAppPlayStore1");
$urlAppPlayStore2 = getServerProperty("urlAppPlayStore2");
$urlAppPlayStore3 = getServerProperty("urlAppPlayStore3");
$urlAppPlayStore4 = getServerProperty("urlAppPlayStore4");
$urlAppDireto1 = getServerProperty("urlAppDireto1");
$urlAppDireto2 = getServerProperty("urlAppDireto2");
$urlAppDireto3 = getServerProperty("urlAppDireto3");
$urlAppDireto4 = getServerProperty("urlAppDireto4");
$urlAppWindows = getServerProperty("urlAppWindows");
$urlAppWebPlayer = getServerProperty("urlAppWebPlayer");
//echo '<pre>';var_dump($titulo1); die();echo '</pre>';
?>
<!DOCTYPE html>
<html class="no-js css-menubar" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta name="description" content="bootstrap admin template">
  <meta name="author" content="">

  <title><?php echo !empty($titulo1) ? $titulo1 : $server_name ?> :: WEB PLAYER</title>

  <link rel="apple-touch-icon" href="../temp/assets/images/apple-touch-icon.png">
  <link rel="shortcut icon" href="../temp/assets/images/favicon.ico">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="../temp/global/css/bootstrap.min.css">
  <link rel="stylesheet" href="../temp/global/css/bootstrap-extend.min.css">
  <link rel="stylesheet" href="../temp/assets/css/site.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
  <style type="text/css">
    .logotipoclass{
      max-width:200px;
      max-height:150px;
      width: auto;
      height: auto;
      display: block;
      position:relative;
      left:50%;
      transform: translate(-50%);
    }
  </style>

  
  <!-- Plugins -->
  <link rel="stylesheet" href="../temp/global/vendor/animsition/animsition.css">
  <link rel="stylesheet" href="../temp/global/vendor/asscrollable/asScrollable.css">
  <link rel="stylesheet" href="../temp/global/vendor/switchery/switchery.css">
  <link rel="stylesheet" href="../temp/global/vendor/intro-js/introjs.css">
  <link rel="stylesheet" href="../temp/global/vendor/slidepanel/slidePanel.css">
  <link rel="stylesheet" href="../temp/global/vendor/flag-icon-css/flag-icon.css">
  <link rel="stylesheet" href="../temp/global/vendor/chartist/chartist.css">
  <link rel="stylesheet" href="../temp/global/vendor/aspieprogress/asPieProgress.css">
  <link rel="stylesheet" href="../temp/global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.css">
  <link rel="stylesheet" href="../temp/assets/examples/css/dashboard/ecommerce.css">


  <!-- Fonts -->
  <link rel="stylesheet" href="../temp/global/fonts/font-awesome/font-awesome.css">
  <link rel="stylesheet" href="../temp/global/fonts/web-icons/web-icons.min.css">
  <link rel="stylesheet" href="../temp/global/fonts/brand-icons/brand-icons.min.css">
  <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,700,300italic'>



  <!-- Scripts -->
  <script src="../temp/global/vendor/breakpoints/breakpoints.js"></script>
  <script>
    Breakpoints();
  </script>
</head>
<?php 
include_once "incluir/menu_lateral.php";
?>    


<!-- Page -->
<div class="page">
  <!-- Page Content -->
  <div class="page-content container-fluid">
    <div class="row">     
    </div>



    <!-- Example Contextual -->
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-bordered panel-primary">
          <div class="panel-heading">
            <h3 class="panel-title text-center"><b>Seja muito bem vindo ao nosso universo de entretenimento!!!</b></h3>
          </div>
          <div class="panel-body">Estamos contente em ter você como nosso cliente, por aqui rola novidade toda semana e você não perde nada. No menu lateral você encontra diversas opções de entretenimento para você e sua família. São centenas de filmes e séries, e alem disso você pode assistir aos seus programas de TV favorito. Se divirta e caso precise de suporte, estamos pronto para te atender!</div>
        </div>
      </div>

      <div class="col col-lg-3">
        <div class="panel panel-success panel-line">
          <div class="panel-heading">
            <h3 class="panel-title text-center">Data de expiração:</h3>
          </div>
          <div class="panel-body">

            <div class="counter counter-md">
              <div class="counter-number-group">
                <div class="input-group">
                  <div class="input-group-addon">
                    <i class="icon wb-time"></i>
                  </div>
                  <input type="text" class="form-control text-center" disabled id="expiracaoData" value="<?php echo $dataExpiracao; ?>">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>


      <div class="col-lg-6">
        <div class="panel panel-info panel-line">
          <div class="panel-heading">
            <h3 class="panel-title text-center">Link encurtado:</h3>
          </div>
          <div class="panel-body">
            <div class="input-group">
              <div class="input-group-addon">
                <i class="icon wb-link-intact"></i>
              </div>
              <input type="text" class="form-control" id="encurtadolink" value="<?php echo strip_tags($linkEncurtado); ?>">
              <div class="input-group-btn">
                <button type="button" class="btn btn-success encurtadolink" data-clipboard-target="#encurtadolink">COPIAR</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="panel panel-warning panel-line">
          <div class="panel-heading">
            <h3 class="panel-title text-center">EPG do servidor:</h3>
          </div>
          <div class="panel-body">
            <div class="input-group">
              <div class="input-group-addon">
                <i class="icon wb-link-intact"></i>
              </div>
              <input type="text" class="form-control" id="epgurl" value="<?php echo "http://e.assistaiptv.cf/XB48w" ?>">
              <div class="input-group-btn">
                <button type="button" class="btn btn-success epgurl" data-clipboard-target="#epgurl">COPIAR</button>
              </div>

            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="panel panel-danger panel-line">
          <div class="panel-heading">
            <h3 class="panel-title text-center"><b>Seu pacote contém:</b></h3>
          </div>
          <div class="panel-body">
            <?php foreach($bouquet_doUsuario as $key => $val){
              $tituloPacote = filtro($bouquets, "id", "bouquet_name", $bouquet_doUsuario[$key]);?>
              <p class="text-center"><?php echo $tituloPacote; ?></p>
            <?php } ?>
          </div>
        </div>
      </div>


      <div class="col-lg-9">
        <div class="panel panel-danger panel-line">
          <div class="panel-heading">
            <h3 class="panel-title text-center"><b>Filmes adicionados recentemente</b></h3>
          </div>
          <div class="panel-body">
            <ul class="testimonial-ul row">
                    <?php  
                    $last_movies = getLastMovies(4);
                    foreach ($last_movies as $current_movie) {
                      ?>
                      <li class="testimonial-item col-md-3">
                        <div class="testimonial-content">
                          <div class="ribbon ribbon-vertical ribbon-reverse ribbon-danger">
                            <span class="ribbon-inner"><i class="icon wb-heart" aria-hidden="true"></i></span>
                          </div>
                          <p> <i class="fas fa-plus"></i> <?php echo $current_movie; ?> </p>
                        </div>
                      </li>
                    <?php } ?>
                  </ul>
          </div>
        </div>
      </div>



          <!-- 
          <div class="col-md-4">
            <div class="panel panel-bordered panel-warning">
              <div class="panel-heading">
                <h3 class="panel-title">Warning Panel</h3>
              </div>
              <div class="panel-body">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer
                nec odio. Praesent libero. Sed cursus ante dapibus diam.</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="panel panel-bordered panel-danger">
              <div class="panel-heading">
                <h3 class="panel-title">Danger Panel</h3>
              </div>
              <div class="panel-body">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer
                nec odio. Praesent libero. Sed cursus ante dapibus diam.</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="panel panel-bordered panel-dark">
              <div class="panel-heading">
                <h3 class="panel-title">Dark Panel</h3>
              </div>
              <div class="panel-body">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer
                nec odio. Praesent libero. Sed cursus ante dapibus diam.</div>
            </div>
          </div> -->
        </div>
        <!-- End Example Contextual -->
      </div>
      <!-- End Page Content -->
    </div>
    <!-- End Page -->


    <!-- Footer -->
    <footer class="site-footer">
      <?php 
      include_once "./incluir/footer.php";
      ?>
    </footer>
    <!-- Core  -->
    <script src="../temp/global/vendor/babel-external-helpers/babel-external-helpers.js"></script>
    <script src="../temp/global/vendor/jquery/jquery.js"></script>
    <script src="../temp/global/vendor/popper-js/umd/popper.min.js"></script>
    <script src="../temp/global/vendor/bootstrap/bootstrap.js"></script>
    <script src="../temp/global/vendor/animsition/animsition.js"></script>
    <script src="../temp/global/vendor/mousewheel/jquery.mousewheel.js"></script>
    <script src="../temp/global/vendor/asscrollbar/jquery-asScrollbar.js"></script>
    <script src="../temp/global/vendor/asscrollable/jquery-asScrollable.js"></script>
    <script src="../temp/global/vendor/ashoverscroll/jquery-asHoverScroll.js"></script>

    <!-- Plugins -->
    <script src="../temp/global/vendor/switchery/switchery.js"></script>
    <script src="../temp/global/vendor/intro-js/intro.js"></script>
    <script src="../temp/global/vendor/screenfull/screenfull.js"></script>
    <script src="../temp/global/vendor/slidepanel/jquery-slidePanel.js"></script>
    <script src="../temp/global/vendor/chartist/chartist.min.js"></script>
    <script src="../temp/global/vendor/aspieprogress/jquery-asPieProgress.js"></script>
    <script src="../temp/global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.js"></script>

    <!-- Scripts -->
    <script src="../temp/global/js/Component.js"></script>
    <script src="../temp/global/js/Plugin.js"></script>
    <script src="../temp/global/js/Base.js"></script>
    <script src="../temp/global/js/Config.js"></script>

    <script src="../temp/assets/js/Section/Menubar.js"></script>
    <script src="../temp/assets/js/Section/GridMenu.js"></script>
    <script src="../temp/assets/js/Section/Sidebar.js"></script>
    <script src="../temp/assets/js/Section/PageAside.js"></script>
    <script src="../temp/assets/js/Plugin/menu.js"></script>

    <script src="../temp/global/js/config/colors.js"></script>
    <script src="../temp/assets/js/config/tour.js"></script>
    <script>Config.set('assets', '../temp/assets');</script>

    <!-- Page -->
    <script src="../temp/assets/js/Site.js"></script>
    <script src="../temp/global/js/Plugin/asscrollable.js"></script>
    <script src="../temp/global/js/Plugin/slidepanel.js"></script>
    <script src="../temp/global/js/Plugin/switchery.js"></script>
    <script src="../temp/global/js/Plugin/aspieprogress.js"></script>

    <script src="../temp/assets/examples/js/dashboard/ecommerce.js"></script>
    <script src="../temp/assets/js/clipboard.min.js"></script>
    <script src="//js.maxmind.com/js/apis/geoip2/v2.1/geoip2.js"></script>
    <script type="text/javascript">
      new ClipboardJS('.encurtadolink');
      new ClipboardJS('.epgurl');
    </script>
  </body>
  </html>
