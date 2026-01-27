<?php
opcache_invalidate(__FILE__, true);
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
include('libs/classes/gd/Box.php'); 
include('libs/classes/gd/Color.php'); 
include('libs/classes/gd/HorizontalAlignment.php'); 
include('libs/classes/gd/TextWrapping.php'); 
include('libs/classes/gd/VerticalAlignment.php'); 
include('libs/includes.php'); 
use GDText\Box;
use GDText\Color;
//header('Content-type: image/jpeg');
$im = @imagecreatefromjpeg('diploma.jpg');
$connection = new mysqlClass();
$client = $connection->fetch_one('SELECT * from plati where id = ?',array($_GET['id']));
 $client['id']=$client[0];
//echo '<pre>'; print_r($client); echo '</pre>'; die;     
$textbox = new Box($im);
$textbox->setFontSize(60);
$textbox->setFontFace('font/fruit days.otf');
$textbox->setFontColor(new Color(152, 108, 75)); // black
$textbox->setBox(
    0,  // distance from left edge
    825,  // distance from top edge
    imagesx($im), // textbox width, equal to image width
    imagesy($im)  // textbox height, equal to image height
);

// now we have to align the text horizontally and vertically inside the textbox
// the texbox covers whole image, so text will be centered relatively to it
$textbox->setTextAlign('center', 'top');
$text =$client['Nume'];
// it accepts multiline text
$textbox->draw($text);
$textbox->setFontSize(40);
$textbox->setFontFace('font/fruit days.ttf');
$textbox->setFontColor(new Color(202, 174, 141)); // black
$textbox->setBox(
    25,  // distance from left edge
    1315,  // distance from top edge
    imagesx($im), // textbox width, equal to image width
    imagesy($im)  // textbox height, equal to image height
);

// now we have to align the text horizontally and vertically inside the textbox
// the texbox covers whole image, so text will be centered relatively to it
$textbox->setTextAlign('center', 'top');
$text =$client['id'];
// it accepts multiline text
$textbox->draw($text);

$uploads_dir = 'diplome/';
//image file name
//$name ="$fbid.png";
$name = $uploads_dir.$client['id'].".jpg"; //this saves the image inside uploaded_files folder
imagejpeg($im, $name);
imagedestroy($im);

$im = @imagecreatefromjpeg('diplome/'.$client['id'].'.jpg');

$textbox = new Box($im);
$textbox->setFontSize(80);
$textbox->setFontFace('font/fruit days.ttf');
$textbox->setFontColor(new Color(202, 174, 141)); // black
$textbox->setBox(
    10,  // distance from left edge
    1115,  // distance from top edge
    imagesx($im), // textbox width, equal to image width
    imagesy($im)  // textbox height, equal to image height
);

// now we have to align the text horizontally and vertically inside the textbox
// the texbox covers whole image, so text will be centered relatively to it
$textbox->setTextAlign('center', 'top');
$suma =$client['suma'];
$arbori = intdiv($suma, 2);
if($arbori < 1) {
    $arbori = 1;
}

// it accepts multiline text
$textbox->draw($arbori);

$uploads_dir = 'diplome/';
//image file name
//$name ="$fbid.png";
$name = $uploads_dir.$client['id'].".jpg"; //this saves the image inside uploaded_files folder
imagejpeg($im, $name);
imagedestroy($im);
$link = "/diplome/" . $client['id'].".jpg";
?>

<img src="<?= $link ?>" alt="Girl in a jacket">