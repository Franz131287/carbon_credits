<?php 
   opcache_invalidate(__FILE__, true);
   // ini_set('display_errors', 1);
   // ini_set('display_startup_errors', 1);
   // error_reporting(E_ALL);
     include("libs/includes.php");
   $connection = new mysqlClass();
   $sql_editie = 'SELECT * FROM 50arbori where editie = 9 and platit = 1';
   $puieti = $connection->fetch_result($sql_editie);
   $wrongs = [];
   $emails = '';
   foreach($puieti as $puiet){
    $wrong = true;
    $t = json_decode($puiet['specii_comandate']);
    foreach($t as $key => $row){
        if($row != 0){
            $wrong = false;
        }
        if($key == 8 && $row > 0){
            $stejari[] = ['id' => $puiet['id']];
        }
    }
    if(!empty($wrong)){
        $wrongs[] = ['id' => $puiet['id'],'nume' => $puiet['nume'], 'puieti' => $puiet['specii_comandate'], 'platit' => $puiet['platit']];
        $email .= $puiet['email']. ', ';
        $ids .= $puiet['id']. ',';
    }
   }
   echo $email;
   echo $ids;
   echo '<pre>'; print_r($stejari); echo '</pre>';

?>