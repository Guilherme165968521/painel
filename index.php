<?php 
include_once "./variadas/verificacoes.php";

if (getServerProperty("manutencaoPainel", 0)) {
  header("Location: manutencao.php");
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

  <!-- Plugins -->
  <link rel="stylesheet" href="temp/global/vendor/animsition/animsition.css">
  <link rel="stylesheet" href="temp/global/vendor/asscrollable/asScrollable.css">
  <link rel="stylesheet" href="temp/global/vendor/switchery/switchery.css">
  <link rel="stylesheet" href="temp/global/vendor/intro-js/introjs.css">
  <link rel="stylesheet" href="temp/global/vendor/slidepanel/slidePanel.css">
  <link rel="stylesheet" href="temp/global/vendor/flag-icon-css/flag-icon.css">
  <link rel="stylesheet" href="temp/assets/examples/css/pages/login-v2.css">


  <!-- Fonts -->
  <link rel="stylesheet" href="temp/global/fonts/web-icons/web-icons.min.css">
  <link rel="stylesheet" href="temp/global/fonts/brand-icons/brand-icons.min.css">
  <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>

    <!--[if lt IE 9]>
    <script src="temp/global/vendor/html5shiv/html5shiv.min.js"></script>
  <![endif]-->

    <!--[if lt IE 10]>
    <script src="temp/global/vendor/media-match/media.match.min.js"></script>
    <script src="temp/global/vendor/respond/respond.min.js"></script>
  <![endif]-->

  <!-- Scripts -->
  <script src="temp/global/vendor/breakpoints/breakpoints.js"></script>
  <script>
    Breakpoints();
  </script>
</head>
<body class="animsition page-login-v2 layout-full page-dark">

  <style>
    body {
      background: transparent;
    }
  </style>
  <!-- Page -->
  <div class="page" data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content">
     <?php 
     if (isset($_GET["result"])) {
      $result = $_GET["result"];
      $result_message = "Aconteceu um problema, tente novamente mais tarde!";
      $result_type = "danger";
      switch ($result) {
        case "cant_connect":
        $result_message = "Não é possível se conectar agora, tente novamente em alguns minutos!";
        break;
        case "invalid_user_or_pass":
        $result_type = "danger";
        $result_message = "Usuário ou/e senha incorreto(s).";
        break;
        case "blocked":
        $result_type = "danger";
        $result_message = "Usuário bloqueado, contacte seu revendedor.";
        break;
        case "insufficient_permission":
        $result_type = "danger";
        $result_message = "Você não tem permissão para acessar o painel office!";
        break;
        case "password_changed":
        $result_type = "success";
        $result_message = "Senha alterada com sucesso, conecte-se.";
        break;
        case "conta_expirada":
        $result_type = "danger";
        $result_message = "Sua conta está expirada ou bloqueada, por favor renove!";
        break;
        case "detalhes_invalidos":
        $result_type = "danger";
        $result_message = "Usuario ou Senha não conferem";
        break;
      }
      echo "            <div class=\"alert alert-";
      echo $result_type;
      echo " alert-dismissible\">\n              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>\n              <i class=\"icon fa fa-check\"></i>\n              ";
      echo $result_message;
      echo "            </div>\n          ";
    }
    ?>
    <div class="page-brand-info">
      <div class="brand">
        <img class="brand-img" src="<?php echo !empty($logotipo) ? $logotipo : LOGOTIPO_LOGIN; ?>" alt="<?php echo LOGOTIPO_TITULO; ?>" alt="...">
        <h2 class="brand-text font-size-40"><?php echo !empty($titulo) ? $titulo : $server_name ?></h2>
      </div>
      <p class="font-size-20">Sejam todos bem vindos, aqui você encontra os melhores conteúdos. Entre com seus dados ao lado!</p>
    </div>

    <div class="page-login-main animation-slide-right animation-duration-1">
      <div class="brand hidden-md-up">
        <img class="brand-img" src="<?php echo !empty($logotipo) ? $logotipo : LOGOTIPO_LOGIN; ?>" alt="<?php echo LOGOTIPO_TITULO; ?>" alt="...">
        <h3 class="brand-text font-size-40"><?php echo !empty($titulo) ? $titulo : $server_name ?></h3>
      </div>
      <h3 class="font-size-24">Seja bem vindo</h3>
      <p>Divirta-se com os melhores conteúdos!</p>

      <form method="post" action="index.php">
        <input type="hidden" class="form-control" value="<?php echo $resselerID; ?>" name="idrevenda" />
        <div class="form-group">
          <input type="text" class="form-control" name="username" />
          <label class="floating-label">Usuário/Login da xtream</label>
        </div>
        <div class="form-group">
          <input type="password" class="form-control" name="password" />
          <label class="floating-label">Senha/Login da xtream</label>
        </div>
        <div class="form-group clearfix">
          <div class="checkbox-custom checkbox-inline checkbox-primary float-left">
            <input type="checkbox" id="rememberMe" name="rememberMe">
            <label for="rememberMe">Remember me</label>
          </div>
          <a class="float-right" href="reset_pass.php">Recuperar senha!</a>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Realizar Login</button>
      </form>


      <footer class="page-copyright">
        <p><?php if(!empty($copyright)){echo $copyright;}else{echo "Reservado a i9 - Team";} ?></p>
        <p>© <?php echo date("Y"); ?>. All RIGHT RESERVED.</p>
        
      </footer>
    </div>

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
