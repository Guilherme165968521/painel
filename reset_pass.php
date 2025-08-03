<?php 
include_once "./variadas/verificacoes.php";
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
    
    <!-- Plugins -->
    <link rel="stylesheet" href="temp/global/vendor/animsition/animsition.css">
    <link rel="stylesheet" href="temp/global/vendor/asscrollable/asScrollable.css">
    <link rel="stylesheet" href="temp/global/vendor/switchery/switchery.css">
    <link rel="stylesheet" href="temp/global/vendor/intro-js/introjs.css">
    <link rel="stylesheet" href="temp/global/vendor/slidepanel/slidePanel.css">
    <link rel="stylesheet" href="temp/global/vendor/flag-icon-css/flag-icon.css">
    <link rel="stylesheet" href="temp/assets/examples/css/pages/forgot-password.css">
    
    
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
<body class="animsition page-forgot-password layout-full">
    <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->


    <!-- Page -->
    <div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
      <div class="page-content vertical-align-middle animation-slide-top animation-duration-1">
        <h2>RECUPERAR MINHA SENHA</h2>
        <p>Coloque seu endereço de e-mail no campo abaixo</p>

        <form method="post" role="form">
          <div class="form-group">
            <input type="email" class="form-control" id="inputEmail" name="email" placeholder="Insira seu e-mail">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-block">Resetar minha senha</button>
            <a class="btn btn-primary btn-block" href="index.php" role="button">Cancelar recuperacão</a>
        </div>
    </form>

    <footer class="page-copyright">
      <p>Reservado a i9 - Team</p>
      <p>© 2019. All RIGHT RESERVED.</p>
  </footer>
</div>
</div>
<!-- End Page -->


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

<script>
  (function(document, window, $){
    'use strict';
    
    var Site = window.Site;
    $(document).ready(function(){
      Site.run();
  });
})(document, window, jQuery);
</script>
</body>
</html>
