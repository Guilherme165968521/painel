<?php  


$TMDB_pesquisa = 'Homem Aranha 2';
$linkFILME = '["http://tyr.lhmtv.gq/redecanais/OSGRDNRA.mp4"]';
if (!empty($TMDB_pesquisa)) {
	







	$TMDB_URL = 'https://api.themoviedb.org/3/search/movie?';
	$TMDB_api_key = TMDB_TOKEN;
	$TMDB_linguagem = 'pt-BR';
	$url_atual1 = getcwd();
//$url_atual = str_replace ("\\", "/", $url_atual1).'/';

	$protocolo = (strpos(strtolower($_SERVER['SERVER_PROTOCOL']),'https') === false) ?'http://':'https://';
	$url_atual = $protocolo.$_SERVER['HTTP_HOST'];




	$TMDB_pesquisa_final = rawurlencode($TMDB_pesquisa);
	$link = $TMDB_URL.'api_key='.$TMDB_api_key.'&language='.$TMDB_linguagem.'&query='.$TMDB_pesquisa_final.$TMDB_video;
	$busca = tmdbAPI($link);
	$resultado = json_decode($busca, true);
	$TMDB_id_filme = $resultado['results'][0]['id'];
	$video_pesquisa = 'https://api.themoviedb.org/3/movie/'.$TMDB_id_filme.'?api_key='.$TMDB_api_key.'&append_to_response=videos'.'&language='.$TMDB_linguagem.'';
	$video = tmdbAPI($video_pesquisa);
	$img_base_url = 'https://image.tmdb.org/t/p/w300';

// RESULTADO DA BUSCA API TMDB
	$resultado_final = json_decode($video, true);

// pega imagem do filme da pesquisa
	$imagem_filme = $resultado_final['poster_path'];
	$background_filme = $resultado_final['backdrop_path'];

// cria o link da imagem 
	$imagem_link = $img_base_url.$imagem_filme;
	$background_link = $img_base_url.$background_filme;

// salva a imagem na pasta "/temp/assets/images/tmdb_img"
	$save_img = salvarImagemTMDBposter($imagem_link, $TMDB_id_filme);
	$save_img_back = salvarImagemTMDBbackgrouond($background_link, $TMDB_id_filme);

// informações
	$titulo_filme = $resultado_final['title'];
	$ano_lancamento_filme = $resultado_final['release_date'];
	$descricao_filme = $resultado_final['overview'];
	$votos = $resultado_final['vote_average'];
	$votos_count = $resultado_final['vote_count'];
	$genero = $resultado_final['genres'][0]['name'];
	$capa_filme = $url_atual.$save_img['data'];
	$back_filme = $url_atual.$save_img_back['data'];
	$trailer = $resultado_final['videos']['results'][0]['key'];


	$tipo = 2;
	$categoriaa_id = 28;
	$notas = "teste jefss";
	$extensao = '["mp4"]';
	$direct_source = 1;
	$redirect_stream = 1;
	$probesize_ondemand = 128000;
	$custom_map = '-map 0:0 -map 0:1';
	$dataAtual = time();
	$trans_atributo = '[]';
	$filmes_TMDB_info = '{"kinopoisk_url":"https:\/\/www.themoviedb.org\/movie\/'.$TMDB_id_filme.'","name":"'.$titulo_filme.'","o_name":"'.$titulo_filme.'","cover_big":"'.$capa_filme.'","movie_image":"'.$capa_filme.'","releasedate":"'.$ano_lancamento_filme.'","episode_run_time":0,"youtube_trailer":"'.$trailer.'","director":"","actors":"","cast":"","description":"'.$descricao_filme.'","plot":"'.$descricao_filme.'","age":"16+","rating_mpaa":"R","rating_kinopoisk":'.$votos.',"rating_count_kinopoisk":'.$votos_count.',"country":"United States of America","genre":"'.$genero.'","backdrop_path":["'.$back_filme.'"],"tmdb_id":"'.$TMDB_id_filme.'","rating":"","duration_secs":"","duration":"","video":{"index":0,"codec_name":"mpeg4","codec_long_name":"MPEG-4 part 2","profile":"Simple Profile","codec_type":"video","codec_time_base":"8461453\/202870400","codec_tag_string":"mp4v","codec_tag":"0x7634706d","width":1920,"height":800,"coded_width":1920,"coded_height":800,"has_b_frames":0,"sample_aspect_ratio":"1:1","display_aspect_ratio":"12:5","pix_fmt":"yuv420p","level":1,"chroma_location":"left","refs":1,"quarter_sample":"false","divx_packed":"false","r_frame_rate":"24000\/1001","avg_frame_rate":"202870400\/8461453","time_base":"1\/24000","start_pts":0,"start_time":"0.000000","duration_ts":126921795,"duration":"5288.408125","bit_rate":"1753370","max_bit_rate":"1753384","nb_frames":"126794","disposition":{"default":1,"dub":0,"original":0,"comment":0,"lyrics":0,"karaoke":0,"forced":0,"hearing_impaired":0,"visual_impaired":0,"clean_effects":0,"attached_pic":0,"timed_thumbnails":0},"tags":{"language":"und","handler_name":"VideoHandler"}},"audio":{"index":1,"codec_name":"aac","codec_long_name":"AAC (Advanced Audio Coding)","profile":"LC","codec_type":"audio","codec_time_base":"1\/48000","codec_tag_string":"mp4a","codec_tag":"0x6134706d","sample_fmt":"fltp","sample_rate":"48000","channels":1,"channel_layout":"mono","bits_per_sample":0,"r_frame_rate":"0\/0","avg_frame_rate":"0\/0","time_base":"1\/48000","start_pts":0,"start_time":"0.000000","duration_ts":253789152,"duration":"5287.274000","bit_rate":"69030","max_bit_rate":"69030","nb_frames":"247842","disposition":{"default":1,"dub":0,"original":0,"comment":0,"lyrics":0,"karaoke":0,"forced":0,"hearing_impaired":0,"visual_impaired":0,"clean_effects":0,"attached_pic":0,"timed_thumbnails":0},"tags":{"language":"por","handler_name":"SoundHandler"}},"bitrate":1827}';


	if (adicionarFilme($tipo, $categoriaa_id, $titulo_filme, $linkFILME, $capa_filme, $notas, 1, $filmes_TMDB_info, $extensao, $dataAtual, $direct_source, $redirect_stream, $probesize_ondemand, $custom_map, $trans_atributo)) {

		$query_result = 'Sucesso!';
	}else{
		$query_result = 'erro!';
	}
}

?>