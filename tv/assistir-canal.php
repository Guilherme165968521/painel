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
$pacote = buscarBouquetCliente($_SESSION['webTvplayer']['username'], $_SESSION['webTvplayer']['password']);
$idVendedor = $pacote['member_id'];
$titulo1 = getUserProperty($idVendedor, "nomePainel");

?>
<!DOCTYPE html>
<html class="no-js css-menubar" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta name="description" content="bootstrap admin template">
  <meta name="author" content="">

  <title><?php echo !empty($titulo1) ? $titulo1 : $server_name ?>> :: WEB PLAYER</title>

  <link rel="apple-touch-icon" href="../temp/assets/images/apple-touch-icon.png">
  <link rel="shortcut icon" href="../temp/assets/images/favicon.ico">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="../temp/global/css/bootstrap.min.css">
  <link rel="stylesheet" href="../temp/global/css/bootstrap-extend.min.css">
  <link rel="stylesheet" href="../temp/assets/css/site.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
  <link rel="stylesheet" href="../temp/assets/examples/css/uikit/buttons.css">
  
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

  
  <!-- JW PLAYER 7 -->
  <script src="http://content.jwplatform.com/libraries/XeGdlzmk.js"></script>


  <style type="text/css">
    .logotipoclass{
      max-width:200px;
      max-height:100px;
      width: auto;
      height: auto;
      display: block;
      position:relative;
      left:50%;
      transform: translate(-50%);
    }
  </style>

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
  <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
</head>
<?php 
include_once "incluir/menu_lateral.php";
?>    


<!-- Page -->
<div class="page">
  <!-- Page Content -->
  <div class="page-content container-fluid">
    <div class="row"> 
      <div class="col-lg-12 col-sm-12 masonry-item">
        <!-- Widget With Video -->
        <div class="card card-shadow">


         <div id="player"></div>


         <div class="card-block">
          <ul class="list-unstyled">
            <li class="mb-20">
              <div class="float-left color-box bg-green-600"></div>
              <div class="ml-35">
                <p class="font-size-14 grey-600 m-0"><b>Exibindo o canal:</b></p>
                <h3 class="card-title"><?php echo $nomeCanal; ?></h3>
              </li>
            </ul>
            <div class="col-lg-12 col-sm-12 text-center">
              <button type="button" class="btn btn-tagged btn-xs btn btn-dark">
                <span> Guia de programação: </span>
              </button>
            </div>
            <div class="row">

              <?php  
              for($i=0;$i < count($epgFinal['data']['epg_listings']);$i++){
               $conteudoEPG = $epgFinal['data']['epg_listings'][$i]['title'];
               $inicioHORA = $epgFinal['data']['epg_listings'][$i]['start'];
               $finalHORA = $epgFinal['data']['epg_listings'][$i]['end'];

               ?>
               <div class="col-sm-12 col-md-4 col-xl-2">
                <div class="example">
                  <ul class="list-unstyled">
                    <li class="mb-20">
                      <button type="button" class="btn btn-block btn-danger"><?php echo base64_decode($conteudoEPG); ?></button>
                    </li>
                    <li class="mb-20">
                      <div class="float-left color-box bg-purple-600"></div>
                      <div class="ml-35">
                        <p class="font-size-14 grey-600 m-0"><b>Início:</b></p>
                        <span class="font-size-12"><?php echo date('H:i',strtotime($inicioHORA)) ?> - horas</span>
                      </div>
                    </li>
                    <li class="mb-20">
                      <div class="float-left color-box bg-green-600"></div>
                      <div class="ml-35">
                        <p class="font-size-14 grey-600 m-0"><b>Fim:</b></p>
                        <span class="font-size-12"><?php echo date('H:i',strtotime($finalHORA)) ?> - horas</span>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            <?php } ?>
          </div>


        </div>
        <div class="card-block clearfix">
          <a class="btn btn btn-danger card-link text-white" onclick="goBack()">VOLTAR</a>
          <div class="card-actions float-right">
            <a href="javascript:void(0)">
              <i class="icon wb-share"></i>
            </a>
            <a href="javascript:void(0)">
              <i class="icon wb-heart"></i>
              <span>19</span>
            </a>
            <a href="javascript:void(0)">
              <i class="icon wb-chat"></i>
              <span>71</span>
            </a>
          </div>
        </div>
      </div>
      <!-- End Widget With Video -->
    </div>


  </div>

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
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/clappr@latest/dist/clappr.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/clappr.chromecast-plugin/latest/clappr-chromecast-plugin.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/clappr/clappr-level-selector-plugin@latest/dist/level-selector.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/mokoshalb/clappr-ads/ads.js"></script>
<script type="text/javascript">
  new ClipboardJS('.encurtadolink');
  new ClipboardJS('.epgurl');
</script>
<script>
  (function(){
    jwplayer('player').setup({
      file: '<?php echo $urlJwPlayerLive ?>',
      logo: {
        file: "<?php echo LOGOTIPO_WEBPLAYER ?>",
        hide: "false",
        position: "top-right"
      },
      width: "100%",
      height: 400
    });
  })();
  function goBack() {
    window.history.go(-1);
  }
</script>
</body>
</html>
