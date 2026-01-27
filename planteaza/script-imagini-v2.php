<?php 
opcache_invalidate(__FILE__, true);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
function resize_image($file, $w, $h, $crop=FALSE) {
    $watermarkImagePath = 'backend/watermark/logo1.png'; 
    $watermarkImg = imagecreatefrompng($watermarkImagePath); 
       // Set the margins for the watermark 
                $marge_right = 0; 
                $marge_bottom = 5; 
                 
                // Get the height/width of the watermark image 
                $sx = imagesx($watermarkImg); 
                $sy = imagesy($watermarkImg); 

    list($width, $height) = getimagesize($_FILES['fileToUpload']['tmp_name']);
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
    $explode = explode(".", $_FILES['fileToUpload']['name']);
    $filetype = end($explode);
    //echo $filetype; die;
   // $filetype = strtolower(getExtension($_FILES['fileToUpload']['name']));
    if ($filetype == 'jpg' || $filetype == 'JPG') {
        $src = imagecreatefromjpeg($_FILES['fileToUpload']['tmp_name']);
    } else
    if ($filetype == 'jpeg') {
        $src = imagecreatefromjpeg($_FILES['fileToUpload']['tmp_name']);
    } else
    if ($filetype == 'png') {
        $src = imagecreatefrompng($_FILES['fileToUpload']['tmp_name']);
    } else
    if ($filetype == 'gif') {
        $src = imagecreatefromgif($_FILES['fileToUpload']['tmp_name']);
    }
    imagecopy($src, $watermarkImg, imagesx($src) - $sx - $marge_right, imagesy($src) - $sy - $marge_bottom, 0, 0, imagesx($watermarkImg), imagesy($watermarkImg)); 
    $dst = imagecreatetruecolor($newwidth, $newheight);
   
    $file = imagecopyresampled($dst, $src, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
    // imagecopy($dst, $watermarkImg, imagesx($im) - $sx - $marge_right, imagesy($im) - $sy - $marge_bottom, 0, 0, imagesx($watermarkImg), imagesy($watermarkImg)); 

    return $dst;
}
$img = resize_image('libs/ajax/uploads/20220929_094520.jpg', 750, 450);
// $img = resize_imagejpg('path/image.jpg', 750, 450);
  //imagejpeg($img, 'modificate/newimage7.jpg');
  if(!empty($_POST)){
    echo '<pre>'; print_r($_FILES); echo '</pre>';
    $img = resize_image($_FILES['fileToUpload'], 1000, 600);
// $img = resize_imagejpg('path/image.jpg', 750, 450);
  imagejpeg($img, 'modificate/newimage7fromupload1.jpg');
  }
?>
<form action="" method="post" enctype="multipart/form-data">
  Select image to upload:
  <input type="file" name="fileToUpload" id="fileToUpload">
  <input type="submit" value="Upload Image" name="submit">
</form>