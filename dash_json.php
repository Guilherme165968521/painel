<?php

include_once './system/functions.php';
isLogged();
$logged_user = getLoggedUser();
if (!isAdmin($logged_user) && getServerProperty("manutencaoPainel", 0)) {
  exit();
}


$serverrr   = serverMonitoracao();


if (isAdmin($logged_user)) {

		foreach ($serverrr as $key => $value) {
		          $nome = $value['server_name'];
		          $status = $value['status'];
		          $cpu = $value['cpu'];
		          $ip = $value['server_ip'];
		          $httpPortas = $value['http_broadcast_port'];
		          $down = round($value['down']);
		          $up = round($value['up']);
		} 

} 

/* pegar os posts do json */
$post = json_decode(file_get_contents("php://input"));

  /* debugar */    
 // $post->opcao = "server_status";
if($post->opcao == "server_status"){

	$status = 1 ? 'Online' : 'Offline';

	/* retornar o resultado via json */
	echo  '{"retorno":'.json_encode($status).'}';

}

?>