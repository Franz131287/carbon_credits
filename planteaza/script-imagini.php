<?php 
opcache_invalidate(__FILE__, true);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
function resize_image($file, $w, $h, $crop=FALSE) {
    // $watermarkImagePath = 'backend/watermark/logo.png'; 
    // $watermarkImg = imagecreatefrompng($watermarkImagePath); 
    //    // Set the margins for the watermark 
    //             $marge_right = 0; 
    //             $marge_bottom = 5; 
                 
    //             // Get the height/width of the watermark image 
    //             $sx = imagesx($watermarkImg); 
    //             $sy = imagesy($watermarkImg); 
    $watermarkImg = '';
    list($width, $height) = getimagesize($file);
    $r = $width / $height;
    if ($crop) {
        if ($width > $height) {
            $width = ceil($width-($width*abs($r-$w/$h)));
        } else {
            $height = ceil($height-($height*abs($r-$w/$h)));
        }
        $newwidth = $w;
        $newheight = $h;
    } else {
        if ($w/$h > $r) {
            $newwidth = $h*$r;
            $newheight = $h;
        } else {
            $newheight = $w/$r;
            $newwidth = $w;
        }
    }
  //  $src = imagecreatefromjpeg($file);
    $explode = explode(".", $file);
    $filetype = $explode[1];

    if ($filetype == 'jpg') {
        $src = imagecreatefromjpeg($file);
    } else
    if ($filetype == 'jpeg') {
        $src = imagecreatefromjpeg($file);
    } else
    if ($filetype == 'png') {
        $src = imagecreatefrompng($file);
    } else
    if ($filetype == 'gif') {
        $src = imagecreatefromgif($file);
    }
    imagecopy($src, $watermarkImg, imagesx($src) - $sx - $marge_right, imagesy($src) - $sy - $marge_bottom, 0, 0, imagesx($watermarkImg), imagesy($watermarkImg)); 
    $dst = imagecreatetruecolor($newwidth, $newheight);
   
    $file = imagecopyresampled($dst, $src, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
    // imagecopy($dst, $watermarkImg, imagesx($im) - $sx - $marge_right, imagesy($im) - $sy - $marge_bottom, 0, 0, imagesx($watermarkImg), imagesy($watermarkImg)); 

    return $dst;
}

function getDirContents($dir, &$results = array()) {
    $files = scandir($dir);

    foreach ($files as $key => $value) {
        $path = realpath($dir . DIRECTORY_SEPARATOR . $value);
        if (!is_dir($path)) {
            $results[] = $path;
        } else if ($value != "." && $value != "..") {
            getDirContents($path, $results);
            $results[] = $path;
        }
    }

    return $results;
}

   include("libs/includes.php");
   $connection = new mysqlClass();
   $images_q = 'SELECT * FROM images';
   $images = $connection->fetch_result($images_q);

foreach($images as $image){
break;
    $image = $image['file_name'];
    $cale = 'libs/ajax/uploads_bck/' . $image;
      echo $image . ' ----> ' . $cale;
   
    $new = 'libs/ajax/uploads/' . $image;



  $img = resize_image($cale, 1000, 600);
// $img = resize_imagejpg('path/image.jpg', 750, 450);
  imagejpeg($img, $new);
}




$img = resize_image('libs/ajax/uploads/20220929_094520.jpg', 1000, 600);
// $img = resize_imagejpg('path/image.jpg', 750, 450);
  imagejpeg($img, 'modificate/newimage7.jpg');
  
?>