<?php
include('libs/includes.php');
session_start();
opcache_invalidate(__FILE__, true);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$connection = new mysqlClass();
$sql = 'SELECT * FROM `50arbori` where editie = 16 and platit = 1';
$editii = $connection->fetch_result($sql);
//echo '<pre>'; print_r($editii); echo '</pre>';
foreach($editii as $row){
	$specii = json_decode($row['specii_comandate'], true);
	//echo '<pre>'; print_r($specii); echo '</pre>';
	foreach($specii as $key => $val){
		$total[$key] += $val;
	}
}

echo '<pre>'; print_r($total); echo '</pre>';

?>