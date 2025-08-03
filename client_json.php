<?php

    /* função para retornar os dados do cliente no formato json para pesquisa via ajax jquey */

    include_once "./system/functions.php";  

    $post = json_decode(file_get_contents("php://input")); 

    
    if (!isset($_POST['client_id'])) {
        exit;
    }else{

        $client_id = intval($_POST['client_id']);
        $client = getClientByID($client_id);
        $client['server_dns'] = getServerDNS();
        $client['exp_date'] = $client['exp_date'];

        get_json_($client);

    }

    function get_json_($rs){
        
        echo '{"retorno":'.json_encode($rs).'}';

    }
    


?>