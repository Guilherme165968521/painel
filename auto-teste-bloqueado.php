<?php  
include_once "./system/functions.php";
startSession();
if (!isset($_GET["key"])) {
    header('Location: index.php');
    exit;
}
$key = $_GET["key"];


$result = getUserPropertyByValue("test_key", $key);
$result = getUserPropertyByValue("test_key", $key);
$idUsuario = getUserByID($result["userid"]);
// var_dump($idUsuario['id']); die();
$server_name = getServerProperty("server_name");
$logotipo = getUserProperty($idUsuario['id'], "logotipo");
$titulo = getUserProperty($idUsuario['id'], "nomePainel");
$copyright = getUserProperty($idUsuario['id'], "copyright");
//var_dump($titulo); die();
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
    
    <link rel="apple-touch-icon" href="./temp/assets/images/apple-touch-icon.png">
    <link rel="shortcut icon" href="./temp/assets/images/favicon.ico">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="./temp/global/css/bootstrap.min.css">
    <link rel="stylesheet" href="./temp/global/css/bootstrap-extend.min.css">
    <link rel="stylesheet" href="./temp/assets/css/site.min.css">
    
    <!-- Plugins -->
    <link rel="stylesheet" href="./temp/global/vendor/animsition/animsition.css">
    <link rel="stylesheet" href="./temp/global/vendor/asscrollable/asScrollable.css">
    <link rel="stylesheet" href="./temp/global/vendor/switchery/switchery.css">
    <link rel="stylesheet" href="./temp/global/vendor/intro-js/introjs.css">
    <link rel="stylesheet" href="./temp/global/vendor/slidepanel/slidePanel.css">
    <link rel="stylesheet" href="./temp/global/vendor/flag-icon-css/flag-icon.css">
    <link rel="stylesheet" href="./temp/assets/examples/css/pages/errors.css">
    
    
    <!-- Fonts -->
    <link rel="stylesheet" href="./temp/global/fonts/web-icons/web-icons.min.css">
    <link rel="stylesheet" href="./temp/global/fonts/brand-icons/brand-icons.min.css">
    <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>
    
    <!--[if lt IE 9]>
    <script src="./temp/global/vendor/html5shiv/html5shiv.min.js"></script>
<![endif]-->

    <!--[if lt IE 10]>
    <script src="./temp/global/vendor/media-match/media.match.min.js"></script>
    <script src="./temp/global/vendor/respond/respond.min.js"></script>
<![endif]-->

<!-- Scripts -->
<script src="./temp/global/vendor/breakpoints/breakpoints.js"></script>
<script>
  Breakpoints();
</script>
</head>
<body class="animsition page-error page-error-400 layout-full">
    <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->


    <!-- Page -->
    <div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
      <div class="page-content vertical-align-middle">
        <header>
          <h1 class="animation-slide-top">Desativado!</h1>
          <p>O teste foi desativado temporariamente devido a Jogos ou Eventos importantes.</p>
      </header>
      <p class="error-advise"><?php echo !empty($titulo) ? $titulo : $server_name ?></p>
      <footer class="page-copyright">

      </footer>
  </div>
</div>
<!-- End Page -->


<!-- Core  -->
<script src="./temp/global/vendor/babel-external-helpers/babel-external-helpers.js"></script>
<script src="./temp/global/vendor/jquery/jquery.js"></script>
<script src="./temp/global/vendor/popper-js/umd/popper.min.js"></script>
<script src="./temp/global/vendor/bootstrap/bootstrap.js"></script>
<script src="./temp/global/vendor/animsition/animsition.js"></script>
<script src="./temp/global/vendor/mousewheel/jquery.mousewheel.js"></script>
<script src="./temp/global/vendor/asscrollbar/jquery-asScrollbar.js"></script>
<script src="./temp/global/vendor/asscrollable/jquery-asScrollable.js"></script>
<script src="./temp/global/vendor/ashoverscroll/jquery-asHoverScroll.js"></script>

<!-- Plugins -->
<script src="./temp/global/vendor/switchery/switchery.js"></script>
<script src="./temp/global/vendor/intro-js/intro.js"></script>
<script src="./temp/global/vendor/screenfull/screenfull.js"></script>
<script src="./temp/global/vendor/slidepanel/jquery-slidePanel.js"></script>

<!-- Scripts -->
<script src="./temp/global/js/Component.js"></script>
<script src="./temp/global/js/Plugin.js"></script>
<script src="./temp/global/js/Base.js"></script>
<script src="./temp/global/js/Config.js"></script>

<script src="./temp/assets/js/Section/Menubar.js"></script>
<script src="./temp/assets/js/Section/GridMenu.js"></script>
<script src="./temp/assets/js/Section/Sidebar.js"></script>
<script src="./temp/assets/js/Section/PageAside.js"></script>
<script src="./temp/assets/js/Plugin/menu.js"></script>

<script src="./temp/global/js/config/colors.js"></script>
<script src="./temp/assets/js/config/tour.js"></script>
<script>Config.set('assets', './temp/assets');</script>

<!-- Page -->
<script src="./temp/assets/js/Site.js"></script>
<script src="./temp/global/js/Plugin/asscrollable.js"></script>
<script src="./temp/global/js/Plugin/slidepanel.js"></script>
<script src="./temp/global/js/Plugin/switchery.js"></script>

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
