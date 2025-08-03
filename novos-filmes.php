<?php

include_once './system/functions.php';
isLogged();
$logged_user = getLoggedUser();
if (!isAdmin($logged_user) && getServerProperty("manutencaoPainel", 0)) {
  header("Location: ./sair.php");
  exit();
}
$logotipo = getUserProperty($logged_user['id'], "logotipo");
$titulo = getUserProperty($logged_user['id'], "nomePainel");
$copyright = getUserProperty($logged_user['id'], "copyright");
if (!isAdmin($logged_user) && !isUltra($logged_user) && !isMaster($logged_user)) {
  header("Location: ./index.php");
  exit;
}
$server_name = getServerProperty("server_name");


/* pegar todos os registros inicialmente */
$regs = buscarNovosFilmes();
//var_dump(count($regs));die();

$registros_pag = 8;
$paginas = 0;

for($i = 1;$i < count($regs); $i++){

  $rs = ceil(count($regs) / $i); /*achar a qtde de  paginas referente a qtde de registros configurada */

  if(ceil($rs) <= $registros_pag){ /* se for menor igual aos regstros configurados */

    /* nums paginas */
    $paginas = $i; /* o divisor que resulta na qtde de registros configurada é o numero de paginas */
    break;

  }

}
//var_dump($paginas);die();

/* total de regitros por pagina */
$qtde_pag = (int) $paginas;
$informacoes = array();
$params = array();
if(isset($_POST['pg']) && isset($_POST['indice']) && isset($_POST['pg_atual'])){

  $pag_atual = $_POST['pg_atual'];

  $params = (object) array(
    "pg" => $_POST['pg'],
    "indice" => $_POST['indice']
  );

  $informacoes = buscarNovosFilmes($params);

}else{

  /* primeira pesquisa (página) */
  $params = (object) array(
    "pg" => 0,
    "indice" => $registros_pag
  );

  $informacoes = buscarNovosFilmes($params);

}



//var_dump($informacoes[1]);die();
?>
<!DOCTYPE html>
<html class="no-js css-menubar" lang="en">
<head>
  <style type="text/css">
    .paragrafo1{

      color: #ff0000;

    }
  </style>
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
  <link rel="stylesheet" href="temp/assets/css/responsive.bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="temp/assets/css/responsive.dataTables.min.css"/>



  <!-- Plugins -->
  <link rel="stylesheet" href="temp/global/vendor/animsition/animsition.css">
  <link rel="stylesheet" href="temp/global/vendor/asscrollable/asScrollable.css">
  <link rel="stylesheet" href="temp/global/vendor/switchery/switchery.css">
  <link rel="stylesheet" href="temp/global/vendor/intro-js/introjs.css">
  <link rel="stylesheet" href="temp/global/vendor/slidepanel/slidePanel.css">
  <link rel="stylesheet" href="temp/global/vendor/flag-icon-css/flag-icon.css">
  <link rel="stylesheet" href="temp/global/vendor/footable/footable.core.css">
  <link rel="stylesheet" href="temp/assets/examples/css/tables/footable.css">


  <!-- Fonts -->
  <link rel="stylesheet" href="temp/global/fonts/font-awesome/font-awesome.css">
  <link rel="stylesheet" href="temp/global/fonts/web-icons/web-icons.min.css">
  <link rel="stylesheet" href="temp/global/fonts/brand-icons/brand-icons.min.css">
  <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">


  <!-- Scripts -->
  <script src="temp/global/vendor/breakpoints/breakpoints.js"></script>
  <script>
    Breakpoints();
  </script>
</head>
<?php 
include_once "./incluir/menu_lateral.php";
?>


<!-- Page -->
<!-- Page -->
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Banners novos filmes</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Painel</a></li>

      <li class="breadcrumb-item active">Novos filmes</li>
    </ol>
    <div class="page-header-actions">

    </div>
  </div>

  <!-- Page Content -->
  <div class="page-content container-fluid">
    <div class="row">

      <!-- Example Card Decks -->

      <?php  


      
      foreach ($informacoes as $value) { ?>
        <div class="col-xl-3 col-md-6">
          <div class="card card-shadow">
            <div class="card-blockp-20">
              <img class="card-img-top w-full" src="<?php echo $value['diretorio_imagem']; ?>" alt="<?php echo $value['titulo']; ?>">
              <div class="card-block text-center">
                <h4 class="card-title"><?php echo $value['titulo']; ?></h4>
                <p class="card-text"><?php echo $value['diretorio_servidor']; ?></p>
                <p class="card-text hidden-md-down"><?php echo $value['comentario']; ?></p>
                <p class="card-text">
                  <small class="text-muted">Atualizado no dia: <?php echo $value['data'].$value['hora']; ?></small>
                </p>
                <a href="<?php echo $value['diretorio_imagem']; ?>"﻿ download>

                  <div class="container text-center">
                    <button type="button" class="btn btn-animate btn-animate-vertical btn-success center-block">
                      <span><i class="icon wb-download" aria-hidden="true"></i>Baixar imagem</span>
                    </button></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>


        <!-- End Example Card Decks -->

      </div>
      <div class="row">
        <div class="col-xl-12" id="ID-DA-POSTAGEM">
          <div class="card">
            <ul class="pagination pagination-no-border ">
              <li class="active page-item">
                <a class="page-link" href="javascript:void(0)" aria-label="Previous">
                  <span aria-hidden="true">«</span>
                </a>
              </li>
              <?php

              /* pg = qtde de registros anteriores   ( mostar pagina atual )    indice = qtde por pagina */
              $pag = 1;
              $active = "";
              $css_view = " link_view ";
              $css_hide = " link_hide ";
              for($y=0; $y <= $qtde_pag; $y++) {

                                 // echo "<a href='novos-filmes.php?pg=".(int)($y * $qtde_pag)."&indice=". (int) $qtde_pag."'> ".$pag."</a> ";

                if($pag <= $qtde_pag){

                  if($pag_atual == $pag){

                    $active = " active ";
                    $pag_atual = 0;
                  }

                  /* condição para aplicar classe css de exibição ou omitir o item */
                  if($pag_atual == ($pag - 1)){

                  }


                  echo "<form action='novos-filmes.php' method='post' id='form_pags_".$y."'>
                                  <input type='hidden' name='pg_atual' value='".$pag."'>
                                  <input type='hidden' name='pg' value='".(int)($y * $registros_pag)."'>
                                  <input type='hidden' name='indice' value='".$registros_pag."'>
                            <li class='".$active." page-item  '>

                                  <a class='page-link' href='javascript:form_pags_".$y.".submit();'>".$pag."<span class='sr-only'>".$pag."</span></a>
                            </li>
                        </form>";


                  $pag++;
                }
                $active = "";
              }
              ?>
              <li class="active page-item">
                <a class="page-link" href="javascript:void(0)" aria-label="Next">
                  <span aria-hidden="true">»</span>
                </a>
              </li>
            </ul>
          </div>
        </div>



      </div>
      <!-- End Page Content -->
    </div>
  </div>
</div>
<!-- End Page -->


<!-- Footer -->
<footer class="site-footer">
  <?php 
  include_once "./incluir/footer.php";
  ?>
</footer>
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
<script src="temp/global/vendor/moment/moment.min.js"></script>
<script src="temp/global/vendor/footable/footable.min.js"></script>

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

<script src="temp/assets/examples/js/tables/footable.js"></script>
<script src="temp/assets/js/bootbox.js"></script>
<script src="temp/assets/js/bootbox.min.js"></script>

<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
</body>
</html>
