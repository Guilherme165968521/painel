<?php
include_once "./system/functions.php";
startSession();
if (!isset($_GET["key"])) {
  exit;
}
$key = $_GET["key"];
if (!getServerProperty("automatic_test", 0)) {
  header('Location: auto-teste-bloqueado.php?key='.$key.'');
  exit;
}

$current_date = date("m/d/Y");
$disabled_days = getServerProperty("disabled_days_automatic_test", "");
if (strpos($disabled_days, $current_date) !== false) {
  header('Location: auto-teste-bloqueado.php?key='.$key.'');
  exit;
}


$result = getUserPropertyByValue("test_key", $key);
$result = getUserPropertyByValue("test_key", $key);
$idUsuario = getUserByID($result["userid"]);
// var_dump($idUsuario['id']); die();
$logotipo = getUserProperty($idUsuario['id'], "logotipo");
$titulo = getUserProperty($idUsuario['id'], "nomePainel");
$copyright = getUserProperty($idUsuario['id'], "copyright");
//var_dump($titulo); die();

if (!$result) {
  exit;
}


$reseller = getUserByID($result["userid"]);


if (!$reseller) {
  exit;
}


if (!isAdmin($reseller) && $reseller["credits"] < getServerProperty("automatic_test_min_credits", 0)) {
  header("Location: ./credito-insuficiente.php");
  exit;
}


$server_name = getServerProperty("server_name");
$automatic_test_packages = json_decode(getServerProperty("automatic_test_packages", json_encode(array())), true);
$random_name = getServerProperty("random_name_automatic_test", 0);

if (isset($_POST["email"]) && isset($_POST["package_id"])) {
  //var_dump($_POST['package_id']); die();
  $username = random_str(6);
  if (!$random_name) {
    if (!isset($_POST["username"])) {
      header("location: ?key=" . $key . "&result=invalid_username");
      exit;
    }
    $username = $_POST["username"];
    $username = str_replace(" ", "_", $username);
    if (strlen($username) < 6 || 255 < strlen($username)) {
      header("location: ?key=" . $key . "&result=invalid_username");
      exit;
    }
  }
  $email = $_POST["email"];
  $package_id = intval($_POST["package_id"]);
  $package = getPackageByID($package_id);


  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("location: ?key=" . $key . "&result=invalid_email");
    exit;
  }


  if (getServerProperty("only_valid_emails_automatic_test", 0) && strpos($email, "@hotmail") === false && strpos($email, "@outlook") === false && strpos($email, "@gmail") === false && strpos($email, "@icloud") === false) {
    header("location: ?key=" . $key . "&result=just_verified_emails");
    exit;
  }


  if ($package && $package["is_trial"]) {


    if (!in_array($email, unserialize(ALLOWED_EMAILS)) && existTest($email)) {
      header("location: ?key=" . $key . "&result=used_email");
      exit;
    }


    if (insertTest($email)) {
      $duration = $package["trial_duration"] . " " . $package["trial_duration_in"];
      $password = random_str(6);
      if (createClient($result["userid"], $username, $password, $duration, $package["bouquets"], "Criado com Gerador Automatico", 1)) {
        insertRegUserLog($reseller["id"], $username, $password, "[<b>PainelDoRevendedor</b> -> <u>Nova Linha</u>] com o pacote [" . $package["package_name"] . "]. Tinha: <font color=\"green\">" . $reseller["credits"]."</font> -> Ficou com: <font color=\"red\">" . $reseller["credits"] . "</font>");
        $list_link = GetList($username, $password);
        $email_messages = json_decode(getServerProperty("email_messages"), true);
        $whatsapp = getUserProperty($result["userid"], "whatsapp");
        $telegram = getUserProperty($result["userid"], "telegram");
        $auto_test_subject = str_replace(array("{USERNAME}", "{PASSWORD}", "{SERVER_NAME}"), array($username, $password, $server_name), $email_messages["auto_test_subject"]);
        $auto_test_message = str_replace(array("{USERNAME}", "{PASSWORD}", "{LIST_LINK}", "{SERVER_NAME}", "{RESELLER_EMAIL}", "{WHATSAPP}", "{TELEGRAM}"), array($username, $password, $list_link, $server_name, $reseller["email"], $whatsapp, $telegram), $email_messages["auto_test_message"]);


        if (smtpmailer($email, $auto_test_subject, $auto_test_message)) {
          header("location: ?key=" . $key . "&result=success");
        }


      } else {
        header("location: ?key=" . $key . "&result=exist_user");
      }
    }
  }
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
  <link rel="stylesheet" href="temp/global/vendor/toastr/toastr.css">
  <link rel="stylesheet" href="temp/assets/examples/css/advanced/toastr.css">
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
  <link rel="stylesheet" href="temp/global/vendor/animsition/animsition.css">
  <link rel="stylesheet" href="temp/global/vendor/asscrollable/asScrollable.css">
  <link rel="stylesheet" href="temp/global/vendor/switchery/switchery.css">
  <link rel="stylesheet" href="temp/global/vendor/intro-js/introjs.css">
  <link rel="stylesheet" href="temp/global/vendor/slidepanel/slidePanel.css">
  <link rel="stylesheet" href="temp/global/vendor/flag-icon-css/flag-icon.css">
  <link rel="stylesheet" href="temp/assets/examples/css/pages/register.css">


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
<body class="animsition page-register layout-full page-dark">
  <?php  
  if (isset($_GET["result"])) {
    $result = $_GET["result"];
    $result_message = "Aconteceu um problema, tente novamente mais tarde!";
    $result_type = "warning";
    switch ($result) {
      case "success":
      $result_type = "success";
      $result_message = "Teste criado com sucesso, verifique seu e-mail!";
      break;
      case "invalid_email":
      $result_message = "O e-mail escolhido é invalido!";
      break;
      case "just_verified_emails":
      $result_message = "Apenas e-mails válidos(@gmail, @hotmail, @outlook e @icloud)!";
      break;
      case "used_email":
      $result_message = "Você só pode criar um teste!";
      break;
      case "exist_user":
      $result_message = "Já existe um usuário com este nome, tente outro.";
      break;
    }
    echo'<div id="toast-bottomFullWidth" class="toast-bottom-center" aria-live="polite" role="alert"><div class="toast toast-'.$result_type.'" style=""><div class="toast-message">'.$result_message.'</div></div></div>';
  }
  ?>

  <!-- Page -->
  <div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content vertical-align-middle animation-slide-top animation-duration-1">
      <div class="brand">
        <img class="logotipoclass" src="<?php echo !empty($logotipo) ? $logotipo : LOGOTIPO_PAINEL; ?>" alt="<?php echo !empty($titulo) ? $titulo : $server_name ?>">
        <h2 class="brand-text"><?php echo !empty($titulo) ? $titulo : $server_name ?></h2>
      </div>
      <p>Crie agora seu teste gratuito!</p>
      <?php 
      $current_date = date("m/d/Y");
      $disabled_days = getServerProperty("disabled_days_automatic_test", "");
      if (strpos($disabled_days, $current_date) !== false) {
        echo '<div class="card text-center">
        <div class="card-block">
        <h4 class="card-title">Teste automático temporariamente desativado!!!</h4>
        <p class="card-text">O teste foi desativado por motivos de exesso de testes gerados!</p>
        </div>
        </div>';
      } else {
        echo "<form method='post' role='form'>
        <div class='form-group'>
        <label class='sr-only' for='email'>E-mail</label>
        <input type='email' class='form-control' required='' autocomplete='off' maxlength='255' name='email' placeholder='Digite seu e-mail'>
        </div>";
        if (!$random_name) {
          echo "<div class='form-group'>
          <label class='sr-only' for='username'>Usuario</label>
          <input type='text' class='form-control' required='' autocomplete='off' maxlength='255' name='username' placeholder='Digite um usuário'>
          </div>";
        }

        ?>
        <div class='form-group'>
          <label class='sr-only' for='plan_id'>Escolha seu plano</label>
          <select class='form-control' name='package_id' required=''>
            <?php  
            $packages = getPackages();
            //var_dump($packages); die();
            foreach ($packages as $current_package) {
              if (in_array($current_package["id"], $automatic_test_packages)) {
                echo "<option value='".$current_package['id']."'>".$current_package['package_name']."</option>";
              }
            }
          }?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Gerar Teste</button>
    </form>



    <footer class="page-copyright page-copyright-inverse">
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
<script src="temp/global/js/Plugin/animate-list.js"></script>
<script src="temp/global/js/Plugin/toastr.js"></script>
<script src="temp/global/vendor/toastr/toastr.js"></script>
<script type="text/javascript">
  $("#toast-bottomFullWidth").show();
  setTimeout(function () {
    $("#toast-bottomFullWidth").fadeOut();
  }, 6000);
</script>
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
