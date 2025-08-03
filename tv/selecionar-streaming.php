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
//echo '<pre>';var_dump($streamsFinalCategoria['data']); die();echo '</pre>';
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
</head>
<?php 
include_once "incluir/menu_lateral.php";
?>    


<!-- Page -->
<div class="page">
  <!-- Page Content -->
  <div class="page-content container-fluid">
    <div class="row">
      <div class="col-md-12 col-lg-12">
        <!-- Example Search -->
        <h4 class="example-title">Pesquisar por canais de TV</h4>
        <form action="selecionar-streaming.php" method="GET">
          <input type="hidden" name="cat" value="<?php echo $categoria_id; ?>">
          <div class="form-group">
            <div class="input-search input-search-dark">
              <i class="input-search-icon wb-search" aria-hidden="true"></i>
              <input type="search" id="busca" class="form-control" name="pesquisar" placeholder="Pesquisar...">
              <button type="reset" class="input-search-close icon wb-close" aria-label="Close"></button>
            </div>
          </div>
        </form>
        <!-- End Example Search -->
      </div>
    </div>
    <div class="row" id="resultados"> 
      <?php

      foreach ($resultado as $value):
        //echo '<pre>';var_dump($streamsFinalCategoria['data']); die();echo '</pre>';
          $channelname = $value['name'];
          $channellogo = $value['stream_icon'];
          $channelgroup = $value['category_id'];
          $streamid = $value['stream_id'];
        ?>
        <!-- INICIO -->
        <div class="col-xl-3 col-lg-6">
          <div class="card card-inverse card-shadow bg-white">
            <form action='assistir-canal.php' method='post'  id='form_assistir_<?php echo $streamid; ?>'>
              <div class="card-block p-10">
                <a class="avatar avatar-100 float-left mr-20" href="#" onClick='document.getElementById("form_assistir_<?php echo $streamid; ?>").submit();'>
                  <img class="logotipoclass" href="#" onClick='document.getElementById("form_assistir_<?php echo $streamid; ?>").submit();' src="<?= !empty($channellogo)?$channellogo:'https://clearaccessip.com/assets/icons/no-image-icon-ed5a0a1fc60ffb8390cf994cb25c7e3e.png' ?>" alt="">
                </a>
                <input type='hidden' value='<?php echo $streamid; ?>' name='idCanal'>
                <input type='hidden' value='<?php echo $channelname; ?>' name='nomeCanal'>
                <!-- <input type='hidden' value='$capaCanal' name='capaCanal'> -->


                <div class="vertical-align text h-100 text-truncate">
                  <a href="#" onClick='document.getElementById("form_assistir_<?php echo $streamid; ?>").submit();'>
                    <div class="vertical-align-middle">
                      <div class="font-size-15 mb-5 blue-600 text-truncate"><?= $channelname ?></div>
                      <div class="font-size-14 text-truncate"></div>
                    </div>
                  </a>
                </div>
              </div>
            </form>
          </div>
        </div>
        <!-- FIM -->
      <?php endforeach; ?>
    </div>


    <div class="col-lg-6">
      <div class="row">
        <!-- Example Disabled And Active States -->
        <div class="example-wrap">
          <div class="example">
            <nav>
              <ul class="pagination">
                <li class="disabled page-item">
                  <a class="page-link" href="javascript:void(0)" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                  </a>
                </li>

                <?php  
                for($i = 1; $i < $contar; $i++){
                  if($i == $atual){ ?>
                    <li class="active page-item">
                      <a class="page-link" href="#"><?php echo $i; ?> 
                      <span class="sr-only">(current)</span>
                    </a>
                  </li>
                <?php }else{ ?>
                  <li class="page-item">
                    <a class="page-link" href="?cat=<?php echo $categoria_id; ?>&pg=<?php echo $i; ?>"><?php echo $i; ?> 
                    <span class="sr-only">(current)</span>
                  </a>
                </li>
              <?php }}; ?>



              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" aria-label="Next">
                  <span aria-hidden="true">&raquo;</span>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
      <!-- End Example Disabled And Active States -->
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
<script type="text/javascript">
  new ClipboardJS('.encurtadolink');
  new ClipboardJS('.epgurl');
</script>
<script type="text/javascript">
  $(document).ready(function(){
    var show_btn=$('.show-modal');
    var show_btn=$('.show-modal');
  //$("#testmodal").modal('show');
  
  show_btn.click(function(){
    $("#testmodal").modal('show');
  })
});

  $(function() {
    $('#element').on('click', function( e ) {
      Custombox.open({
        target: '#testmodal-1',
        effect: 'fadein'
      });
      e.preventDefault();
    });
  });
</script>
<script type="text/javascript">
  $("#busca").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#resultados *").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
</script>
</body>
</html>
