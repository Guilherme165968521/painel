<?php  

// DADOS DE ACESSO A API DO YAHOO
$token = "0aeea3377d548f215f06912790a19836";
$app_id = 'XgvZVk6o';
$consumer_key = 'dj0yJmk9cWxLUUdiMmN1blNUJmQ9WVdrOVdHZDJXbFpyTm04bWNHbzlNQS0tJnM9Y29uc3VtZXJzZWNyZXQmc3Y9MCZ4PTky';
$consumer_secret = 'b5f4846d0beaeaa537edf39f4c8f2bad161f0e14';



$dadosUser = geoip($token); // OBTER DADOS
$cidade1 = $dadosUser['city'];
$estado1 = $dadosUser['region_code'];

$ip = $_SERVER["REMOTE_ADDR"];


$url = 'https://weather-ydn-yql.media.yahoo.com/forecastrss';
$query = array(
	'location' => ''.$cidade1.','.$estado1.'',
	'format' => 'json',
);
$oauth = array(
	'oauth_consumer_key' => $consumer_key,
	'oauth_nonce' => uniqid(mt_rand(1, 1000)),
	'oauth_signature_method' => 'HMAC-SHA1',
	'oauth_timestamp' => time(),
	'oauth_version' => '1.0'
);
$base_info = buildBaseString($url, 'GET', array_merge($query, $oauth));
$composite_key = rawurlencode($consumer_secret) . '&';
$oauth_signature = base64_encode(hash_hmac('sha1', $base_info, $composite_key, true));
$oauth['oauth_signature'] = $oauth_signature;
$header = array(
	buildAuthorizationHeader($oauth),
	'X-Yahoo-App-Id: ' . $app_id
);
$options = array(
	CURLOPT_HTTPHEADER => $header,
	CURLOPT_HEADER => false,
	CURLOPT_URL => $url . '?' . http_build_query($query),
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_SSL_VERIFYPEER => false
);
$ch = curl_init();
curl_setopt_array($ch, $options);
$response = curl_exec($ch);
curl_close($ch);

$return_data = json_decode($response);
if ($return_data) {
	$return_data1 = json_encode($return_data);
	$clima = json_decode($return_data1, true);
}



?>