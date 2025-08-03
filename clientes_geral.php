<?php

include_once './system/functions.php';
isLogged();
$logged_user = getLoggedUser();
if (!isAdmin($logged_user) && !isUltra($logged_user) && !isMaster($logged_user) && !isReseller($logged_user)) {
  header("Location: ./index.php");
  exit;
}
$server_name = getServerProperty("server_name");
$fast_packages = json_decode(getServerProperty("fast_packages"), true);
$logotipo = getUserProperty($logged_user['id'], "logotipo");
$titulo = getUserProperty($logged_user['id'], "nomePainel");
$copyright = getUserProperty($logged_user['id'], "copyright");
$server_dns = getServerDNS();

?>
<!DOCTYPE html>
<html class="no-js css-menubar" lang="en">
<head>
  <style type="text/css">
    .azul{

      color: #0bb2d4;

    }
  </style>
  <style type="text/css">
    .vermelho{

      color: #ff4c52;

    }
  </style>
  <style type="text/css">
    .verde{

      color: #28a745;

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
  <link rel="stylesheet" href="temp/global/vendor/toastr/toastr.css">
  <link rel="stylesheet" href="temp/assets/examples/css/advanced/toastr.css">



  <!-- Plugins -->
  <link rel="stylesheet" href="temp/global/vendor/animsition/animsition.css">
  <link rel="stylesheet" href="temp/global/vendor/asscrollable/asScrollable.css">
  <link rel="stylesheet" href="temp/global/vendor/switchery/switchery.css">
  <link rel="stylesheet" href="temp/global/vendor/intro-js/introjs.css">
  <link rel="stylesheet" href="temp/global/vendor/slidepanel/slidePanel.css">
  <link rel="stylesheet" href="temp/global/vendor/flag-icon-css/flag-icon.css">
  <link rel="stylesheet" href="temp/global/vendor/footable/footable.core.css">
  <link rel="stylesheet" href="temp/assets/examples/css/tables/footable.css">
  <link rel="stylesheet" href="temp/assets/css/datatablesEdit.min.css">
  


  <!-- Fonts -->
  <link rel="stylesheet" href="temp/global/fonts/font-awesome/font-awesome.css">
  <link rel="stylesheet" href="temp/global/fonts/web-icons/web-icons.min.css">
  <link rel="stylesheet" href="temp/global/fonts/brand-icons/brand-icons.min.css">
  <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>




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
    <h1 class="page-title">Gerenciar todos clientes</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Painel</a></li>

      <li class="breadcrumb-item active">Todos clientes</li>
    </ol>
    <div class="page-header-actions">

    </div>
  </div>

  <div class="page-content container-fluid">
    <?php 
    if (isset($_GET["result"])) {
      $result = $_GET["result"];
      $result_message = "Aconteceu um problema, tente novamente mais tarde!";
      $result_type = "warning";
      switch ($result) {
        case "test_created":
        $result_message = "O teste rápido foi criado com sucesso.";
        $result_type = "success";
        break;
        case "no_min_credits":
        $result_message = "Você não tem a quantidade minima de créditos para criar o teste rápido.";
        break;
      }
      echo'<div id="toast-bottomFullWidth" class="toast-bottom-center" aria-live="polite" role="alert"><div class="toast toast-'.$result_type.'" style=""><div class="toast-message">'.$result_message.'</div></div></div>';
    }
    ?>

    <div class="row">
      <div class="col-xl-12">
       <!-- Panel Row Toggler -->
       <div class="panel">
        <header class="panel-heading">
          <h3 class="panel-title"></h3>
        </header>
        <div class="panel-body">
          <table class="table table-striped table-hover toggle-circle" id="exampleRowToggler">
          </table>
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

<!-- modal -->
    <!-- Modal -->
    <div class="modal fade" id="info_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Informações do Usuário</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
              <div class="text-center">
            

              </div>

              <div id="conteudo_modal" class="conteiner copiar">

                <!-- aqui será inserido conteudo do usuario selecionado na tabela -->

              </div>
          </div>
          <div class="modal-footer">            
            <button data-clipboard-target="#conteudo_modal" type="button" class="btn btn-primary btn-copy ">Copiar</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
          </div>
        </div>
      </div>
    </div>
<!-- -->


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
<script src="temp/global/js/Plugin/toastr.js"></script>
<script src="temp/global/vendor/toastr/toastr.js"></script>
<script src="temp/assets/js/clipboard.min.js"></script>
<script>
  $(function () {
    var table = $('#exampleRowToggler').DataTable({
      "ajax": '<?= $base_url; ?>' + "system/API.php?action=get_clients",
      "processing": true,
      "serverSide": true,
      "columns": [ { 'data': null },
      {"data": "id","title":'ID'},
      {"data": "display_username","title":'Login'},
      {"data": "password","title":'Senha'},
      {"data": "created_at","title":'Adicionado'},
      {"data": "exp_date","title":'Vencimento'},
      {"data": "reseller_name","title":'Revendedor'},
      {"data": "max_connections","title":'Conexões'},
      //{"data": "stream_icon","title":'Assistindo'},
      {"data": "reseller_notes","title":'Notas'},
      {"data": "status","title":'Status'},
      {"data": "action","title":'Ação'}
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
      "order": [[ 0, "dec" ]],
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "orderMulti": false,
      "info": true,
      "autoWidth": false,
      "order": [[ 0, "desc" ]],
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "orderMulti": false,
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
          "first": "Primeiro",
          "previous": "Anterior",
          "next": "Seguinte",
          "last": "Último"
        }
      },
      "drawCallback": function () {
        $('[data-toggle="tooltip"]').tooltip();
      }, 

      "createdRow": function (row, data) {
        if (data['status'].includes('Expirado')) {
          $(row).addClass('text-red');
        }
      }
    });
 
});
</script>
<script type="text/javascript">
  /* ADICIONAR TELA */
  $(document).on('click', '.bttela', function(e){ 
    e.preventDefault();
    const id = $(this).data("id");

    bootbox.dialog({
      title: "Tem certeza que deseja adicionar mais uma tela ?",
      message: "<p>" + $(this).data("text") + "</p>",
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

            $.get( '<?= $base_url; ?>' + 'system/API.php?action=add_screen&client_id='+id, function( data ) {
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

  /* RENOVAR CLIENTE */
  $(document).on('click', '.btrenew', function(e){ 
    e.preventDefault();
    const id = $(this).data("id");

    bootbox.dialog({
      title: "Tem certeza que deseja renovar este cliente ?",
      message: "<p>" + $(this).data("text") + "</p>",
      buttons: {
        cancel: {
          label: "Cancelar",
          className: 'btn-danger',
          callback: function() {}
        },
        noclose: {
          label: "Confirmar",
          className: 'btn-success btnrenew',
          callback: function() {
            $('.btnrenew').hide();

            $.get('<?= $base_url; ?>' + 'system/API.php?action=renew_client&client_id='+id, function( data ) {
              if(data.result === 'success'){
                messageConfirm('Cliente renovado com sucesso!');
                $('#exampleRowToggler').DataTable().ajax.reload();
              } else {
                messageConfirm('Não foi possível renovar o cliente.');
              }
            }, "json");
          }
        },
      }
    });
  });

  /* DESBLOQUEIO DE CONFIANÇA */
  $(document).on('click', '.btdesblock', function (e) {
    e.preventDefault();
    const id = $(this).data("id");
    bootbox.dialog({
      title: "Desbloqueio confiança, tem certeza que deseja continuar?",
      message: "<p>" + $(this).data("text") + "</p>",
      buttons: {
        cancel: {
          label: "Cancelar",
          className: 'btn-danger',
          callback: function () {
          }
        },
        noclose: {
          label: "Confirmar",
          className: 'btn-success btndesblock',
          callback: function () {
            $('.btndesblock').hide();
            $.get( '<?= $base_url; ?>' + 'system/API.php?action=desblock_client&client_id=' + id, function (data) {
              if (data.result === 'success') {
                $('#exampleRowToggler').DataTable().ajax.reload();
                messageConfirm('Usuário desbloqueado por mais 1 dia. Não foi descontado nenhum crédito!');
              } else {
               messageConfirm('Não foi possível desbloquear este usuário novamente!');
             }
           }, "json");
          }
        },
      }
    });
  });

  /* RENOVAR VARIOS MESES CLIENTE */
  $(document).on('click', '.btrenewplus', function(e){ 
    e.preventDefault();
    const id = $(this).data("id");

    bootbox.dialog({
      title: "Tem certeza que deseja renovar este cliente ?",
      message: '<p>'+$(this).data("text")+'</p><form class="form-horizontal">' + '<div class="form-group col-md-6"><label class="form-control-label">Quantidade de meses</label><div class="input-group"><span class="input-group-addon"><i class="fa fa-calendar-plus-o"></i></span><input type="number" class="form-control" required="" value="0" autocomplete="off" id="months" name="months"></div></div>' + '<div class="form-group row">' + '<div class="col-md-12"><span class="text-blue">Escolha a quantidade de meses.<br><b>*Fique atento, caso seja um usuario de 2 telas irá cobrar o dobro de créditos equivalente a quantidade de meses.</b></span></div>' + '</div></form>',
      buttons: {
        cancel: {
          label: "Cancelar",
          className: 'btn-danger',
          callback: function() {}
        },
        noclose: {
          label: "Confirmar",
          className: 'btn-success btnrenewplus',
          callback: function() {
            $('.btnrenewplus').hide();

            const months = $('#months').val();
            if(months > 0){
              $.get('<?= $base_url; ?>' + 'system/API.php?action=renew_client_plus&client_id=' + id + '&months=' + months, function (data) {
                if (data.result === 'success') {
                  $('#exampleRowToggler').DataTable().ajax.reload();
                  messageConfirm('Cliente renovado com sucesso!');
                } else {
                  messageConfirm('Não foi possível renovar o cliente.');
                }
              }, "json");
            }
            else {
              messageConfirm('Quantidade de meses invalido.');
            }
          }
        },
      }
    });
  });

  /* BLOQUEAR/DESBLOQUEAR */
  $(document).on('click', '.btblock', function (e) {
    e.preventDefault();
    const id = $(this).data("id");
    bootbox.dialog({
      title: "Tem certeza que deseja bloquear/desbloquear este usuário ?",
      message: "<p>" + $(this).data("text") + "</p>",
      buttons: {
        cancel: {
          label: "Cancelar",
          className: 'btn-danger',
          callback: function () {
          }
        },
        noclose: {
          label: "Confirmar",
          className: 'btn-success btnblock',
          callback: function () {
            $('.btnblock').hide();
            $.get( '<?= $base_url; ?>' + 'system/API.php?action=toggle_block_client&user_id=' + id, function (data) {
              if (data.result === 'success') {
                $('#exampleRowToggler').DataTable().ajax.reload();
                messageConfirm('Usuário bloqueado/desbloqueado com sucesso!');
              } else {
               messageConfirm('Não foi possível bloquear/desbloquear este usuário');
             }
           }, "json");
          }
        },
      }
    });
  });

  /* DELETAR */
  $(document).on('click', '.btdelete', function (e) {
    e.preventDefault();
    const id = $(this).data("id");
    bootbox.dialog({
      title: "Deletar usuario do sistema",
      message: "<p>" + $(this).data("text") + "</p>",
      buttons: {
        cancel: {
          label: "Não, Cancelar",
          className: 'btn-danger',
          callback: function () {
          }
        },
        noclose: {
          label: "Sim, Deletar",
          className: 'btn-success btndelete',
          callback: function () {
            $('.btndelete').hide();
            $.get( '<?= $base_url; ?>' + 'system/API.php?action=delete_client&user_id=' + id, function (data) {
              if (data.result === 'success') {
                $('#exampleRowToggler').DataTable().ajax.reload();
                messageConfirm('Usuário deletado com sucesso!');
              } else {
                messageConfirm('Não foi possível deletar este usuário.');
              }
            }, "json");
          }
        },
      }
    });
  });

  const server_dns = "<?= $server_dns; ?>";
  const shortener_url = "<?= SHORTENER_URL; ?>";
  const reseller_id = "<?= $logged_user["id"]; ?>";

  /* GERAR LINK */
  $(document).on('click', '.btlink', function(e){
    e.preventDefault();
      //var id = $(this).data("id");
      const user = $(this).data("user");
      const pass = $(this).data("pass");

      const mpegts_link = server_dns + "/get.php?username=" + user + "&password=" + pass + "&type=m3u_plus&output=ts";
      const hls_link = server_dns + "/get.php?username=" + user + "&password=" + pass + "&type=m3u_plus&output=m3u8";

      bootbox.dialog({
        size: 'large',
        title: "Encurtar Link",
        message: "<p><strong>Link original (MPEGTS)</strong><br/> " + mpegts_link + "</p>" +
        "<p><strong>Link original (HLS)</strong> <i>ideal para roku, chromecast</i><br/> " + hls_link + "</p>",
        buttons: {
          noclose: {
            label: "Encurtar (MPEGTS)",
            className: 'btn-success btm3u',
            callback: function() {
              $(".btm3u").hide();
              $.get(shortener_url, {url: mpegts_link, creator_id: reseller_id, format: 'text'}, function( data ) {
                $('<div class="links mpegts"><strong class="text-red">Link lista (MPEGTS):</strong><br/>' +
                  '<div class="form-group"><div class="input-group"><input type="text" class="form-control" value="'+data+'" id="copy_mpegts_content"><div class="input-group-btn"><button type="button" class="btn btn-danger" id="copy_mpegts_link" data-clipboard-target="#copy_mpegts_content">COPIAR LINK</button></div></div></div></div>').appendTo('.bootbox-body');
                new ClipboardJS('#copy_mpegts_link');
              });
              return false;
            }
          },
          noclose2: {
            label: "Encurtar (HLS)",
            className: 'btn-success bthls',
            callback: function() {
              $(".bthls").hide();
              $.get(shortener_url, {url: hls_link, creator_id: reseller_id, format: 'text'}, function( data ) {
                $('<div class="links hls"><strong class="text-aqua">Link lista (HLS):</strong><br/>' +
                  '<div class="form-group"><div class="input-group"><input type="text" class="form-control" value="'+data+'" id="copy_hls_content"><div class="input-group-btn"><button type="button" class="btn btn-info" id="copy_hls_link" data-clipboard-target="#copy_hls_content">COPIAR LINK</button></div></div></div></div>').appendTo('.bootbox-body');
                new ClipboardJS('#copy_hls_link');
              });
              return false;
            }
          },
          cancel: {
            label: "Fechar",
            className: 'btn-danger',
            callback: function () {}
          }
        }
      });
    });
 

  /* EXIBIR MODAL DE INFORMAÇÕES DO USUÁRIO */
  function get_user_infos(id_usr){
     
     $.ajax({
            type: 'POST',
            url: 'client_json.php',
            dataType: 'json',
            data:{'client_id':id_usr},
            beforeSend: function(){

            },
            error: function(rs)
            {
                    console.log("Há algum problema com a fonte de dados");
            },
            success: function(data){

                    var usuario = data.retorno

                    var link1 = "<p>m3u plus:" + usuario['server_dns'] + "/get.php?username=" + usuario.username + "&password=" + usuario.password + "&type=m3u_plus&output=ts " + "</p>";
  
                    var html = "<div id='conteudo_copia' class='text-justify' style='font-size:15px;'>" 
                                + "<b>*ATENÇÃO AS INFORMAÇÕES* </b><br>"
                                + "Acesso ativado com sucesso!<br>"
                                + "<p>Confira seus dados de acesso para sua lista de canais</p><br>"
                                + "<b>*Usuário:*</b> "+ usuario.username +" <br>"
                                + "<b><p>*Senha:*</b> "+ usuario.password +" </p><br> <hr>"   
                                + "<b>*APLICATIVOS DIVERSOS:*</b><br> "
                                // + link1                          
                                + "<b>*PlayStore:*</b> http://bit.ly/2XBXjut / http://bit.ly/2FKU8qi / http://bit.ly/2JkByGe <br><hr>"
                                + "<b>*EPG:*</b> http://e.assistaiptv.cf/UneyL<br>"
                                + "<b><p>*DNS IPTV Smarters (smart tv):*</b> http://assistaiptvplay.com</p> <br><hr>"              
                                + "<b>*Página do cliente:*</b> http://assistaiptv.cf <br><br><hr>"
                                + "Qualquer dúvida estamos à disposição.<br>"
                                + "<b>Para os Canais em Resolução SD - 5MB | HD - 10MB | FULL HD - 15MB</b>"                               
                              + "</div>";

                    $("#conteudo_modal").html(html);
                     
                    $('#info_modal').modal('show');

                  
            }
                                         
        });


  }


  var clipboard = new ClipboardJS('.btn-copy');

  clipboard.on('success', function(e) {
      console.info('Action:', e.action);
      console.info('Text:', e.text);
      console.info('Trigger:', e.trigger);
      /* mudar cor e texto do botão */
      $(".btn-copy").addClass(" btn-success");
      $(".btn-copy").removeClass(" btn-info");
      $(".btn-copy").html("Texto Copiado!");
      /* voltar ao normal após 2 segundos */
      setTimeout(function(){

        $(".btn-copy").addClass(" btn-info");
        $(".btn-copy").removeClass(" btn-success");
        $(".btn-copy").html("Copiar Texto");

      },2000);

      e.clearSelection();
  });



   /* messagebox personalizado */
   function messageConfirm(msg){
    bootbox.confirm(msg, function(result){ 
    });
  }

  
</script>
<script type="text/javascript">

  $.ajax({
    statusCode: {
      500: function() {
        console.log(versao-assincrona.php?var1&var2...);
      }
    },
  });
</script>
<script type="text/javascript">
  $("#toast-bottomFullWidth").show();
  setTimeout(function () {
    $("#toast-bottomFullWidth").fadeOut();
  }, 6000);
</script>
</body>
</html>
