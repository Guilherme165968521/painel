<?php

include_once './system/functions.php';
isLogged();
$logged_user = getLoggedUser();
if (!isAdmin($logged_user) && getServerProperty("manutencaoPainel", 0)) {
  header("Location: ./sair.php");
  exit();
}
$server_name = getServerProperty("server_name");
$fast_packages = json_decode(getServerProperty("fast_packages"), true);
$logotipo = getUserProperty($logged_user['id'], "logotipo");
$titulo = getUserProperty($logged_user['id'], "nomePainel");
$copyright = getUserProperty($logged_user['id'], "copyright");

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
  <link rel="stylesheet" href="temp/global/vendor/footable/footable.core.css">
  <link rel="stylesheet" href="temp/assets/examples/css/tables/footable.css">
  <link rel="stylesheet" href="temp/assets/css/responsive.bootstrap.min.css">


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
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Encurtar de URL</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Painel</a></li>

      <li class="breadcrumb-item active">Encurtar url</li>
    </ol>
    <div class="page-header-actions">
         <!-- <a class="btn btn-sm btn-default btn-outline btn-round" href="http://datatables.net"
            target="_blank">
        <i class="icon wb-link" aria-hidden="true"></i>
        <span class="hidden-sm-down">Official Website</span>
      </a> -->
    </div>
  </div>

  <div class="page-content">





   <div class="panel">
    <header class="panel-heading">
      <div class="panel-actions"></div>
      <h3 class="panel-title"></h3>
    </header>
    <div class="panel-body">
      <form autocomplete="off" id="validar" action="#" method="post" name="frm1">
        <div class="row">
         <div class="col-md-8">
          <div class="form-group">
            <label class="form-control-label" for="inputBasicFirstName">Link que deseja encurtar * Apenas <?php echo $server_name; ?> é aceito</label>
            <div class="input-group">
              <div class="input-group-addon">
                <i class="fa fa-link"></i>
              </div>
              <input type="url" class="form-control" id="copymplus" placeholder="cole o link aqui" name="link-new">
              <span class="input-group-append">
                <button type="submit" class="btn btn-danger btnenc" id="encurtar">ENCURTAR AGORA</button>
              </span>
            </div>
          </div>
        </div> 
      </div>
    </form>
  </div>
</div>


<!-- Panel Basic -->
<div class="panel">
  <header class="panel-heading">
    <div class="panel-actions"></div>
    <h3 class="panel-title"></h3>
  </header>
  <div class="panel-body">
    <div id="tabela2_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
      <div class="row">
        <div class="col-sm-12 col-md-6">
        </div>
        <div class="col-sm-12 col-md-6">
        </div>
      </div>
      <div class="row">
        <div class="col-sm-12">
          <table class="table table-striped table-hover toggle-circle" id="exampleRowToggler">
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Panel Basic -->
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

<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.1.5/js/dataTables.fixedHeader.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
<script src="temp/assets/js/bootbox.js"></script>
<script src="temp/assets/js/bootbox.min.js"></script>
<script type="text/javascript">
  $(function () {
    const shortener_url = '<?= SHORTENER_URL ?>';
    const reseller_id = "<?=  $logged_user["id"]; ?>";

    $(document).on('click', '#encurtar', function(){
      const url = $('#copymplus').val();
      $.get(shortener_url, {url: url, creator_id: reseller_id, format: 'text'}, function() {
        $('#copymplus').val('');
        messageConfirm("O link foi gerado com sucesso, visualize na lista, e faça a cópia!");
        $('#exampleRowToggler').DataTable().ajax.reload();
      });
    });


    $('#exampleRowToggler').DataTable({
      "ajax": shortener_url + "/API.php?creator_id=" + reseller_id,
      "columns": [ { 'data': null },
      { "data": "shorten_url","title":"Url Encurtada" },
      { "data": "url","title":"Url Original" },
      { "data": "options","title":"Opções","width":"200px"},
      ],
      'responsive': {
        'details': {
          'type': 'column',
          'target': 0
        }
      },
      'columnDefs': [
      {
        'data': null,
        'defaultContent': '',
        'className': 'control',
        'orderable': false,
        'targets': 0
      }
      ],
      'select': {
        'style': 'multi',
        'selector': 'td:not(.control)'
      },
      "order": [],
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "language": {
        "processing": "Processando...",
        "lengthMenu": "Mostrar _MENU_ registros",
        "zeroRecords": "Não foram encontrados resultados",
        "info": "Mostrando de _START_ até _END_ de _TOTAL_ registros",
        "infoEmpty": "Mostrando de 0 até 0 de 0 registros",
        "sInfoFiltered": "",
        "sInfoPostFix": "",
        "search": "Buscar:",
        "url": "",
        "loadingRecords": "Carregando...",
        "paginate": {
          "first":    "Primeiro",
          "previous": "Anterior",
          "next":     "Seguinte",
          "last":     "Último"
        }
      }, "drawCallback": function() {
        $('[data-toggle="tooltip"]').tooltip();
      },
    });

    new Clipboard('.copy-button');
    new Clipboard('.copy-button2');
  });


  /* ABRIR/FECHAR */
  $(document).on('click', '.copy-button', function (e) {
    e.preventDefault();

    messageConfirm("Ok, Link copiado!")

  });

  /* ABRIR/FECHAR */
  $(document).on('click', '.copy-button2', function (e) {
    e.preventDefault();

    messageConfirm("Ok, Link copiado!")

  });


  /* alert */
  function messageConfirm(msg){
                     /*   bootbox.confirm(msg, function(result){ 
                     }); */
                     bootbox.confirm({
                      message: msg,
                      buttons: {
                        confirm: {
                          label: 'OK',
                          className: 'btn-success'
                        },
                        cancel: {
                          label: 'Fechar',
                          className: 'btn-default'
                        }
                      },
                      callback: function (result) {
                           // console.log('This was logged in the callback: ' + result);
                         }
                       });
                   }
                 </script>
               </body>
               </html>
