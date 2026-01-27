<?php 
opcache_invalidate(__FILE__, true);
include("libs/includes.php");
$connection = new mysqlClass();
$detalii = $connection->fetch_result('SELECT * from 50arbori where awb IS NOT NULL');
$data = [];
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
foreach ($detalii as $value) {
	if(strpos($value['coordonate'], ',') !== false){ 
		$coordonate = explode(',', $value['coordonate']);
		#echo '<pre>'; print_r($value); echo '</pre>';
		$lat = $coordonate[0];
		$lon = $coordonate[1];
		$value['lat'] = $lat;
		$value['lon'] = $lon;
		$sql = 'SELECT * from images where parent = '.$value['id'].'';
		$imagini = $connection->fetch_result($sql);
		$imagini_plantare = 'Nu inca';
		$icon = 'https://planteazainromania.ro/tree.png';
		if(!empty($imagini)){
			
			$imagini_plantare = 'Da';
			$icon = 'https://planteazainromania.ro/tree-photos.png';
		}
		$enc = base64_encode($value['id']);
		$link = 'https://planteazainromania.ro/plantare.php?id='.$enc.'';

		$text = ' Persoana responsabila: '.$value['nume'].'<br>
		Judet/ Localitate locatie: '.$value['judet'].'/ '.$value['localitate'].'<br>
		Imagini plantare: '.$imagini_plantare.'<br>
		Link: <a href="'.$link.'" target="_blank" >Deschide</a>
		';
		$value['text'] = $text;
		$value['icon'] = $icon;
		$data[] = $value;
	
	}
	else{
		continue;
	}

}
#echo '<pre>'; print_r($data); echo '</pre>';
echo json_encode($data);


?>