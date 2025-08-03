<?php 
include_once "./system/functions.php";
$server_name = getServerProperty("server_name");
$titulo = getUserProperty($idUsuario['id'], "nomePainel");
$copyright = getUserProperty($idUsuario['id'], "copyright");

?>
<!DOCTYPE html>
<html class="no-js css-menubar" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta name="description" content="Este painel tem como função ajudar no gerenciamento de clientes assim como realizar funcões rotineiras no seu trabalho de venda e suporte.">
  <meta name="author" content="Jeferson Ribeiro">
  
  <title><?php echo !empty($titulo) ? $titulo : $server_name ?> :: GERENCIADOR</title>
  
  <link rel="apple-touch-icon" href="temp/assets/images/apple-touch-icon.png">
  <link rel="shortcut icon" href="temp/assets/images/favicon.ico">
  
  <!-- Stylesheets -->
  <link rel="stylesheet" href="temp/global/css/bootstrap.min.css">
  <link rel="stylesheet" href="temp/global/css/bootstrap-extend.min.css">
  <link rel="stylesheet" href="temp/assets/css/site.min.css">
  
  <!-- Plugins -->
  <link rel="stylesheet" href="temp/global/vendor/animsition/animsition.css">
  <link rel="stylesheet" href="temp/global/vendor/asscrollable/asScrollable.css">
  <link rel="stylesheet" href="temp/global/vendor/switchery/switchery.css">
  <link rel="stylesheet" href="temp/global/vendor/intro-js/introjs.css">
  <link rel="stylesheet" href="temp/global/vendor/slidepanel/slidePanel.css">
  <link rel="stylesheet" href="temp/global/vendor/flag-icon-css/flag-icon.css">
  <link rel="stylesheet" href="temp/assets/examples/css/pages/login-v3.css">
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

  <!-- Fonts -->
  <link rel="stylesheet" href="temp/global/fonts/web-icons/web-icons.min.css">
  <link rel="stylesheet" href="temp/global/fonts/brand-icons/brand-icons.min.css">
  <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>
  
  <!-- Scripts -->
  <script src="temp/global/vendor/breakpoints/breakpoints.js"></script>
  <script>
    Breakpoints();
  </script>
</head>
<body class="animsition page-error page-error-503 layout-full">
    <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
      <![endif]-->


      <!-- Page -->
      <div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
        <div class="page-content vertical-align-middle">
          <header>
            <h1 class="animation-slide-top">BLOQUEADO</h1>
            <p>Lamentamos o transtorno :(</p>
          </header>
          <p class="error-advise">O GERADOR FOI DESATIVADO TEMPORARIAMENTE!</p>
          <!-- <a class="btn btn-primary btn-round" href="../index.html">GO TO HOME PAGE</a> -->

          <footer class="page-copyright">
           <p><?php if(!empty($copyright)){echo $copyright;}else{echo "Reservado a i9 - Team";} ?></p>
           <p>© <?php echo date("Y"); ?>. All RIGHT RESERVED.</p>
           <div class="social">
            <a class="btn btn-icon btn-pure" href="javascript:void(0)">
              <i class="icon bd-twitter" aria-hidden="true"></i>
            </a>
            <a class="btn btn-icon btn-pure" href="javascript:void(0)">
              <i class="icon bd-facebook" aria-hidden="true"></i>
            </a>
            <a class="btn btn-icon btn-pure" href="javascript:void(0)">
              <i class="icon bd-dribbble" aria-hidden="true"></i>
            </a>
          </div>
        </footer>
      </div>
    </div>
    <!-- End Page -->


    <!-- Core  -->
    <script src="temp/global/vendor/babel-external-helpers/babel-external-helpers.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.js"
    integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
    crossorigin="anonymous"></script>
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
    <script src="temp/global/vendor/jquery-placeholder/jquery.placeholder.js"></script>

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
    <script src="temp/global/js/Plugin/jquery-placeholder.js"></script>
    <script src="temp/global/js/Plugin/material.js"></script>

    <script>
      (function(document, window, $){
        'use strict';

        var Site = window.Site;
        $(document).ready(function(){
          Site.run();
        });
      })(document, window, jQuery);
    </script>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-green',
          radioClass: 'iradio_square-green',
          increaseArea: '20%' /* optional */
        });
        $(".callout").delay(3000).slideUp(200, function() {
          $(this).remove();
        });
      });
    </script>
  </body>
  </html>
