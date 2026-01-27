<?php 
opcache_invalidate(__FILE__, true); 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$uploadPath = 'libs/ajax/uploads/'; 
$fileName = $_GET['imagine']; 

$file = $uploadPath . $fileName;
$bck_file = $uploadPath . 'bck_' . $fileName;
$statusMsg = ''; 
$upload = 0; 
if(isset($_GET['imagine'])){ 

        $watermarkImagePath = 'backend/watermark/logo1.png'; 
        $watermarkImg = imagecreatefrompng($watermarkImagePath); 
// Set the margins for the watermark 
        $marge_right = 0; 
        $marge_bottom = 5; 
         
        // Get the height/width of the watermark image 
        $sx = imagesx($watermarkImg); 
        $sy = imagesy($watermarkImg); 
        list($width, $height) = getimagesize($file);
        $filePath = $uploadPath.basename($fileName); 
        $explode = explode(".", $fileName);
        $fileType = end($explode);
        // Allow certain file formats 
        $savePath = $filePath;
        $allowTypes = array('image/png','image/jpg','image/jpeg','image/gif'); 
        
      
            $rotation = $_GET['rotate']; 
        
              
            if(!empty($rotation)){ 
                switch($fileType){ 
                    case 'png': 
                  
                        $source = imagecreatefrompng($file); 

                        break; 
                    case 'image/gif': 
                
                        $source = imagecreatefromgif($file); 
                        break; 
                    default: 
                 
            
                        $source = imagecreatefromjpeg($file); 
                        

                } 

                $imageRotate = imagerotate($source, $rotation, 0); 
                 
                switch($fileType){ 
                    case 'png': 
                        rename($file,$bck_file); 
                        $upload = imagepng($imageRotate, $file); 
                        break; 
                    case 'image/gif': 
                        rename($file,$bck_file); 
                        $upload = imagegif($imageRotate, $file); 
                        break; 
                    default:
                        //rename($file,$bck_file);  
                         imagecopy($imageRotate, $watermarkImg, imagesx($imageRotate) - $sx - $marge_right, imagesy($imageRotate) - $sy - $marge_bottom, 0, 0, imagesx($watermarkImg), imagesy($watermarkImg)); 
                          $dst = imagecreatetruecolor(1000, 600);
                          imagecopyresampled($dst, $imageRotate, 0, 0, 0, 0, 1000, 600, $width, $height);   
                        $upload = imagejpeg($imageRotate, $file); 
                } 
            
            }else{ 
                $statusMsg = 'Image upload failed, please try again.'; 
            } 
      
   
} 

// Display status 
if($upload == 1){ 
    imagedestroy($source);
    echo '<h4>Image has been uploaded successfully!</h4>'; 
    echo '<img src="'.$savePath.'" width="300" height="auto" />'; 
}else{ 
    echo '<h4>'.$statusMsg.'</h4>'; 
} 

?>