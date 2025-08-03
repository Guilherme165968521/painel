<?php

include_once './system/functions.php';
isLogged();
$logged_user = getLoggedUser();
if (!isAdmin($logged_user) && getServerProperty("manutencaoPainel", 0)) {
  header("Location: ./sair.php");
  exit();
}
$server_name   = getServerProperty("server_name");
$server_dns    = getServerDNS();
$serverrr      = serverMonitoracao();
//$resultado     = canaisOnOff();

$canaisOnline  = $resultado[0];
$canaisOffline = $resultado[1];

// echo '<pre>'; var_dump(array_count_values($tipos)); die(); echo '</pre>';

$totalFilmes            = count(totalDeFilmes());
$totalSeries            = count(totalDeSeries());
$fast_packages          = json_decode(getServerProperty("fast_packages"), true);
$sales                  = getSalesShart($logged_user); 
$fixed_informations     = getServerProperty("fixed_informations");
$fixed_informations2    = getServerProperty("fixed_informations2");
$logotipo               = getUserProperty($logged_user['id'], "logotipo");
$titulo                 = getUserProperty($logged_user['id'], "nomePainel");
$copyright              = getUserProperty($logged_user['id'], "copyright");
// APLICATIVOS
$nomeAppPlayStore1  = getServerProperty("nomeAppPlayStore1");
$nomeAppPlayStore2  = getServerProperty("nomeAppPlayStore2");
$nomeAppPlayStore3  = getServerProperty("nomeAppPlayStore3");
$nomeAppPlayStore4  = getServerProperty("nomeAppPlayStore4");
$nomeAppWindows     = getServerProperty("nomeAppWindows");
$nomeAppWebPlayer   = getServerProperty("nomeAppWebPlayer");
$urlAppPlayStore1   = getServerProperty("urlAppPlayStore1");
$urlAppPlayStore2   = getServerProperty("urlAppPlayStore2");
$urlAppPlayStore3   = getServerProperty("urlAppPlayStore3");
$urlAppPlayStore4   = getServerProperty("urlAppPlayStore4");
$urlAppDireto1      = getServerProperty("urlAppDireto1");
$urlAppDireto2      = getServerProperty("urlAppDireto2");
$urlAppDireto3      = getServerProperty("urlAppDireto3");
$urlAppDireto4      = getServerProperty("urlAppDireto4");
$urlAppWindows      = getServerProperty("urlAppWindows");
$urlAppWebPlayer    = getServerProperty("urlAppWebPlayer");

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
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
  <link rel="stylesheet" href="temp/global/vendor/ladda/ladda.css">
  <link rel="stylesheet" href="temp/assets/examples/css/uikit/buttons.css">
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
  <link rel="stylesheet" href="temp/global/vendor/chartist/chartist.css">
  <link rel="stylesheet" href="temp/global/vendor/aspieprogress/asPieProgress.css">
  <link rel="stylesheet" href="temp/global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.css">
  <link rel="stylesheet" href="temp/assets/examples/css/dashboard/ecommerce.css">
  <link rel="stylesheet" href="temp/assets/examples/css/uikit/progress-bars.css">

  <!-- Fonts -->
  <link rel="stylesheet" href="temp/global/fonts/font-awesome/font-awesome.css">
  <link rel="stylesheet" href="temp/global/fonts/web-icons/web-icons.min.css">
  <link rel="stylesheet" href="temp/global/fonts/brand-icons/brand-icons.min.css">
  <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,700,300italic'>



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
<div class="page">
  <div class="page-content container-fluid">
    <div class="row">
      <!-- First Row -->
      <div class="col-xl-3 col-md-6 info-panel">
        <div class="card card-shadow">
          <div class="card-block bg-white p-20">
            <button type="button" class="btn btn-floating btn-sm btn-info">
              <i class="icon wb-users"></i>
            </button>
            <span class="ml-15 font-weight-600 font-size-20">Clientes e testes</span>
            <div class="content-text text-center mb-0">
              <span class="font-size-40 font-weight-100"><?php 
              echo number_format(getClientsCount($logged_user), 0, ",", ",");
              ?></span>
              <p class="blue-grey-400 font-weight-100 m-0">Total de clientes e testes ativos</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 info-panel">
        <div class="card card-shadow">
          <div class="card-block bg-white p-20">
            <button type="button" class="btn btn-floating btn-sm btn-danger">
              <i class="icon fa-user"></i>
            </button>
            <span class="ml-15 font-weight-600 font-size-20">Clientes ativos</span>
            <div class="content-text text-center mb-0">
              <span class="font-size-40 font-weight-100"><?php 
              echo number_format(getActiveCount($logged_user), 0, ",", ",");
              ?></span>
              <p class="blue-grey-400 font-weight-100 m-0">Total de clientes oficiais ativos</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 info-panel">
        <div class="card card-shadow">
          <div class="card-block bg-white p-20">
            <button type="button" class="btn btn-floating btn-sm btn-success">
              <i class="icon wb-shopping-cart"></i>
            </button>
            <span class="ml-15 font-weight-600 font-size-20">Vendas de hoje</span>
            <div class="content-text text-center mb-0">
              <span class="font-size-40 font-weight-100"><?php 
              echo number_format(getNewClientsCount($logged_user), 0, ",", ",");
              ?></span>
              <p class="blue-grey-400 font-weight-100 m-0">Total de contas vendidas hoje </p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 info-panel">
        <div class="card card-shadow">
          <div class="card-block bg-white p-20">
            <button type="button" class="btn btn-floating btn-sm btn-warning">
              <i class="icon wb-reload"></i>
            </button>
            <span class="ml-15 font-weight-600 font-size-20">Testes criados</span>
            <div class="content-text text-center mb-0">
              <span class="font-size-40 font-weight-100"><?php 
              echo number_format(getTrialClientsCount($logged_user), 0, ",", ",");
              ?></span>
              <p class="blue-grey-400 font-weight-100 m-0">Total de testes ativos ou expirados</p>
            </div>
          </div>
        </div>
      </div>
      <?php 
      if (getServerProperty("apiDash", 0)) {
        ?>
        <div class="col-xl-3 col-md-6 info-panel">
          <div class="card card-shadow">
            <div class="card-block bg-white p-20">
              <button type="button" class="btn btn-floating btn-sm btn-success">
                <i class="icon wb-power"></i>
              </button>
              
              <span class="ml-15 font-weight-600 font-size-20">Canais online</span>
              <div class="content-text text-center mb-0">
                <span class="font-size-40 font-weight-100"><?php echo $canaisOnline; ?></span>
                <p class="blue-grey-400 font-weight-100 m-0">Total de canais online</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 info-panel">
          <div class="card card-shadow">
            <div class="card-block bg-white p-20">
              <button type="button" class="btn btn-floating btn-sm btn-danger">
                <i class="icon wb-power"></i>
              </button>
              <span class="ml-15 font-weight-600 font-size-20">Canais offline</span>
              <div class="content-text text-center mb-0">
                <span class="font-size-40 font-weight-100"><?php echo $canaisOffline; ?></span>
                <p class="blue-grey-400 font-weight-100 m-0">Total de canais offline</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 info-panel">
          <div class="card card-shadow">
            <div class="card-block bg-white p-20">
              <button type="button" class="btn btn-floating btn-sm btn-primary">
                <i class="icon wb-play"></i>
              </button>
              <span class="ml-15 font-weight-600 font-size-20">Total de filmes</span>
              <div class="content-text text-center mb-0">
                <span class="font-size-40 font-weight-100"><?php echo $totalFilmes; ?></span>
                <p class="blue-grey-400 font-weight-100 m-0">Total de filmes no servidor</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 info-panel">
          <div class="card card-shadow">
            <div class="card-block bg-white p-20">
              <button type="button" class="btn btn-floating btn-sm btn-primary">
                <i class="icon wb-play"></i>
              </button>
              <span class="ml-15 font-weight-600 font-size-20">Total de séries</span>
              <div class="content-text text-center mb-0">
                <span class="font-size-40 font-weight-100"><?php echo $totalSeries; ?></span>
                <p class="blue-grey-400 font-weight-100 m-0">Total de séries no servidor</p>
              </div>
            </div>
          </div>
        </div>


      <?php  }?>
      <!-- End First Row -->
      
      <?php  
      if (isAdmin($logged_user)) {
        ?>
        <?php  
        foreach ($serverrr as $key => $value) {
          $nome = $value['server_name'];
          $status = $value['status'];
          $cpu = $value['cpu'];
          $ip = $value['server_ip'];
          $httpPortas = $value['http_broadcast_port'];
          $down = round($value['down']);
          $up = round($value['up']);
          $uptime = str_replace('"','',$value['uptime']);
          
          ?>
          <div class="col-sm-12 col-md-4 col-xl-3">
            <div class="alert alert-alt alert-primary alert-dismissible" role="alert">


              <div class="example">
                <ul class="list-unstyled">
                  <li class="mb-20">
                    <!-- <input type="hidden" class="svname" value="<?php echo $nome; ?>"> 
                    <a href="#" class="btpower" data-trigger="hover" data-toggle="popover" data-content="Desligar servidor" data-placement="top" data-original-title="" title="">
                      <i class="icon icon-circle icon wb-power bg-red-600 white" aria-hidden="true" id="navSair"></i> 
                    </a>
                    <a href="#" class="btreset" data-trigger="hover" data-toggle="popover" data-content="Reiniciar servidor" data-placement="top" data-original-title="" title="">
                      <i class="icon icon-circle icon wb-replay bg-red-600 white" aria-hidden="true" id="navSair"></i> 
                    </a> -->
                    <button type="button" class="btn btn-block bg-purple-600 text-white"><?php echo $nome; ?></button>
                  </li>
                  <li class="mb-20">
                    <div class="float-left color-box bg-<?php echo $status = 1 ? 'green' : 'red'; ?>-500"></div>
                    <div class="ml-35">
                      <p class="font-size-14 grey-600 m-0">Status do servidor</p>
                      <span id="server_status" class="font-size-12"><b>

                        <?php echo $status = 1 ? 'Online' : 'Offline'; ?>

                      </b></span>
                    </div>
                  </li>


                  <li class="mb-20">
                    <div class="float-left color-box bg-purple-600"></div>
                    <div class="ml-35">
                      <p class="font-size-14 grey-600 m-0">Uso de cpu</p>
                      <span class="font-size-12"><b><?php echo $cpu.'%'; ?></b></span>
                    </div>
                  </li>

                  <li class="mb-20">
                    <div class="float-left color-box bg-purple-600"></div>
                    <div class="ml-35">
                      <p class="font-size-14 grey-600 m-0">Uso de download</p>
                      <span class="font-size-12"><b><?php echo $down.' - Mbps'; ?></b></span>
                    </div>
                  </li>

                  <li class="mb-20">
                    <div class="float-left color-box bg-purple-600"></div>
                    <div class="ml-35">
                      <p class="font-size-14 grey-600 m-0">Uso de Upload</p>
                      <span class="font-size-12"><b><?php echo $up.' - Mbps'; ?></b></span>
                    </div>
                  </li>

                  <li class="mb-20">
                    <div class="float-left color-box bg-grey-300"></div>
                    <div class="ml-35">
                      <p class="font-size-14 grey-600 m-0">Uptime</p>
                      <span class="font-size-12"><b><?php echo $uptime; ?></b></span>
                    </div>
                  </li>

                  <li class="mb-20">
                    <div class="float-left color-box bg-grey-300"></div>
                    <div class="ml-35">
                      <p class="font-size-14 grey-600 m-0">Portas http</p>
                      <span class="font-size-12"><b><?php echo $httpPortas; ?></b></span>
                    </div>
                  </li>
                </ul>
              </div>

              
            </div>
          </div>
        <?php } ?>
      <?php } ?>





      <?php 
      if (getServerProperty("automatic_test", 0)) {
        ?>      
        <section class="col-md-6">
          <div class="card card-shadow">
            <div class="ribbon ribbon-clip">
              <span class="ribbon-inner">Novo</span>
            </div>
            <div class="card-block">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Teste automático</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="form-group">
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-bookmark"></i>
                      </div>
                      <input type="text" class="form-control" id="testurl" value="<?php echo getTestUrl($logged_user["id"]);?>">
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-success copytesturl" data-clipboard-target="#testurl">COPIAR</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.box-body -->
          </div>
        </section>
        <?php 
      }else{?>

        <section class="col-md-6">
          <div class="card card-shadow">
            <div class="card-block">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title text-center">Teste automático</h3>
                  <h3 class="box-title text-center" style="color: purple;">DESATIVADO !!</h3>
                </div>
              </div>
            </div>
          </div>
        </section>

      <?php  }?>     
      <?php 
      if (getServerProperty("dns", 0)) {
        ?>      
        <section class="col-md-6">
          <div class="card card-shadow">
            <div class="ribbon ribbon-clip">
              <span class="ribbon-inner">Novo</span>
            </div>
            <div class="card-block">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">DNS do servidor</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="form-group">
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-bookmark"></i>
                      </div>
                      <input type="text" class="form-control" id="copydns" value="<?php echo $server_dns; ?>">
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-success copydns" data-clipboard-target="#copydns">COPIAR</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.box-body -->
          </div>
        </section>
        <?php 
      }else{?>

        <section class="col-md-6">
          <div class="card card-shadow">
            <div class="card-block">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title text-center">DNS do servidor</h3>
                  <h3 class="box-title text-center" style="color: red;">INDISPONÍVEL !!</h3>
                </div>
              </div>
            </div>
          </div>
        </section>

      <?php  }?>  
      <?php 
      if (getServerProperty("pagLogin", 0)) {
        ?>      
        <section class="col-md-6">
          <div class="card card-shadow">
            <div class="ribbon ribbon-clip">
              <span class="ribbon-inner">Novo</span>
            </div>
            <div class="card-block">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Página de login personalizada</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="form-group">
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-bookmark"></i>
                      </div>
                      <input type="text" class="form-control" id="paglogin" value="<?php echo getPaginaLoginRevenda($logged_user["id"]); ?>">
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-success copytesturl" data-clipboard-target="#paglogin">COPIAR</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.box-body -->
          </div>
        </section>
        <?php 
      }else{?>

        <section class="col-md-6">
          <div class="card card-shadow">
            <div class="card-block">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title text-center">Página de login personalizada</h3>
                  <h3 class="box-title text-center" style="color: red;">DESATIVADO !!</h3>
                </div>
              </div>
            </div>
          </div>
        </section>

      <?php  }?>    

      <?php 
      //if (getServerProperty("pagLogin", 0)) {
      ?>      
      <section class="col-md-6">
        <div class="card card-shadow">
          <div class="ribbon ribbon-clip">
            <span class="ribbon-inner">Novo</span>
          </div>
          <div class="card-block">
            <div class="box">
              <div class="box-header with-border">
                <h3 class="box-title">Web Player personalizado</h3>
              </div>
              <!-- /.box-header -->
              <div class="box-body">
                <div class="form-group">
                  <div class="input-group">
                    <div class="input-group-addon">
                      <i class="fa fa-bookmark"></i>
                    </div>
                    <input type="text" class="form-control" id="pagweb" value="<?php echo getPaginaWebPlayer($logged_user["id"]); ?>">
                    <div class="input-group-btn">
                      <button type="button" class="btn btn-success copypagweb" data-clipboard-target="#pagweb">COPIAR</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- /.box-body -->
        </div>
      </section>
      <?php 
      //}else{?>

        <!-- <section class="col-md-6">
          <div class="card card-shadow">
            <div class="card-block">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title text-center">Página de login personalizada</h3>
                  <h3 class="box-title text-center" style="color: red;">DESATIVADO !!</h3>
                </div>
              </div>
            </div>
          </div>
        </section> -->

        <?php  //}?>  


        <div class="col-lg-12 col-sm-12 masonry-item">
          <!-- Widget -->
          <div class="card card-shadow">
            <div class="card-block">
              <p class="card-text"><?php echo $fixed_informations; ?></p>
            </div>
          </div>
          <!-- End Widget -->
        </div>

        <div class="col-lg-6 col-sm-12 masonry-item">
          <div class="row" data-plugin="masonry">
            <div class="col-md-12 col-sm-12"> 
              <div class="row">
                <div class="col-md-6 col-sm-6">
                  <!-- Card -->
                  <div class="card card-block p-30 bg-grey-700">
                    <div class="card-watermark darker font-size-80 m-15"><i class="icon fab fa-android" aria-hidden="true"></i></div>
                    <div class="counter counter-md counter-inverse text-left">
                      <div class="counter-number-group"><span class="counter-number-related text-capitalize"><?php echo $nomeAppPlayStore1;  ?></span> </div>
                      <div class="counter-label text-capitalize"><a href="<?php echo $urlAppDireto1;  ?>" class="text-white" target="_blank">Link Direto</a> / <a href="<?php echo $urlAppPlayStore1;  ?>" class="text-white" target="_blank">Link Playstore</a></div>
                    </div>
                  </div>
                  <!-- End Card --> 
                </div>
                <div class="col-md-6 col-sm-6"> 
                  <!-- Card -->
                  <div class="card card-block p-30 bg-grey-700">
                    <div class="card-watermark darker font-size-80 m-15"><i class="icon fab fa-android" aria-hidden="true"></i></div>
                    <div class="counter counter-md counter-inverse text-left">
                      <div class="counter-number-group"><span class="counter-number-related text-capitalize"><?php echo $nomeAppPlayStore2;  ?></span> </div>
                      <div class="counter-label text-capitalize"><a href="<?php echo $urlAppDireto2;  ?>" class="text-white" target="_blank">Link Direto</a> / <a href="<?php echo $urlAppPlayStore2;  ?>" class="text-white" target="_blank">Link Playstore</a></div>
                    </div>
                  </div>
                  <!-- End Card --> 
                </div>
                <div class="col-md-6 col-sm-6"> 
                  <!-- Card -->
                  <div class="card card-block p-30 bg-grey-700">
                    <div class="card-watermark darker font-size-80 m-15"><i class="icon fab fa-android" aria-hidden="true"></i></div>
                    <div class="counter counter-md counter-inverse text-left">
                      <div class="counter-number-group"><span class="counter-number-related text-capitalize"><?php echo $nomeAppPlayStore3;  ?></span> </div>
                      <div class="counter-label text-capitalize"><a href="<?php echo $urlAppDireto3;  ?>" class="text-white" target="_blank">Link Direto</a> / <a href="<?php echo $urlAppPlayStore3;  ?>" class="text-white" target="_blank">Link Playstore</a></div>
                    </div>
                  </div>
                  <!-- End Card --> 
                </div>

                <div class="col-md-6 col-sm-6"> 
                  <!-- Card -->
                  <div class="card card-block p-30 bg-grey-700">
                    <div class="card-watermark darker font-size-80 m-15"><i class="icon fab fa-android" aria-hidden="true"></i></div>
                    <div class="counter counter-md counter-inverse text-left">
                      <div class="counter-number-group"><span class="counter-number-related text-capitalize"><?php echo $nomeAppPlayStore4;  ?></span> </div>
                      <div class="counter-label text-capitalize"><a href="<?php echo $urlAppDireto4;  ?>" class="text-white" target="_blank">Link Direto  / <a href="<?php echo $urlAppPlayStore4;  ?>" class="text-white" target="_blank">Link Playstore</a></div>
                    </div>
                  </div>
                  <!-- End Card --> 
                </div>

                <div class="col-md-6 col-sm-6"> 
                  <!-- Card -->
                  <div class="card card-block p-30 bg-grey-700">
                    <div class="card-watermark darker font-size-80 m-15"><i class="icon fab fa-windows" aria-hidden="true"></i></div>
                    <div class="counter counter-md counter-inverse text-left">
                      <div class="counter-number-group"><span class="counter-number-related text-capitalize"><?php echo $nomeAppWindows;  ?></span> </div>
                      <div class="counter-label text-capitalize"><a href="<?php echo $urlAppWindows;  ?>" class="text-white" target="_blank">Link Direto</a></div>
                    </div>
                  </div>
                  <!-- End Card --> 
                </div>

                <div class="col-md-6 col-sm-6"> 
                  <!-- Card -->
                  <div class="card card-block p-30 bg-grey-700">
                    <div class="card-watermark darker font-size-80 m-15"><i class="icon fab fa-chrome" aria-hidden="true"></i></div>
                    <div class="counter counter-md counter-inverse text-left">
                      <div class="counter-number-group"><span class="counter-number-related text-capitalize"><?php echo $nomeAppWebPlayer;  ?></span> </div>
                      <div class="counter-label text-capitalize"><a href="<?php echo $urlAppWebPlayer;  ?>" class="text-white" target="_blank">Link Direto</a></div>
                    </div>
                  </div>
                  <!-- End Card --> 
                </div> 
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-sm-12 masonry-item">
          <!-- Widget -->
          <div class="card card-shadow">

            <div class="card-block">
              <div class="card-text">
                <?php echo $fixed_informations2; ?>
              </div>
            </div>

          </div>
          <!-- End Widget -->
        </div>
      </div>
    </a>
  </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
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
<script src="temp/global/vendor/chartist/chartist.min.js"></script>
<script src="temp/global/vendor/aspieprogress/jquery-asPieProgress.js"></script>
<script src="temp/global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.js"></script>
<script src="temp/global/vendor/asprogress/jquery-asProgress.js"></script>
<script src="temp/global/js/Plugin/asprogress.js"></script>

<script src="temp/assets/examples/js/uikit/progress-bars.js"></script>

<!-- Scripts -->
<script src="temp/global/js/Component.js"></script>
<script src="temp/global/js/Plugin.js"></script>
<script src="temp/global/js/Base.js"></script>
<script src="temp/global/js/Config.js"></script>
<script src="temp/global/vendor/ladda/spin.min.js"></script>
<script src="temp/global/vendor/ladda/ladda.min.js"></script>
<script src="temp/global/js/Plugin/loading-button.js"></script>
<script src="temp/global/js/Plugin/more-button.js"></script>
<script src="temp/global/js/Plugin/ladda.js"></script>

<script src="temp/assets/js/Section/Menubar.js"></script>
<script src="temp/assets/js/Section/GridMenu.js"></script>
<script src="temp/assets/js/Section/Sidebar.js"></script>
<script src="temp/assets/js/Section/PageAside.js"></script>
<script src="temp/assets/js/Plugin/menu.js"></script>

<script src="temp/global/js/config/colors.js"></script>
<script src="temp/assets/js/config/tour.js"></script>
<script>Config.set('assets', 'temp/assets');</script>
<script src="temp/assets/js/bootbox.js"></script>
<script src="temp/assets/js/bootbox.min.js"></script>

<!-- Page -->
<script src="temp/assets/js/Site.js"></script>
<script src="temp/global/js/Plugin/asscrollable.js"></script>
<script src="temp/global/js/Plugin/slidepanel.js"></script>
<script src="temp/global/js/Plugin/switchery.js"></script>
<script src="https://raw.githubusercontent.com/amazingSurge/jquery-asProgress/master/dist/jquery-asProgress.min.js"></script>

<script src="temp/assets/examples/js/dashboard/ecommerce.js"></script>
<script src="temp/assets/js/clipboard.min.js"></script>

<script type="text/javascript">
  new ClipboardJS('.copytesturl');
  new ClipboardJS('.copydns');
  new ClipboardJS('.paglogin');
  new ClipboardJS('.copypagweb');
</script>

<script>

  setTimeout(function(){

    get_status_server();

  },2000);

  function get_status_server(){

   $.ajax({
     type: 'POST',
     url: './dash_json.php',
     dataType: 'json',
     data:{'opcao':'server_status'},  /* enviar dados via post ajax */
     beforeSend: function(err){
      console.log(err);
    },
    success: function(rs)
    {

      console.log(rs);

    }

  });

 }



</script>
<script type="text/javascript">
  /* ADICIONAR TELA */
  $(document).on('click', '.btpower', function(e){ 
    e.preventDefault();

    $('.svname').each(function() {
      var nome = this.value;




      bootbox.dialog({
        title: "Tem certeza que deseja desligar o servidor ?",
        message: "<p> Servidor a ser reiniciado: " + nome + "</p>",
        buttons: {
          cancel: {
            label: "Cancelar",
            className: 'btn-danger',
            callback: function() {}
          },
          noclose: {
            label: "Confirmar",
            className: 'btn-success btnaddscreen',
            callback: function() {
              $('.btnaddscreen').hide();

              $.get( '<?= $base_url; ?>' + 'teste'+nome, function( data ) {
                if(data.result === 'success'){
                  $('#exampleRowToggler').DataTable().ajax.reload();
                  messageConfirm('Máximo de conexões aumentada com sucesso!');
                } else {
                  messageConfirm('Não foi possível aumentar o máximo de conexões do cliente.');
                }
              }, "json");
            }
          },
        }
      });
    });
  });
</script>
</body>
</html>
